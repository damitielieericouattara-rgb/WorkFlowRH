<?php
declare(strict_types=1);

class Session
{
    private static bool $started = false;

    public static function start(): void
    {
        if (self::$started) {
            return;
        }
        $app = require __DIR__ . '/config/app.php';
        date_default_timezone_set($app['timezone']);

        ini_set('session.cookie_httponly', '1');
        ini_set('session.cookie_samesite', 'Strict');
        ini_set('session.use_strict_mode', '1');
        if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
            ini_set('session.cookie_secure', '1');
        }

        session_name($app['session_name']);
        session_start();
        self::$started = true;

        self::checkTimeout();
        self::validateFingerprint();
    }

    private static function checkTimeout(): void
    {
        $lifetime = (int) (self::getSetting('session_lifetime') ?: 3600);
        $now = time();
        if (isset($_SESSION['_last_activity']) && ($now - $_SESSION['_last_activity']) > $lifetime) {
            self::destroy();
            return;
        }
        $_SESSION['_last_activity'] = $now;
    }

    private static function validateFingerprint(): void
    {
        $fp = hash('sha256', Security::clientIp() . Security::userAgent());
        if (isset($_SESSION['_fingerprint']) && $_SESSION['_fingerprint'] !== $fp) {
            self::destroy();
            return;
        }
        if (!isset($_SESSION['_fingerprint'])) {
            $_SESSION['_fingerprint'] = $fp;
        }
    }

    public static function get(string $key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function has(string $key): bool
    {
        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        self::$started = false;
    }

    private static function getSetting(string $key): ?string
    {
        static $cache = [];
        if (!isset($cache[$key])) {
            try {
                $row = Database::fetch('SELECT setting_value FROM system_settings WHERE setting_key = ?', [$key]);
                $cache[$key] = $row['setting_value'] ?? null;
            } catch (Throwable $e) {
                return null;
            }
        }
        return $cache[$key];
    }

    public static function flash(string $key, ?string $message = null): ?string
    {
        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }
        $msg = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $msg;
    }
}
