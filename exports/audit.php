<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
Middleware::requireRole(['super_admin', 'admin_rh']);
$logs = Database::fetchAll('SELECT a.*, u.email FROM audit_logs a LEFT JOIN users u ON u.id = a.user_id ORDER BY a.created_at DESC LIMIT 5000');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="audit_rh.csv"');
$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
fputcsv($out, ['Date', 'Utilisateur', 'Action', 'Entité', 'IP'], ';');
foreach ($logs as $l) {
    fputcsv($out, [$l['created_at'], $l['email'] ?? 'system', $l['action'], $l['entity_type'].':'.$l['entity_id'], $l['ip_address']], ';');
}
exit;
