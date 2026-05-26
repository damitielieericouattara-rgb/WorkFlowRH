<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
Middleware::requireRole(['admin_rh', 'super_admin']);
$leaves = LeaveModel::list();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="conges.csv"');
$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
fputcsv($out, ['Employé', 'Type', 'Début', 'Fin', 'Jours', 'Statut'], ';');
foreach ($leaves as $l) {
    fputcsv($out, [$l['first_name'].' '.$l['last_name'], $l['leave_type_name'], $l['start_date'], $l['end_date'], $l['days_count'], $l['status']], ';');
}
exit;
