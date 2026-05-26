<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['super_admin']);
header('Location: ' . base_url('views/admin/employees.php'));
exit;
