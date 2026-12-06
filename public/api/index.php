<?php
/**
 * Akneeshwaram Content Management System
 * Central REST API Router
 */

define('AKN_CMS', true);

// Restrict CORS to an explicit origin allowlist when credentials are enabled
$defaultAllowedOrigins = [
    'https://akneeswaram.org',
    'https://www.akneeswaram.org',
    'http://localhost:8080',
    'http://localhost:5173',
    'http://localhost:8000',
];
$envOrigins = getenv('ALLOWED_ORIGINS');
$allowedOrigins = !empty($envOrigins)
    ? array_map('trim', explode(',', $envOrigins))
    : $defaultAllowedOrigins;

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (!empty($origin) && in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: $origin");
    header("Vary: Origin");
    header("Access-Control-Allow-Credentials: true");
}
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-CSRF-TOKEN, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/upload.php';
require_once __DIR__ . '/cache.php';
require_once __DIR__ . '/backup.php';

// Route action
$action = $_GET['action'] ?? $_POST['action'] ?? 'get_content';
if (strpos($action, '?') !== false) {
    $parts = explode('?', $action, 2);
    $action = $parts[0];
    parse_str($parts[1], $extra);
    $_GET = array_merge($_GET, $extra);
}

header('Content-Type: application/json; charset=utf-8');

