<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['manager']);
$pageTitle = 'Dashboard manager';
$departmentId = (int) Session::get('user_department_id');
$attendance = AttendanceModel::stats($departmentId);
$team = Employee::all($departmentId);
$leaves = LeaveModel::all($departmentId);
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<section class="grid grid-4"><article class="card"><h3>Équipe</h3><div class="stat-value"><?= count($team) ?></div></article><article class="card"><h3>Présents</h3><div class="stat-value"><?= $attendance['present_today'] ?></div></article><article class="card"><h3>Retards</h3><div class="stat-value"><?= $attendance['late_today'] ?></div></article><article class="card"><h3>Congés</h3><div class="stat-value"><?= count($leaves) ?></div></article></section>
<section class="card mt"><h2>Équipe du jour</h2><div class="table-wrap"><table><thead><tr><th>Employé</th><th>Poste</th><th>Solde congés</th></tr></thead><tbody><?php foreach ($team as $e): ?><tr><td><?= e($e['first_name'].' '.$e['last_name']) ?></td><td><?= e($e['job_title']) ?></td><td><?= e((string)$e['annual_leave_balance']) ?></td></tr><?php endforeach; ?></tbody></table></div></section>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
