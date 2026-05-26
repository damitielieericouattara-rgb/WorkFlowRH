<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['employee']);
$pageTitle = 'Mes fiches de paie';
$rows = PayrollModel::all((int)user_id());
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<h1>Fiches de paie</h1><div class="table-wrap"><table><thead><tr><th>Période</th><th>Brut</th><th>Net</th><th>Statut</th><th>PDF</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= months_list()[(int)$r['period_month']] ?> <?= $r['period_year'] ?></td><td><?= format_money((float)$r['gross_salary']) ?></td><td><?= format_money((float)$r['net_salary']) ?></td><td><span class="badge badge-info"><?= e($r['status']) ?></span></td><td><a class="btn btn-sm btn-outline" href="<?= base_url('employee/payslip.php?id='.$r['id']) ?>" target="_blank">Imprimer</a></td></tr><?php endforeach; ?></tbody></table></div>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
