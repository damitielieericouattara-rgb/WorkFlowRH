<?php
declare(strict_types=1);

class NotificationModel
{
    public static function countUnread(int $userId): int
    {
        try {
            return (int) (Database::fetch('SELECT COUNT(*) c FROM notifications WHERE user_id = ? AND is_read = 0', [$userId])['c'] ?? 0);
        } catch (Throwable $e) {
            return 0;
        }
    }

    public static function latest(int $userId, int $limit = 10): array
    {
        return Database::fetchAll(
            'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT ' . (int) $limit,
            [$userId]
        );
    }
}
