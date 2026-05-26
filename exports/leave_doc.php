<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/PdfGenerator.php';
Middleware::requireAuth();
Middleware::requireRole(['admin_rh', 'super_admin']);

$id = (int) get('id', 0);
$leave = Database::fetch(
    'SELECT lr.*, u.first_name, u.last_name, lt.name AS leave_type_name FROM leave_requests lr
     JOIN users u ON u.id = lr.user_id JOIN leave_types lt ON lt.id = lr.leave_type_id WHERE lr.id = ?',
    [$id]
);
if (!$leave || $leave['status'] !== 'hr_approved') { exit('Non disponible'); }
echo PdfGenerator::leaveDocument($leave);