try {
    switch ($action) {
        // ---------------------------------------------------------
        // PUBLIC READ ACTIONS
        // ---------------------------------------------------------
        case 'get_content':
        case 'get_content?nocache=1':
            $cacheFile = CACHE_DIR . 'content.json';
            if (file_exists($cacheFile) && empty($_GET['nocache']) && empty($_POST['nocache'])) {
                readfile($cacheFile);
                exit;
            }
            $payload = CacheManager::rebuild();
            echo json_encode($payload);
            exit;

        case 'get_post':
            $id = (int)($_GET['id'] ?? 0);
            $slug = trim($_GET['slug'] ?? '');
            $db = Database::getConnection();
            $isAuthenticated = Auth::getCurrentUser() !== null;
            $statusClause = $isAuthenticated ? "" : " AND status = 'published'";
            if ($id > 0) {
                $stmt = $db->prepare("SELECT * FROM blog_posts WHERE id = ?{$statusClause}");
                $stmt->execute([$id]);
            } else {
                $stmt = $db->prepare("SELECT * FROM blog_posts WHERE slug = ?{$statusClause}");
                $stmt->execute([$slug]);
            }
            $post = $stmt->fetch();
            if (!$post) {
                http_response_code(404);
                echo json_encode(["error" => "Post not found"]);
                exit;
            }
            $post['gallery'] = !empty($post['gallery_json']) ? json_decode($post['gallery_json'], true) : [];
            echo json_encode($post);
            exit;

        case 'csrf_token':
            echo json_encode(["csrf_token" => Auth::getCsrfToken()]);
            exit;

        case 'check_auth':
            $user = Auth::getCurrentUser();
            echo json_encode([
                "authenticated" => $user !== null,
                "user" => $user,
                "csrf_token" => Auth::getCsrfToken()
            ]);
            exit;

        // ---------------------------------------------------------
        // PUBLIC SUBMISSION ACTIONS
        // ---------------------------------------------------------
        case 'submit_contact':
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $subject = trim($_POST['subject'] ?? 'Website Inquiry');
            $message = trim($_POST['message'] ?? '');
            $formType = trim($_POST['form_type'] ?? 'contact');

            if (empty($name) || empty($email) || empty($message)) {
                http_response_code(400);
                echo json_encode(["error" => "Name, email, and message are required."]);
                exit;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(["error" => "Please provide a valid email address."]);
                exit;
            }

            // Strip CR/LF from header-interpolated values to prevent email header injection
            $safeEmail = str_replace(["\r", "\n"], '', $email);
            $safeName = str_replace(["\r", "\n"], ' ', $name);
            $safeSubject = str_replace(["\r", "\n"], ' ', $subject);
            $safeFormType = preg_replace('/[^a-zA-Z0-9_-]/', '', $formType) ?: 'contact';

            $db = Database::getConnection();
            $stmt = $db->prepare("INSERT INTO form_submissions (form_type, name, email, phone, subject, message, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$safeFormType, $safeName, $safeEmail, $phone, $safeSubject, $message, $_SERVER['REMOTE_ADDR'] ?? '']);

            // Send notification email to admin
            $to = ADMIN_NOTIFICATION_EMAIL;
            $emailSubj = "[Akneeshwaram] New {$safeFormType} message from {$safeName}";
            $emailBody = "Name: {$safeName}\nEmail: {$safeEmail}\nPhone: {$phone}\nSubject: {$safeSubject}\n\nMessage:\n{$message}\n\nIP: " . ($_SERVER['REMOTE_ADDR'] ?? '');
            $headers = "From: noreply@akneeswaram.org\r\nReply-To: {$safeEmail}\r\nX-Mailer: PHP/" . phpversion();
            @mail($to, $emailSubj, $emailBody, $headers);

            echo json_encode(["success" => true, "message" => "Your message has been sent successfully. Thank you!"]);
            exit;

        case 'subscribe_newsletter':
            $email = trim($_POST['email'] ?? '');
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(["error" => "Please provide a valid email address."]);
                exit;
            }

            $db = Database::getConnection();
            try {
                $stmt = $db->prepare("INSERT INTO newsletter_subscribers (email, ip_address) VALUES (?, ?)");
                $stmt->execute([$email, $_SERVER['REMOTE_ADDR'] ?? '']);
            } catch (Exception $e) {
                // If duplicate, treat as success so user isn't alarmed
            }

            echo json_encode(["success" => true, "message" => "Thank you for subscribing to our newsletter!"]);
            exit;

        case 'submit_donation_slip':
            $name = trim($_POST['donor_name'] ?? 'Anonymous Donor');
            $email = trim($_POST['donor_email'] ?? '');
            $phone = trim($_POST['donor_phone'] ?? '');
            $amount = (float)($_POST['amount'] ?? 0);
            $currency = trim($_POST['currency'] ?? 'LKR');
            $slipImage = trim($_POST['slip_image'] ?? '');
            $notes = trim($_POST['notes'] ?? '');
            $ref = 'DON-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));

            $db = Database::getConnection();
            $stmt = $db->prepare("INSERT INTO donations (donor_name, donor_email, donor_phone, amount, currency, payment_method, transaction_ref, slip_image, status, receipt_number, notes) VALUES (?, ?, ?, ?, ?, 'bank_transfer', ?, ?, 'pending', ?, ?)");
            $stmt->execute([$name, $email, $phone, $amount, $currency, $ref, $slipImage, $ref, $notes]);

            echo json_encode([
                "success" => true,
                "message" => "Thank you for your generous contribution. We will verify the transaction and email you the official receipt.",
                "reference" => $ref
            ]);
            exit;

        // ---------------------------------------------------------
        // AUTHENTICATION ACTIONS
        // ---------------------------------------------------------
        case 'login':
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';
            $totpCode = $_POST['totp_code'] ?? null;

            $result = Auth::login($username, $password, $totpCode);
            if (!$result['success']) {
                http_response_code(401);
            }
            echo json_encode($result);
            exit;

        case 'logout':
            Auth::logout();
            echo json_encode(["success" => true, "message" => "Logged out successfully"]);
            exit;

        // ---------------------------------------------------------
        // MEDIA UPLOAD
        // ---------------------------------------------------------
        case 'upload_file':
            UploadHandler::handleUpload();
            exit;

        // ---------------------------------------------------------
        // ADMIN PROTECTED ACTIONS
        // ---------------------------------------------------------
        case 'save_settings':
            Auth::requireAuth(['admin']);
            Auth::verifyCsrf();
            $db = Database::getConnection();

            $data = $_POST['settings'] ?? [];
            if (is_string($data)) {
                $data = json_decode($data, true) ?: [];
            }

            foreach ($data as $key => $val) {
                $valStr = is_array($val) ? json_encode($val, JSON_UNESCAPED_UNICODE) : (string)$val;
                if ($db->getAttribute(PDO::ATTR_DRIVER_NAME) === 'sqlite') {
                    $stmt = $db->prepare("INSERT OR REPLACE INTO settings (setting_key, setting_value) VALUES (?, ?)");
                } else {
                    $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
                }
                $stmt->execute([$key, $valStr]);

                // If admin slug changed, update text file
                if ($key === 'secret_admin_slug' && !empty($val)) {
                    $safeSlug = preg_replace('/[^a-zA-Z0-9_-]/', '', $val);
                    @file_put_contents(CACHE_DIR . 'admin_slug.txt', $safeSlug);
                }
            }

            CacheManager::rebuild();
            Auth::logActivity($_SESSION['user_id'] ?? null, 'update_settings', 'settings', "Updated site settings");
            echo json_encode(["success" => true, "message" => "Settings saved successfully"]);
            exit;

        case 'save_blog_post':
            Auth::requireAuth(['admin', 'editor', 'contributor']);
            Auth::verifyCsrf();
            $db = Database::getConnection();

            $id = (int)($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? 'Untitled Post');
            $slug = trim($_POST['slug'] ?? '');
            if (empty($slug)) {
                $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
            }
            $category = trim($_POST['category'] ?? 'General');
            $tags = trim($_POST['tags'] ?? '');
            $author = trim($_POST['author'] ?? 'Akneeshwaram');
            $date = trim($_POST['date'] ?? date('d F Y'));
            $readTime = trim($_POST['read_time'] ?? '3 min');
            $excerpt = trim($_POST['excerpt'] ?? '');
            $contentHtml = $_POST['content_html'] ?? '';
            $featuredImage = trim($_POST['featured_image'] ?? '');
            $galleryJson = is_array($_POST['gallery'] ?? null) ? json_encode($_POST['gallery']) : ($_POST['gallery_json'] ?? '[]');
            $status = trim($_POST['status'] ?? 'published');
            $publishAt = trim($_POST['publish_at'] ?? '');
            $metaTitle = trim($_POST['meta_title'] ?? $title);
            $metaDesc = trim($_POST['meta_description'] ?? $excerpt);
            $ogImage = trim($_POST['og_image'] ?? $featuredImage);

            // Contributor cannot directly publish
            if ($_SESSION['role'] === 'contributor' && $status === 'published') {
                $status = 'draft';
            }

            if ($id > 0) {
                $stmt = $db->prepare("UPDATE blog_posts SET title = ?, slug = ?, category = ?, tags = ?, author = ?, date = ?, read_time = ?, excerpt = ?, content_html = ?, featured_image = ?, gallery_json = ?, status = ?, publish_at = ?, meta_title = ?, meta_description = ?, og_image = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
                $stmt->execute([$title, $slug, $category, $tags, $author, $date, $readTime, $excerpt, $contentHtml, $featuredImage, $galleryJson, $status, $publishAt, $metaTitle, $metaDesc, $ogImage, $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO blog_posts (title, slug, category, tags, author, date, read_time, excerpt, content_html, featured_image, gallery_json, status, publish_at, meta_title, meta_description, og_image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $category, $tags, $author, $date, $readTime, $excerpt, $contentHtml, $featuredImage, $galleryJson, $status, $publishAt, $metaTitle, $metaDesc, $ogImage]);
                $id = (int)$db->lastInsertId();
            }

            CacheManager::rebuild();
            Auth::logActivity($_SESSION['user_id'] ?? null, 'save_blog', 'blog', "Saved blog post: $title ($id)");
            echo json_encode(["success" => true, "id" => $id, "message" => "Blog post saved successfully"]);
            exit;

        case 'delete_blog_post':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            $db = Database::getConnection();
            $stmt = $db->prepare("DELETE FROM blog_posts WHERE id = ?");
            $stmt->execute([$id]);

            CacheManager::rebuild();
            Auth::logActivity($_SESSION['user_id'] ?? null, 'delete_blog', 'blog', "Deleted blog post id $id");
            echo json_encode(["success" => true, "message" => "Blog post deleted"]);
            exit;

        case 'save_program':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $db = Database::getConnection();

            $id = (int)($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $slug = trim($_POST['slug'] ?? strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
            $tag = trim($_POST['tag'] ?? 'General');
            $desc = trim($_POST['description'] ?? '');
            $details = $_POST['details_html'] ?? '';
            $image = trim($_POST['image'] ?? '');
            $video = trim($_POST['video_url'] ?? '');
            $status = trim($_POST['status'] ?? 'ongoing');
            $startDate = trim($_POST['start_date'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $order = (int)($_POST['display_order'] ?? 0);

            if ($id > 0) {
                $stmt = $db->prepare("UPDATE programs SET title = ?, slug = ?, category_tag = ?, description = ?, details_html = ?, image = ?, video_url = ?, status = ?, start_date = ?, location = ?, display_order = ? WHERE id = ?");
                $stmt->execute([$title, $slug, $tag, $desc, $details, $image, $video, $status, $startDate, $location, $order, $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO programs (title, slug, category_tag, description, details_html, image, video_url, status, start_date, location, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $slug, $tag, $desc, $details, $image, $video, $status, $startDate, $location, $order]);
                $id = (int)$db->lastInsertId();
            }

            CacheManager::rebuild();
            echo json_encode(["success" => true, "id" => $id, "message" => "Program saved"]);
            exit;

        case 'delete_program':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            $db = Database::getConnection();
            $stmt = $db->prepare("DELETE FROM programs WHERE id = ?");
            $stmt->execute([$id]);
            CacheManager::rebuild();
            echo json_encode(["success" => true, "message" => "Program deleted"]);
            exit;

        case 'save_stat':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $db = Database::getConnection();

            $id = (int)($_POST['id'] ?? 0);
            $key = trim($_POST['metric_key'] ?? '');
            $labelEn = trim($_POST['label_en'] ?? '');
            $labelTa = trim($_POST['label_ta'] ?? '');
            $val = (int)($_POST['value'] ?? 0);
            $prefix = trim($_POST['prefix'] ?? '');
            $suffix = trim($_POST['suffix'] ?? '+');
            $order = (int)($_POST['display_order'] ?? 0);

            if ($id > 0) {
                $stmt = $db->prepare("UPDATE impact_stats SET metric_key = ?, label_en = ?, label_ta = ?, value_number = ?, prefix = ?, suffix = ?, display_order = ? WHERE id = ?");
                $stmt->execute([$key, $labelEn, $labelTa, $val, $prefix, $suffix, $order, $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO impact_stats (metric_key, label_en, label_ta, value_number, prefix, suffix, display_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$key, $labelEn, $labelTa, $val, $prefix, $suffix, $order]);
                $id = (int)$db->lastInsertId();
            }

            CacheManager::rebuild();
            echo json_encode(["success" => true, "id" => $id, "message" => "Impact stat saved"]);
            exit;

        case 'delete_stat':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            $db = Database::getConnection();
            $stmt = $db->prepare("DELETE FROM impact_stats WHERE id = ?");
            $stmt->execute([$id]);
            CacheManager::rebuild();
            echo json_encode(["success" => true, "message" => "Stat deleted"]);
            exit;

        case 'save_team_member':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $db = Database::getConnection();

            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $roleEn = trim($_POST['role_en'] ?? '');
            $roleTa = trim($_POST['role_ta'] ?? '');
            $bioEn = trim($_POST['bio_en'] ?? '');
            $bioTa = trim($_POST['bio_ta'] ?? '');
            $photo = trim($_POST['photo'] ?? '');
            $initials = trim($_POST['initials'] ?? '');
            $order = (int)($_POST['display_order'] ?? 0);

            if ($id > 0) {
                $stmt = $db->prepare("UPDATE team_members SET name = ?, role_en = ?, role_ta = ?, bio_en = ?, bio_ta = ?, photo = ?, initials = ?, display_order = ? WHERE id = ?");
                $stmt->execute([$name, $roleEn, $roleTa, $bioEn, $bioTa, $photo, $initials, $order, $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO team_members (name, role_en, role_ta, bio_en, bio_ta, photo, initials, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $roleEn, $roleTa, $bioEn, $bioTa, $photo, $initials, $order]);
                $id = (int)$db->lastInsertId();
            }

            CacheManager::rebuild();
            echo json_encode(["success" => true, "id" => $id, "message" => "Team member saved"]);
            exit;

        case 'delete_team_member':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            $db = Database::getConnection();
            $stmt = $db->prepare("DELETE FROM team_members WHERE id = ?");
            $stmt->execute([$id]);
            CacheManager::rebuild();
            echo json_encode(["success" => true, "message" => "Team member deleted"]);
            exit;

        case 'save_gallery_item':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $db = Database::getConnection();

            $id = (int)($_POST['id'] ?? 0);
            $albumId = (int)($_POST['album_id'] ?? 1);
            $type = trim($_POST['type'] ?? 'image');
            $src = trim($_POST['src'] ?? '');
            $thumb = trim($_POST['thumb'] ?? $src);
            $alt = trim($_POST['alt'] ?? '');
            $category = trim($_POST['category'] ?? 'Awareness');
            $span = trim($_POST['span'] ?? 'normal');
            $order = (int)($_POST['display_order'] ?? 0);

            if ($id > 0) {
                $stmt = $db->prepare("UPDATE gallery_items SET album_id = ?, type = ?, src = ?, thumb = ?, alt_text = ?, category = ?, span = ?, display_order = ? WHERE id = ?");
                $stmt->execute([$albumId, $type, $src, $thumb, $alt, $category, $span, $order, $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO gallery_items (album_id, type, src, thumb, alt_text, category, span, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$albumId, $type, $src, $thumb, $alt, $category, $span, $order]);
                $id = (int)$db->lastInsertId();
            }

            CacheManager::rebuild();
            echo json_encode(["success" => true, "id" => $id, "message" => "Gallery item saved"]);
            exit;

        case 'delete_gallery_item':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            $db = Database::getConnection();
            $stmt = $db->prepare("DELETE FROM gallery_items WHERE id = ?");
            $stmt->execute([$id]);
            CacheManager::rebuild();
            echo json_encode(["success" => true, "message" => "Gallery item deleted"]);
            exit;

        case 'save_document':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $db = Database::getConnection();

            $id = (int)($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $category = trim($_POST['category'] ?? 'Report');
            $filePath = trim($_POST['file_path'] ?? '');
            $fileSize = trim($_POST['file_size'] ?? '');
            $year = trim($_POST['published_year'] ?? date('Y'));

            if ($id > 0) {
                $stmt = $db->prepare("UPDATE documents SET title = ?, category = ?, file_path = ?, file_size = ?, published_year = ? WHERE id = ?");
                $stmt->execute([$title, $category, $filePath, $fileSize, $year, $id]);
            } else {
                $stmt = $db->prepare("INSERT INTO documents (title, category, file_path, file_size, published_year) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$title, $category, $filePath, $fileSize, $year]);
                $id = (int)$db->lastInsertId();
            }

            CacheManager::rebuild();
            echo json_encode(["success" => true, "id" => $id, "message" => "Document saved"]);
            exit;

        case 'delete_document':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            $db = Database::getConnection();
            $stmt = $db->prepare("DELETE FROM documents WHERE id = ?");
            $stmt->execute([$id]);
            CacheManager::rebuild();
            echo json_encode(["success" => true, "message" => "Document deleted"]);
            exit;

        // ---------------------------------------------------------
        // SUBMISSIONS & EXPORTS
        // ---------------------------------------------------------
        case 'get_submissions':
            Auth::requireAuth(['admin', 'editor']);
            $db = Database::getConnection();
            $stmt = $db->query("SELECT * FROM form_submissions ORDER BY submitted_at DESC LIMIT 200");
            echo json_encode($stmt->fetchAll());
            exit;

        case 'mark_submission_read':
            Auth::requireAuth(['admin', 'editor']);
            Auth::verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            $db = Database::getConnection();
            $stmt = $db->prepare("UPDATE form_submissions SET status = 'read' WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(["success" => true]);
            exit;

        case 'delete_submission':
            Auth::requireAuth(['admin']);
            Auth::verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            $db = Database::getConnection();
            $stmt = $db->prepare("DELETE FROM form_submissions WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(["success" => true]);
            exit;

        case 'export_submissions_csv':
            Auth::requireAuth(['admin', 'editor']);
            $db = Database::getConnection();
            $stmt = $db->query("SELECT id, form_type, name, email, phone, subject, message, status, ip_address, submitted_at FROM form_submissions ORDER BY submitted_at DESC");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="akneeswaram_inquiries_' . date('Y-m-d') . '.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Type', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Status', 'IP', 'Submitted At']);
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
            fclose($out);
            exit;

        case 'get_subscribers':
            Auth::requireAuth(['admin', 'editor']);
            $db = Database::getConnection();
            $stmt = $db->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC");
            echo json_encode($stmt->fetchAll());
            exit;

        case 'export_subscribers_csv':
            Auth::requireAuth(['admin', 'editor']);
            $db = Database::getConnection();
            $stmt = $db->query("SELECT id, email, status, subscribed_at, ip_address FROM newsletter_subscribers ORDER BY subscribed_at DESC");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="akneeswaram_subscribers_' . date('Y-m-d') . '.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Email', 'Status', 'Subscribed At', 'IP Address']);
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
            fclose($out);
            exit;

        case 'get_donations':
            Auth::requireAuth(['admin']);
            $db = Database::getConnection();
            $stmt = $db->query("SELECT * FROM donations ORDER BY created_at DESC");
            echo json_encode($stmt->fetchAll());
            exit;

        case 'update_donation_status':
            Auth::requireAuth(['admin']);
            Auth::verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            $status = trim($_POST['status'] ?? 'completed');
            $db = Database::getConnection();
            $stmt = $db->prepare("UPDATE donations SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            echo json_encode(["success" => true]);
            exit;

        case 'export_donations_csv':
            Auth::requireAuth(['admin']);
            $db = Database::getConnection();
            $stmt = $db->query("SELECT id, donor_name, donor_email, donor_phone, amount, currency, payment_method, transaction_ref, status, receipt_number, created_at FROM donations ORDER BY created_at DESC");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="akneeswaram_donations_' . date('Y-m-d') . '.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Donor Name', 'Email', 'Phone', 'Amount', 'Currency', 'Payment Method', 'Transaction Ref', 'Status', 'Receipt Number', 'Date']);
            foreach ($rows as $r) {
                fputcsv($out, $r);
            }
            fclose($out);
            exit;

        case 'get_activity_logs':
            Auth::requireAuth(['admin']);
            $db = Database::getConnection();
            $stmt = $db->query("SELECT * FROM activity_logs ORDER BY created_at DESC LIMIT 100");
            echo json_encode($stmt->fetchAll());
            exit;

        // ---------------------------------------------------------
        // USER & SECURITY MANAGEMENT
        // ---------------------------------------------------------
        case 'get_users':
            Auth::requireAuth(['admin']);
            $db = Database::getConnection();
            $stmt = $db->query("SELECT id, username, email, role, two_factor_enabled, failed_logins, created_at FROM users ORDER BY id ASC");
            echo json_encode($stmt->fetchAll());
            exit;

        case 'save_user':
            Auth::requireAuth(['admin']);
            Auth::verifyCsrf();
            $db = Database::getConnection();

            $id = (int)($_POST['id'] ?? 0);
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $role = trim($_POST['role'] ?? 'editor');
            $password = $_POST['password'] ?? '';

            if (empty($username) || empty($email)) {
                http_response_code(400);
                echo json_encode(["error" => "Username and email are required"]);
                exit;
            }

            if ($id > 0) {
                if (!empty($password)) {
                    $hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $db->prepare("UPDATE users SET username = ?, email = ?, role = ?, password_hash = ? WHERE id = ?");
                    $stmt->execute([$username, $email, $role, $hash, $id]);
                } else {
                    $stmt = $db->prepare("UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?");
                    $stmt->execute([$username, $email, $role, $id]);
                }
            } else {
                if (empty($password)) {
                    http_response_code(400);
                    echo json_encode(["error" => "Password is required for new users"]);
                    exit;
                }
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $stmt = $db->prepare("INSERT INTO users (username, email, role, password_hash) VALUES (?, ?, ?, ?)");
                $stmt->execute([$username, $email, $role, $hash]);
            }

            Auth::logActivity($_SESSION['user_id'] ?? null, 'save_user', 'users', "Saved user account: $username");
            echo json_encode(["success" => true, "message" => "User account saved successfully"]);
            exit;

        case 'delete_user':
            Auth::requireAuth(['admin']);
            Auth::verifyCsrf();
            $id = (int)($_POST['id'] ?? 0);
            if ($id === (int)$_SESSION['user_id']) {
                http_response_code(400);
                echo json_encode(["error" => "You cannot delete your own logged-in account."]);
                exit;
            }
            $db = Database::getConnection();
            $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(["success" => true, "message" => "User deleted"]);
            exit;

        case 'setup_2fa':
            Auth::requireAuth();
            Auth::verifyCsrf();
            $secret = Auth::generateTotpSecret();
            $_SESSION['pending_2fa_secret'] = $secret;
            $user = Auth::getCurrentUser();

            $qrUrl = "otpauth://totp/Akneeshwaram:" . urlencode($user['email']) . "?secret={$secret}&issuer=Akneeshwaram";
            echo json_encode([
                "secret" => $secret,
                "qr_url" => $qrUrl
            ]);
            exit;

        case 'verify_2fa':
            Auth::requireAuth();
            Auth::verifyCsrf();
            $code = trim($_POST['code'] ?? '');
            $secret = $_SESSION['pending_2fa_secret'] ?? '';

            if (empty($secret) || !Auth::verifyTotp($secret, $code)) {
                http_response_code(400);
                echo json_encode(["error" => "Invalid verification code. Please check your authenticator app."]);
                exit;
            }

            $user = Auth::getCurrentUser();
            $db = Database::getConnection();
            $stmt = $db->prepare("UPDATE users SET two_factor_secret = ?, two_factor_enabled = 1 WHERE id = ?");
            $stmt->execute([$secret, $user['id']]);
            $_SESSION['two_factor_enabled'] = 1;
            unset($_SESSION['pending_2fa_secret']);

            Auth::logActivity($user['id'], 'enable_2fa', 'security', "Enabled Two-Factor Authentication");
            echo json_encode(["success" => true, "message" => "Two-Factor Authentication successfully enabled!"]);
            exit;

        case 'disable_2fa':
            Auth::requireAuth();
            Auth::verifyCsrf();
            $user = Auth::getCurrentUser();
            $db = Database::getConnection();
            $stmt = $db->prepare("UPDATE users SET two_factor_secret = NULL, two_factor_enabled = 0 WHERE id = ?");
            $stmt->execute([$user['id']]);
            $_SESSION['two_factor_enabled'] = 0;

            Auth::logActivity($user['id'], 'disable_2fa', 'security', "Disabled Two-Factor Authentication");
            echo json_encode(["success" => true, "message" => "Two-Factor Authentication disabled."]);
            exit;

        // ---------------------------------------------------------
        // BACKUP & RESTORE
        // ---------------------------------------------------------
        case 'download_backup':
            BackupManager::createBackup();
            exit;

        case 'restore_backup':
            BackupManager::restoreBackup();
            exit;

        default:
            http_response_code(404);
            echo json_encode(["error" => "Unknown API action: " . htmlspecialchars($action)]);
            exit;
    }
} catch (Exception $e) {
    error_log("Akneeshwaram API exception: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(["error" => "An internal server error occurred."]);
    exit;
}
