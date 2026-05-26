<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['admin_rh', 'super_admin']);
$pageTitle = 'Gestion des salaires';
$month = (int) get('month', date('n'));
$year = (int) get('year', date('Y'));
$payrolls = PayrollModel::list(['month' => $month, 'year' => $year]);
$employees = UserModel::all(['is_active' => 1]);
if (is_post() && post('bulk_calculate')) {
    Middleware::validateCsrf();
    foreach ($employees as $emp) {
        if ($emp['role_slug'] === 'employee' || $emp['role_slug'] === 'manager') {
            PayrollModel::calculate((int)$emp['id'], $month, $year);
        }
    }
    Session::flash('success', 'Calcul en masse terminé.');
    redirect(base_url('views/admin/payroll.php?month='.$month.'&year='.$year));
}
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="page-header">
    <form class="filters" method="GET">
        <select name="month"><?php foreach (months_list() as $n=>$name): ?>
        <option value="<?= $n ?>" <?= $month==$n?'selected':'' ?>><?= $name ?></option><?php endforeach; ?></select>
        <input type="number" name="year" value="<?= $year ?>">
        <button class="btn btn-primary">Afficher</button>
    </form>
    <form method="POST"><?= Security::csrfField() ?>
        <input type="hidden" name="bulk_calculate" value="1">
        <button class="btn btn-success">Calculer toutes les paies</button>
    </form>
</div>
<div class="table-wrap"><table>
    <thead><tr><th>Employé</th><th>Brut</th><th>CNPS</th><th>Impôt</th><th>Net</th><th>Statut</th><th>Actions</th></tr></thead>
    <tbody><?php foreach ($payrolls as $p): ?><tr>
        <td><?= e($p['first_name'].' '.$p['last_name']) ?></td>
        <td><?= format_money((float)$p['gross_salary']) ?></td>
        <td><?= format_money((float)$p['cnps_amount']) ?></td>
        <td><?= format_money((float)$p['tax_amount']) ?></td>
        <td><?= format_money((float)$p['net_salary']) ?></td>
        <td><span class="badge badge-<?= $p['status']==='validated'?'success':'warning' ?>"><?= e($p['status']) ?></span></td>
        <td>
            <?php if ($p['status']==='draft'): ?>
            <form method="POST" action="<?= base_url('controllers/actions.php') ?>" style="display:inline"><?= Security::csrfField() ?>
            <input type="hidden" name="action" value="payroll_validate"><input type="hidden" name="payroll_id" value="<?= $p['id'] ?>">
            <button class="btn btn-sm btn-primary">Valider</button></form>
            <?php endif; ?>
            <a href="<?= base_url('exports/payslip.php?id='.$p['id']) ?>" target="_blank" class="btn btn-sm btn-outline">PDF</a>
        </td>
    </tr><?php endforeach; ?></tbody>
</table></div>
<p style="margin-top:1rem">Calcul individuel :</p>
<form method="POST" action="<?= base_url('controllers/actions.php') ?>" class="filters"><?= Security::csrfField() ?>
<input type="hidden" name="action" value="payroll_calculate">
<select name="user_id"><?php foreach ($employees as $e): ?><option value="<?= $e['id'] ?>"><?= e($e['first_name'].' '.$e['last_name']) ?></option><?php endforeach; ?></select>
<input type="hidden" name="month" value="<?= $month ?>"><input type="hidden" name="year" value="<?= $year ?>">
<button class="btn btn-outline">Calculer</button>
</form>
<a href="<?= base_url('exports/payroll_bank.php?month='.$month.'&year='.$year) ?>" class="btn btn-outline" style="margin-top:1rem">Export virements CSV</a>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
