<?php
/**
 * Akneeshwaram Content Management System
 * Database Initial Auto-Seeder
 */

if (!defined('AKN_CMS')) {
    define('AKN_CMS', true);
}
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/cache.php';

function seedDatabaseIfEmpty(): void {
    $db = Database::getConnection();

    // Check if blog_posts has records
    $cntStmt = $db->query("SELECT COUNT(*) as cnt FROM blog_posts");
    $cnt = (int)$cntStmt->fetch()['cnt'];

    if ($cnt > 0) {
        return; // Already seeded!
    }

    $jsonFile = CACHE_DIR . 'content.json';
    if (!file_exists($jsonFile)) {
        return;
    }

    $data = json_decode(file_get_contents($jsonFile), true);
    if (!$data) return;

    // 1. Seed Settings
    if (!empty($data['settings'])) {
        foreach ($data['settings'] as $k => $v) {
            $valStr = is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : (string)$v;
            $stmt = $db->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
            $stmt->execute([$k, $valStr]);
        }
    }

    // 2. Seed Impact Stats
    if (!empty($data['stats'])) {
        $stmt = $db->prepare("INSERT INTO impact_stats (metric_key, label_en, label_ta, value_number, prefix, suffix, display_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
        foreach ($data['stats'] as $s) {
            $stmt->execute([
                $s['metric_key'],
                $s['label_en'],
                $s['label_ta'] ?? '',
                $s['value'],
                $s['prefix'] ?? '',
                $s['suffix'] ?? '+',
                $s['display_order'] ?? 0
            ]);
        }
    }

    // 3. Seed Programs
    if (!empty($data['programs'])) {
        $stmt = $db->prepare("INSERT INTO programs (title, slug, category_tag, description, details_html, image, video_url, status, start_date, location, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($data['programs'] as $p) {
            $stmt->execute([
                $p['title'],
                $p['slug'],
                $p['tag'] ?? 'General',
                $p['description'] ?? '',
                $p['details_html'] ?? '',
                $p['image'] ?? '',
                $p['video_url'] ?? '',
                $p['status'] ?? 'ongoing',
                $p['start_date'] ?? '',
                $p['location'] ?? '',
                $p['display_order'] ?? 0
            ]);
        }
    }

    // 4. Seed Team
    if (!empty($data['team'])) {
        $stmt = $db->prepare("INSERT INTO team_members (name, role_en, role_ta, bio_en, bio_ta, photo, initials, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($data['team'] as $t) {
            $stmt->execute([
                $t['name'],
                $t['role_en'],
                $t['role_ta'] ?? '',
                $t['bio_en'] ?? '',
                $t['bio_ta'] ?? '',
                $t['image'] ?? '',
                $t['initials'] ?? '',
                $t['display_order'] ?? 0
            ]);
        }
    }

    // 5. Seed Albums & Gallery
    if (!empty($data['albums'])) {
        $stmt = $db->prepare("INSERT INTO gallery_albums (id, title, slug, description, cover_image, display_order) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($data['albums'] as $a) {
            $stmt->execute([
                $a['id'],
                $a['title'],
                $a['slug'],
                $a['description'] ?? '',
                $a['cover_image'] ?? '',
                $a['display_order'] ?? 0
            ]);
        }
    }

    if (!empty($data['gallery'])) {
        $stmt = $db->prepare("INSERT INTO gallery_items (album_id, type, src, thumb, alt_text, category, span, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($data['gallery'] as $g) {
            $stmt->execute([
                $g['album_id'] ?? 1,
                $g['type'] ?? 'image',
                $g['src'],
                $g['thumb'] ?? $g['src'],
                $g['alt'] ?? '',
                $g['category'] ?? 'General',
                $g['span'] ?? 'normal',
                $g['display_order'] ?? 0
            ]);
        }
    }

    // 6. Seed Blog Posts
    if (!empty($data['blogPosts'])) {
        $stmt = $db->prepare("INSERT INTO blog_posts (id, title, slug, category, tags, author, date, read_time, excerpt, content_html, featured_image, gallery_json, status, display_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'published', ?)");
        foreach ($data['blogPosts'] as $idx => $b) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $b['title'])));
            $galleryJson = !empty($b['gallery']) ? json_encode($b['gallery']) : '[]';
            $stmt->execute([
                $b['id'],
                $b['title'],
                $slug ?: ('post-' . $b['id']),
                $b['category'] ?? 'General',
                '',
                $b['author'] ?? 'Akneeshwaram',
                $b['date'] ?? '',
                $b['readTime'] ?? '3 min',
                $b['excerpt'] ?? '',
                $b['content'] ?? '',
                $b['image'] ?? '',
                $galleryJson,
                $idx
            ]);
        }
    }

    // 7. Seed Documents
    if (!empty($data['documents'])) {
        $stmt = $db->prepare("INSERT INTO documents (title, category, file_path, file_size, published_year, download_count) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($data['documents'] as $d) {
            $stmt->execute([
                $d['title'],
                $d['category'] ?? 'Report',
                $d['file_path'],
                $d['file_size'] ?? '',
                $d['published_year'] ?? '2025',
                $d['download_count'] ?? 0
            ]);
        }
    }
}

// Automatically trigger on inclusion if empty
seedDatabaseIfEmpty();
