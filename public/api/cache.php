<?php
/**
 * Akneeshwaram Content Management System
 * Cache Compiler & Sitemap Generator
 */

if (!defined('AKN_CMS')) {
    require_once __DIR__ . '/config.php';
}
require_once __DIR__ . '/db.php';

class CacheManager {
    public static function rebuild(): array {
        $db = Database::getConnection();

        // 1. Settings
        $settingsStmt = $db->query("SELECT setting_key, setting_value FROM settings");
        $rawSettings = $settingsStmt->fetchAll(PDO::FETCH_KEY_PAIR);
        $privateSettingKeys = ['secret_admin_slug'];
        $settings = [];
        foreach ($rawSettings as $k => $v) {
            if (in_array($k, $privateSettingKeys, true)) {
                continue;
            }
            $decoded = json_decode($v, true);
            $settings[$k] = (json_last_error() === JSON_ERROR_NONE) ? $decoded : $v;
        }

        // 2. Impact Stats
        $statsStmt = $db->query("SELECT id, metric_key, label_en, label_ta, value_number as value, prefix, suffix FROM impact_stats WHERE is_visible = 1 ORDER BY display_order ASC, id ASC");
        $stats = $statsStmt->fetchAll();

        // 3. Blog Posts (Only published, order by display_order, date DESC, id DESC)
        $blogStmt = $db->query("SELECT id, title, slug, category, tags, author, date, read_time as readTime, excerpt, content_html as content, featured_image as image, gallery_json, status, publish_at, meta_title, meta_description, og_image FROM blog_posts WHERE status = 'published' ORDER BY display_order ASC, id DESC");
        $rawPosts = $blogStmt->fetchAll();
        $blogPosts = [];
        foreach ($rawPosts as $p) {
            if (!empty($p['gallery_json'])) {
                $p['gallery'] = json_decode($p['gallery_json'], true) ?: [];
            } else {
                $p['gallery'] = [];
            }
            unset($p['gallery_json']);
            $blogPosts[] = $p;
        }

        // 4. Programs / Projects
        $progStmt = $db->query("SELECT id, title, slug, category_tag as tag, description, details_html, image, video_url, status, start_date, location FROM programs WHERE is_archived = 0 ORDER BY display_order ASC, id ASC");
        $programs = $progStmt->fetchAll();

        // 5. Team Members
        $teamStmt = $db->query("SELECT id, name, role_en, role_ta, bio_en, bio_ta, photo as image, initials FROM team_members WHERE is_visible = 1 ORDER BY display_order ASC, id ASC");
        $team = $teamStmt->fetchAll();

        // 6. Gallery Items & Albums
        $albumsStmt = $db->query("SELECT id, title, slug, description, cover_image FROM gallery_albums ORDER BY display_order ASC, id ASC");
        $albums = $albumsStmt->fetchAll();

        $galleryStmt = $db->query("SELECT id, album_id, type, src, thumb, alt_text as alt, category, span FROM gallery_items ORDER BY display_order ASC, id ASC");
        $gallery = $galleryStmt->fetchAll();

        // 7. Documents
        $docStmt = $db->query("SELECT id, title, category, file_path, file_size, published_year, download_count FROM documents WHERE is_visible = 1 ORDER BY id DESC");
        $documents = $docStmt->fetchAll();

        // Assemble full payload
        $payload = [
            'generated_at' => date('c'),
            'settings' => $settings,
            'stats' => $stats,
            'blogPosts' => $blogPosts,
            'programs' => $programs,
            'team' => $team,
            'albums' => $albums,
            'gallery' => $gallery,
            'documents' => $documents
        ];

        // Ensure cache directory exists
        if (!is_dir(CACHE_DIR)) {
            @mkdir(CACHE_DIR, 0755, true);
        }

        $jsonString = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        $tempFile = CACHE_DIR . 'content.json.tmp';
        $targetFile = CACHE_DIR . 'content.json';

        file_put_contents($tempFile, $jsonString, LOCK_EX);
        rename($tempFile, $targetFile);

        // Rebuild sitemap.xml as well
        self::generateSitemap($blogPosts, $programs);

        return $payload;
    }

    public static function generateSitemap(array $blogPosts, array $programs): void {
        $baseUrl = "https://akneeswaram.org";
        $now = date('Y-m-d');

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        // Core Static Pages
        $staticPages = [
            ['loc' => '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => '/about', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['loc' => '/projects', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['loc' => '/gallery', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['loc' => '/blog', 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => '/contact', 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        foreach ($staticPages as $page) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$baseUrl}{$page['loc']}</loc>\n";
            $xml .= "    <lastmod>{$now}</lastmod>\n";
            $xml .= "    <changefreq>{$page['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$page['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }

        // Blog Posts
        foreach ($blogPosts as $post) {
            $id = $post['id'];
            $xml .= "  <url>\n";
            $xml .= "    <loc>{$baseUrl}/blog/{$id}</loc>\n";
            $xml .= "    <lastmod>{$now}</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        $sitemapFile = __DIR__ . '/../sitemap.xml';
        @file_put_contents($sitemapFile, $xml);
    }
}
