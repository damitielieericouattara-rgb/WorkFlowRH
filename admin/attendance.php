<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['super_admin', 'admin_rh']);
$pageTitle = 'Présences';
$rows = AttendanceModel::today();
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<div class="page-header"><h1>Présences du jour</h1><a class="btn btn-outline" href="<?= base_url('admin/reports.php?type=attendance') ?>">Exporter</a></div>
<div class="table-wrap"><table><thead><tr><th>Employé</th><th>Département</th><th>Entrée</th><th>Sortie</th><th>Temps</th><th>Retard</th><th>Méthode</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['first_name'].' '.$r['last_name']) ?></td><td><?= e($r['department_name']) ?></td><td><?= format_datetime($r['check_in']) ?></td><td><?= format_datetime($r['check_out']) ?></td><td><?= (int)$r['total_minutes'] ?> min</td><td><?= (int)$r['late_minutes'] ?> min</td><td><?= e($r['check_in_method']) ?></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
