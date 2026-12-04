<?php
/**
 * Akneeshwaram Content Management System
 * Database & Core Configuration
 *
 * Copy `.env.example` to `.env` or set server environment variables
 * before deploying to production. Never commit real credentials.
 */

// Prevent direct script execution if accessed improperly
if (!defined('AKN_CMS')) {
    define('AKN_CMS', true);
}

// -------------------------------------------------------------
// 1. DATABASE CONFIGURATION
// -------------------------------------------------------------
// On cPanel / MySQL hosting: configure these via environment variables
// or update locally outside version control.
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_NAME', getenv('DB_NAME') ?: '');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('DB_CHARSET', 'utf8mb4');

// Fallback SQLite file when MySQL is not configured (local development / testing)
define('SQLITE_FALLBACK_FILE', __DIR__ . '/../data/akneeswaram.db');

// -------------------------------------------------------------
// 2. SECURITY & ADMIN URL CONFIGURATION
// -------------------------------------------------------------
// Custom non-guessable admin URL slug (change via environment variable in production)
define('DEFAULT_ADMIN_SLUG', getenv('DEFAULT_ADMIN_SLUG') ?: 'admin-portal-change-me');

// Cryptographic token salt (generate a unique random 64-character secret in production)
define('AUTH_SALT', getenv('AUTH_SALT') ?: 'change_this_to_a_random_64_char_secret_salt');

// Session settings
define('SESSION_LIFETIME', 3600); // 1 hour session
define('LOGIN_MAX_ATTEMPTS', 5);
define('LOGIN_LOCKOUT_TIME', 900); // 15 minutes lockout

// -------------------------------------------------------------
// 3. FILE STORAGE PATHS
// -------------------------------------------------------------
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('CACHE_DIR', __DIR__ . '/cache/');
define('BACKUP_DIR', __DIR__ . '/../backups/');

// Notification email for contact & volunteer submissions
define('ADMIN_NOTIFICATION_EMAIL', getenv('ADMIN_NOTIFICATION_EMAIL') ?: 'admin@example.com');

// Helper to get active admin slug
function get_admin_slug() {
    $configFile = __DIR__ . '/cache/admin_slug.txt';
    if (file_exists($configFile)) {
        $slug = trim(file_get_contents($configFile));
        if (!empty($slug)) return $slug;
    }
    return DEFAULT_ADMIN_SLUG;
}
