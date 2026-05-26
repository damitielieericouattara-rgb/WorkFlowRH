<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireAuth();
$pageTitle = 'Mes fiches de paie';
$payrolls = PayrollModel::list(['user_id' => user_id()]);
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="table-wrap"><table>
    <thead><tr><th>Période</th><th>Brut</th><th>Net</th><th>Statut</th><th>Action</th></tr></thead>
    <tbody>
    <?php foreach ($payrolls as $p): ?>
    <tr>
        <td><?= months_list()[(int)$p['period_month']] ?? '' ?> <?= $p['period_year'] ?></td>
        <td><?= format_money((float)$p['gross_salary']) ?></td>
        <td><?= format_money((float)$p['net_salary']) ?></td>
        <td><span class="badge badge-<?= $p['status']==='validated'?'success':'warning' ?>"><?= e($p['status']) ?></span></td>
        <td>
            <?php if ($p['status'] === 'validated'): ?>
            <a href="<?= base_url('exports/payslip.php?id=' . $p['id']) ?>" target="_blank" class="btn btn-sm btn-primary">PDF</a>
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
