<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['manager']);
$pageTitle = 'Présences équipe';
$rows = AttendanceModel::today((int)Session::get('user_department_id'));
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<h1>Présences équipe</h1><div class="table-wrap"><table><thead><tr><th>Employé</th><th>Entrée</th><th>Sortie</th><th>Retard</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= e($r['first_name'].' '.$r['last_name']) ?></td><td><?= format_datetime($r['check_in']) ?></td><td><?= format_datetime($r['check_out']) ?></td><td><?= (int)$r['late_minutes'] ?> min</td></tr><?php endforeach; ?></tbody></table></div>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
