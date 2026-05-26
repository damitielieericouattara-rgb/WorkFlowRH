<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['manager', 'super_admin', 'admin_rh']);
$pageTitle = 'Mon équipe';
$team = UserModel::teamMembers((int) user_id());
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="grid grid-3">
<?php foreach ($team as $m):
    $today = Database::fetch('SELECT * FROM attendance_sessions WHERE user_id = ? AND work_date = CURDATE()', [$m['id']]);
?>
<div class="card">
    <h3><?= e($m['first_name'].' '.$m['last_name']) ?></h3>
    <p><?= e($m['job_title'] ?? '') ?></p>
    <p>Statut : <?php if ($today && $today['check_in']): ?><span class="badge badge-success">Présent</span><?php else: ?><span class="badge badge-danger">Absent</span><?php endif; ?></p>
</div>
<?php endforeach; ?>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
