<?php
declare(strict_types=1);

class Security
{
    public static function escape(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['_csrf_token'])) {
            $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf_token'];
    }

    public static function csrfField(): string
    {
        $token = self::csrfToken();
        return '<input type="hidden" name="_csrf_token" value="' . self::escape($token) . '">';
    }

    public static function validateCsrf(?string $token): bool
    {
        if (empty($_SESSION['_csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['_csrf_token'], $token);
    }

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public static function sanitizeEmail(string $email): string
    {
        return filter_var(trim($email), FILTER_SANITIZE_EMAIL) ?: '';
    }

    public static function clientIp(): string
    {
        $keys = ['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'];
        foreach ($keys as $key) {
            if (!empty($_SERVER[$key])) {
                $ip = explode(',', $_SERVER[$key])[0];
                return trim($ip);
            }
        }
        return '0.0.0.0';
    }

    public static function userAgent(): string
    {
        return substr($_SERVER['HTTP_USER_AGENT'] ?? 'unknown', 0, 500);
    }

    public static function rateLimit(string $identifier, string $endpoint, int $maxAttempts = 5, int $windowSeconds = 900): bool
    {
        $db = Database::getInstance();
        $windowStart = date('Y-m-d H:i:s', time() - $windowSeconds);

        Database::query(
            'DELETE FROM rate_limits WHERE window_start < ?',
            [$windowStart]
        );

        $row = Database::fetch(
            'SELECT * FROM rate_limits WHERE identifier = ? AND endpoint = ?',
            [$identifier, $endpoint]
        );

        if ($row) {
            if ((int) $row['attempts'] >= $maxAttempts) {
                return false;
            }
            Database::update('rate_limits', [
                'attempts' => (int) $row['attempts'] + 1,
            ], 'id = ?', [(int) $row['id']]);
        } else {
            Database::insert('rate_limits', [
                'identifier' => $identifier,
                'endpoint'   => $endpoint,
                'attempts'   => 1,
            ]);
        }
        return true;
    }

    public static function resetRateLimit(string $identifier, string $endpoint): void
    {
        Database::query(
            'DELETE FROM rate_limits WHERE identifier = ? AND endpoint = ?',
            [$identifier, $endpoint]
        );
    }

    public static function secureUpload(array $file, string $destDir, array $allowedExt): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
            return null;
        }
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExt, true)) {
            return null;
        }
        if ($file['size'] > 10 * 1024 * 1024) {
            return null;
        }
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        $allowedMimes = [
            'pdf'  => 'application/pdf',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'doc'  => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        ];
        if (isset($allowedMimes[$ext]) && $mime !== $allowedMimes[$ext]) {
            return null;
        }
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }
        $filename = bin2hex(random_bytes(16)) . '.' . $ext;
        $path = rtrim($destDir, '/\\') . DIRECTORY_SEPARATOR . $filename;
        if (move_uploaded_file($file['tmp_name'], $path)) {
            return $filename;
        }
        return null;
    }

    public static function regenerateSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
    }
}
