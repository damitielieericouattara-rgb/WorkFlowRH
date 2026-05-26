<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['super_admin', 'admin_rh']);
if (is_post()) {
    Middleware::validateCsrf();
    if ($_POST['op'] === 'generate') PayrollModel::generate((int)$_POST['user_id'], (int)$_POST['month'], (int)$_POST['year'], (float)$_POST['bonuses'], (float)$_POST['deductions']);
    if ($_POST['op'] === 'validate') PayrollModel::validatePayroll((int)$_POST['payroll_id']);
    Session::flash('success', 'Paie mise à jour.');
    redirect(base_url('admin/payroll.php'));
}
$pageTitle = 'Salaires';
$rows = PayrollModel::all();
$employees = Employee::all();
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<div class="page-header"><h1>Salaires</h1><button class="btn btn-primary" data-modal="payrollModal">Calculer une paie</button></div>
<div class="table-wrap"><table><thead><tr><th>Employé</th><th>Période</th><th>Brut</th><th>Net</th><th>Statut</th><th>Action</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['first_name'].' '.$r['last_name']) ?></td><td><?= months_list()[(int)$r['period_month']] ?> <?= $r['period_year'] ?></td><td><?= format_money((float)$r['gross_salary']) ?></td><td><?= format_money((float)$r['net_salary']) ?></td><td><span class="badge badge-info"><?= e($r['status']) ?></span></td><td><form method="post" class="inline-form"><?= Security::csrfField() ?><input type="hidden" name="op" value="validate"><input type="hidden" name="payroll_id" value="<?= $r['id'] ?>"><button class="btn btn-sm btn-success">Valider</button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
<div class="modal-overlay hidden" id="payrollModal"><form method="post" class="modal"><?= Security::csrfField() ?><input type="hidden" name="op" value="generate"><div class="modal-header"><h2>Calcul paie</h2><button type="button" data-close>&times;</button></div><div class="modal-body grid grid-2"><div><label>Employé</label><select name="user_id"><?php foreach ($employees as $e): ?><option value="<?= $e['id'] ?>"><?= e($e['first_name'].' '.$e['last_name']) ?></option><?php endforeach; ?></select></div><div><label>Mois</label><select name="month"><?php foreach (months_list() as $k=>$m): ?><option value="<?= $k ?>" <?= $k==(int)date('m')?'selected':'' ?>><?= $m ?></option><?php endforeach; ?></select></div><div><label>Année</label><input type="number" name="year" value="<?= date('Y') ?>"></div><div><label>Primes</label><input type="number" name="bonuses" value="0"></div><div><label>Retenues</label><input type="number" name="deductions" value="0"></div></div><div class="modal-footer"><button class="btn btn-primary">Calculer</button></div></form></div>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
