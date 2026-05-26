<?php
declare(strict_types=1);

class ContractModel
{
    public static function all(?int $userId = null): array
    {
        $where = $userId ? 'WHERE c.user_id = ?' : '';
        $params = $userId ? [$userId] : [];
        return Database::fetchAll(
            "SELECT c.*, u.first_name, u.last_name, u.employee_number
             FROM contracts c
             JOIN users u ON u.id = c.user_id
             $where
             ORDER BY c.created_at DESC",
            $params
        );
    }

    public static function expiringSoon(): array
    {
        return Database::fetchAll(
            "SELECT c.*, u.first_name, u.last_name
             FROM contracts c
             JOIN users u ON u.id = c.user_id
             WHERE c.end_date IS NOT NULL AND c.end_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 45 DAY)
             ORDER BY c.end_date"
        );
    }

    public static function create(array $data, ?array $file = null): int
    {
        $filename = null;
        if ($file && !empty($file['name'])) {
            $filename = Security::secureUpload($file, app_config('paths')['contracts'], ['pdf', 'doc', 'docx']);
        }
        $id = Database::insert('contracts', [
            'user_id' => (int) $data['user_id'],
            'contract_type' => $data['contract_type'],
            'title' => trim((string) $data['title']),
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?: null,
            'salary' => (float) $data['salary'],
            'file_path' => $filename,
            'status' => 'active',
            'created_by' => user_id(),
        ]);
        audit_log('contract.create', 'contract', $id);
        return $id;
    }
}
