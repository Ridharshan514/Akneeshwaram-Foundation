<?php
/**
 * Akneeshwaram Content Management System
 * Database Connection & Schema Installer
 */

if (!defined('AKN_CMS')) {
    require_once __DIR__ . '/config.php';
}

class Database {
    private static ?PDO $pdo = null;
    private static string $driver = 'mysql';

    public static function getConnection(): PDO {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        // Try MySQL first if credentials provided
        if (!empty(DB_NAME) && !empty(DB_PASS)) {
            try {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
                self::$driver = 'mysql';
                self::ensureSchema();
                return self::$pdo;
            } catch (PDOException $e) {
                // Fall through to SQLite fallback if MySQL is not reachable
                error_log("MySQL connection failed: " . $e->getMessage() . ". Falling back to SQLite.");
            }
        }

        // SQLite Fallback (Runs without cPanel DB configuration!)
        $dbDir = dirname(SQLITE_FALLBACK_FILE);
        if (!is_dir($dbDir)) {
            @mkdir($dbDir, 0755, true);
        }

        try {
            self::$pdo = new PDO("sqlite:" . SQLITE_FALLBACK_FILE, null, null, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            self::$pdo->exec("PRAGMA journal_mode = WAL;");
            self::$driver = 'sqlite';
            self::ensureSchema();
            return self::$pdo;
        } catch (PDOException $e) {
            error_log("SQLite connection failure: " . $e->getMessage());
            http_response_code(500);
            die(json_encode(["error" => "Database connection error."]));
        }
    }

    public static function getDriver(): string {
        return self::$driver;
    }

    /**
     * Auto-create database tables and seed initial content if empty
     */
    public static function ensureSchema(): void {
        $db = self::$pdo;
        $isSqlite = (self::$driver === 'sqlite');

        $autoInc = $isSqlite ? "INTEGER PRIMARY KEY AUTOINCREMENT" : "INT AUTO_INCREMENT PRIMARY KEY";
        $textType = "TEXT";
        $longText = $isSqlite ? "TEXT" : "LONGTEXT";

        // 1. Users Table
        $db->exec("CREATE TABLE IF NOT EXISTS users (
            id $autoInc,
            username VARCHAR(64) NOT NULL UNIQUE,
            email VARCHAR(191) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            role VARCHAR(32) DEFAULT 'editor',
            two_factor_secret VARCHAR(64) DEFAULT NULL,
            two_factor_enabled INT DEFAULT 0,
            failed_logins INT DEFAULT 0,
            locked_until VARCHAR(32) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 2. Settings Table (Key-Value)
        $db->exec("CREATE TABLE IF NOT EXISTS settings (
            setting_key VARCHAR(64) PRIMARY KEY,
            setting_value $longText
        )");

        // 3. Blog Posts
        $db->exec("CREATE TABLE IF NOT EXISTS blog_posts (
            id $autoInc,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL,
            category VARCHAR(64) DEFAULT 'General',
            tags VARCHAR(255) DEFAULT '',
            author VARCHAR(128) DEFAULT 'Akneeshwaram',
            date VARCHAR(64) DEFAULT '',
            read_time VARCHAR(32) DEFAULT '3 min',
            excerpt $textType,
            content_html $longText,
            featured_image VARCHAR(255) DEFAULT '',
            gallery_json $textType,
            status VARCHAR(32) DEFAULT 'published',
            publish_at VARCHAR(32) DEFAULT NULL,
            meta_title VARCHAR(255) DEFAULT '',
            meta_description $textType,
            og_image VARCHAR(255) DEFAULT '',
            display_order INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 4. Programs / Projects
        $db->exec("CREATE TABLE IF NOT EXISTS programs (
            id $autoInc,
            title VARCHAR(255) NOT NULL,
            slug VARCHAR(255) NOT NULL,
            category_tag VARCHAR(64) DEFAULT 'General',
            description $textType,
            details_html $longText,
            image VARCHAR(255) DEFAULT '',
            video_url VARCHAR(255) DEFAULT '',
            status VARCHAR(32) DEFAULT 'ongoing',
            start_date VARCHAR(64) DEFAULT '',
            location VARCHAR(128) DEFAULT '',
            display_order INT DEFAULT 0,
            is_archived INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 5. Impact Stats
        $db->exec("CREATE TABLE IF NOT EXISTS impact_stats (
            id $autoInc,
            metric_key VARCHAR(64) NOT NULL,
            label_en VARCHAR(128) NOT NULL,
            label_ta VARCHAR(128) DEFAULT '',
            value_number INT DEFAULT 0,
            prefix VARCHAR(16) DEFAULT '',
            suffix VARCHAR(16) DEFAULT '+',
            display_order INT DEFAULT 0,
            is_visible INT DEFAULT 1
        )");

        // 6. Team Members
        $db->exec("CREATE TABLE IF NOT EXISTS team_members (
            id $autoInc,
            name VARCHAR(128) NOT NULL,
            role_en VARCHAR(128) NOT NULL,
            role_ta VARCHAR(128) DEFAULT '',
            bio_en $textType,
            bio_ta $textType,
            photo VARCHAR(255) DEFAULT '',
            initials VARCHAR(8) DEFAULT '',
            display_order INT DEFAULT 0,
            is_visible INT DEFAULT 1
        )");

        // 7. Gallery Albums & Items
        $db->exec("CREATE TABLE IF NOT EXISTS gallery_albums (
            id $autoInc,
            title VARCHAR(128) NOT NULL,
            slug VARCHAR(128) NOT NULL,
            description $textType,
            cover_image VARCHAR(255) DEFAULT '',
            display_order INT DEFAULT 0
        )");

        $db->exec("CREATE TABLE IF NOT EXISTS gallery_items (
            id $autoInc,
            album_id INT DEFAULT 1,
            type VARCHAR(16) DEFAULT 'image',
            src VARCHAR(255) NOT NULL,
            thumb VARCHAR(255) DEFAULT '',
            alt_text VARCHAR(255) DEFAULT '',
            category VARCHAR(64) DEFAULT 'Awareness',
            span VARCHAR(16) DEFAULT 'normal',
            display_order INT DEFAULT 0
        )");

        // 8. Documents & Reports
        $db->exec("CREATE TABLE IF NOT EXISTS documents (
            id $autoInc,
            title VARCHAR(255) NOT NULL,
            category VARCHAR(64) DEFAULT 'Report',
            file_path VARCHAR(255) NOT NULL,
            file_size VARCHAR(32) DEFAULT '',
            published_year VARCHAR(16) DEFAULT '',
            download_count INT DEFAULT 0,
            is_visible INT DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 9. Contact & Volunteer Submissions
        $db->exec("CREATE TABLE IF NOT EXISTS form_submissions (
            id $autoInc,
            form_type VARCHAR(32) DEFAULT 'contact',
            name VARCHAR(128) NOT NULL,
            email VARCHAR(191) NOT NULL,
            phone VARCHAR(64) DEFAULT '',
            subject VARCHAR(255) DEFAULT '',
            message $textType,
            status VARCHAR(32) DEFAULT 'unread',
            ip_address VARCHAR(45) DEFAULT '',
            submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 10. Newsletter Subscribers
        $db->exec("CREATE TABLE IF NOT EXISTS newsletter_subscribers (
            id $autoInc,
            email VARCHAR(191) NOT NULL UNIQUE,
            ip_address VARCHAR(45) DEFAULT '',
            status VARCHAR(32) DEFAULT 'active',
            subscribed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 11. Activity Log
        $db->exec("CREATE TABLE IF NOT EXISTS activity_logs (
            id $autoInc,
            user_id INT DEFAULT NULL,
            username VARCHAR(64) DEFAULT 'system',
            action VARCHAR(64) NOT NULL,
            module VARCHAR(64) NOT NULL,
            details $textType,
            ip_address VARCHAR(45) DEFAULT '',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 12. Donations Table
        $db->exec("CREATE TABLE IF NOT EXISTS donations (
            id $autoInc,
            donor_name VARCHAR(128) NOT NULL,
            donor_email VARCHAR(191) NOT NULL,
            donor_phone VARCHAR(64) DEFAULT '',
            amount DECIMAL(10,2) DEFAULT 0.00,
            currency VARCHAR(8) DEFAULT 'LKR',
            payment_method VARCHAR(32) DEFAULT 'bank_transfer',
            transaction_ref VARCHAR(128) DEFAULT '',
            slip_image VARCHAR(255) DEFAULT '',
            status VARCHAR(32) DEFAULT 'pending',
            receipt_number VARCHAR(64) DEFAULT '',
            notes $textType,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // Check if initial admin user exists; if not, create default local development admin account
        $stmt = $db->query("SELECT COUNT(*) as cnt FROM users");
        $userCount = (int)$stmt->fetch()['cnt'];
        if ($userCount === 0) {
            $defaultEmail = getenv('DEFAULT_ADMIN_EMAIL') ?: 'admin@example.com';
            $defaultRawPass = getenv('DEFAULT_ADMIN_PASSWORD') ?: 'ChangeMeInProduction!123';
            $defaultPass = password_hash($defaultRawPass, PASSWORD_BCRYPT);
            $ins = $db->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
            $ins->execute(['admin', $defaultEmail, $defaultPass, 'admin']);
        }

        // Auto-seed initial content if tables are empty
        require_once __DIR__ . '/seed.php';
    }
}
