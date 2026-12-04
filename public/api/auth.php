<?php
/**
 * Akneeshwaram Content Management System
 * Authentication, Session Security, CSRF & 2FA (TOTP)
 */

if (!defined('AKN_CMS')) {
    require_once __DIR__ . '/config.php';
}
require_once __DIR__ . '/db.php';

class Auth {
    public static function startSession(): void {
        if (session_status() === PHP_SESSION_NONE) {
            $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
            session_set_cookie_params([
                'lifetime' => SESSION_LIFETIME,
                'path' => '/',
                'domain' => '',
                'secure' => $isHttps,
                'httponly' => true,
                'samesite' => 'Strict'
            ]);
            session_start();
        }
    }

    public static function getCsrfToken(): string {
        self::startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf(): bool {
        self::startSession();
        $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
            http_response_code(403);
            echo json_encode(["error" => "Invalid or expired CSRF token"]);
            exit;
        }
        return true;
    }

    public static function getCurrentUser(): ?array {
        self::startSession();
        if (empty($_SESSION['user_id'])) {
            return null;
        }
        return [
            'id' => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role'],
            'two_factor_enabled' => $_SESSION['two_factor_enabled'] ?? 0
        ];
    }

    public static function requireAuth(array $allowedRoles = []): array {
        $user = self::getCurrentUser();
        if (!$user) {
            http_response_code(401);
            echo json_encode(["error" => "Unauthorized. Please log in."]);
            exit;
        }
        if (!empty($allowedRoles) && !in_array($user['role'], $allowedRoles)) {
            http_response_code(403);
            echo json_encode(["error" => "Forbidden. Insufficient permissions."]);
            exit;
        }
        return $user;
    }

    public static function login(string $username, string $password, ?string $totpCode = null): array {
        self::startSession();
        $db = Database::getConnection();
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        // Check Rate Limiting
        $lockStmt = $db->prepare("SELECT failed_logins, locked_until FROM users WHERE username = ? OR email = ?");
        $lockStmt->execute([$username, $username]);
        $row = $lockStmt->fetch();

        if ($row && !empty($row['locked_until']) && strtotime($row['locked_until']) > time()) {
            $remain = ceil((strtotime($row['locked_until']) - time()) / 60);
            return [
                'success' => false,
                'error' => "Account locked due to consecutive failed attempts. Try again in $remain minutes."
            ];
        }

        $stmt = $db->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            // Increment failed attempts
            if ($user) {
                $newFailed = ($user['failed_logins'] ?? 0) + 1;
                $lockedUntil = null;
                if ($newFailed >= LOGIN_MAX_ATTEMPTS) {
                    $lockedUntil = date('Y-m-d H:i:s', time() + LOGIN_LOCKOUT_TIME);
                }
                $upd = $db->prepare("UPDATE users SET failed_logins = ?, locked_until = ? WHERE id = ?");
                $upd->execute([$newFailed, $lockedUntil, $user['id']]);
            }
            self::logActivity(null, 'login_failed', 'auth', "Failed login for $username from $ip");
            return ['success' => false, 'error' => "Invalid username or password"];
        }

        // Check 2FA if enabled
        if (!empty($user['two_factor_enabled']) && !empty($user['two_factor_secret'])) {
            if (empty($totpCode)) {
                return [
                    'success' => false,
                    'require_2fa' => true,
                    'message' => "Two-factor authentication code required"
                ];
            }
            if (!self::verifyTotp($user['two_factor_secret'], $totpCode)) {
                return ['success' => false, 'error' => "Invalid 2FA verification code"];
            }
        }

        // Reset failed logins
        $reset = $db->prepare("UPDATE users SET failed_logins = 0, locked_until = NULL WHERE id = ?");
        $reset->execute([$user['id']]);

        // Regenerate session ID to prevent session fixation
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['two_factor_enabled'] = $user['two_factor_enabled'] ?? 0;

        self::logActivity($user['id'], 'login_success', 'auth', "User logged in from $ip");

        return [
            'success' => true,
            'user' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'role' => $user['role']
            ],
            'csrf_token' => self::getCsrfToken()
        ];
    }

    public static function logout(): void {
        self::startSession();
        $user = self::getCurrentUser();
        if ($user) {
            self::logActivity($user['id'], 'logout', 'auth', "User logged out");
        }
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function logActivity(?int $userId, string $action, string $module, string $details): void {
        try {
            $db = Database::getConnection();
            $username = 'anonymous';
            if ($userId) {
                $u = $db->prepare("SELECT username FROM users WHERE id = ?");
                $u->execute([$userId]);
                $username = $u->fetchColumn() ?: 'unknown';
            }
            $stmt = $db->prepare("INSERT INTO activity_logs (user_id, username, action, module, details, ip_address) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$userId, $username, $action, $module, $details, $_SERVER['REMOTE_ADDR'] ?? '']);
        } catch (Exception $e) {
            // Don't halt on logging error
        }
    }

    // -------------------------------------------------------------
    // Pure PHP RFC 6238 TOTP Implementation (No external Composer packages needed)
    // -------------------------------------------------------------
    public static function generateTotpSecret(int $length = 16): string {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < $length; $i++) {
            $secret .= $chars[random_int(0, 31)];
        }
        return $secret;
    }

    public static function getTotpCode(string $secret, ?int $timeSlice = null): string {
        if ($timeSlice === null) {
            $timeSlice = floor(time() / 30);
        }
        $secretKey = self::base32Decode($secret);
        $time = pack("N*", 0) . pack("N*", $timeSlice);
        $hm = hash_hmac('sha1', $time, $secretKey, true);
        $offset = ord(substr($hm, -1)) & 0x0F;
        $hashpart = substr($hm, $offset, 4);
        $value = unpack("N", $hashpart)[1] & 0x7FFFFFFF;
        $modulo = pow(10, 6);
        return str_pad((string)($value % $modulo), 6, '0', STR_PAD_LEFT);
    }

    public static function verifyTotp(string $secret, string $code, int $discrepancy = 1): bool {
        $currentTimeSlice = floor(time() / 30);
        for ($i = -$discrepancy; $i <= $discrepancy; $i++) {
            $calculatedCode = self::getTotpCode($secret, $currentTimeSlice + $i);
            if (hash_equals($calculatedCode, trim($code))) {
                return true;
            }
        }
        return false;
    }

    private static function base32Decode(string $b32): string {
        $b32 = strtoupper($b32);
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $buffer = 0;
        $bufferSize = 0;
        $output = '';
        for ($i = 0; $i < strlen($b32); $i++) {
            $val = strpos($chars, $b32[$i]);
            if ($val === false) continue;
            $buffer = ($buffer << 5) | $val;
            $bufferSize += 5;
            if ($bufferSize >= 8) {
                $bufferSize -= 8;
                $output .= chr(($buffer >> $bufferSize) & 0xFF);
            }
        }
        return $output;
    }
}
