<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['admin_rh', 'super_admin']);
$pageTitle = 'Tableau de bord RH';
$attendance = AttendanceModel::todayStats();
$pendingHr = Database::fetch('SELECT COUNT(*) AS c FROM leave_requests WHERE status = "manager_approved"')['c'];
$expiring = ContractModel::expiringCount();
$payrollPending = Database::fetch('SELECT COUNT(*) AS c FROM payrolls WHERE status = "draft" AND period_month = ? AND period_year = ?', [(int)date('n'), (int)date('Y')])['c'];
$massSalary = PayrollModel::massSalary((int)date('n'), (int)date('Y'));
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="grid grid-4">
    <div class="card"><h3>Présents aujourd'hui</h3><div class="stat-value"><?= $attendance['present'] ?>/<?= $attendance['total'] ?></div></div>
    <div class="card"><h3>Congés à valider RH</h3><div class="stat-value"><?= (int)$pendingHr ?></div></div>
    <div class="card"><h3>Contrats expirant (30j)</h3><div class="stat-value" style="color:var(--warning)"><?= $expiring ?></div></div>
    <div class="card"><h3>Masse salariale (mois)</h3><div class="stat-value" style="font-size:1.1rem"><?= format_money($massSalary) ?></div></div>
</div>
<div class="grid grid-2" style="margin-top:1.5rem">
    <div class="card"><h3>Paies en brouillon</h3><div class="stat-value"><?= (int)$payrollPending ?></div>
        <a href="<?= base_url('views/admin/payroll.php') ?>" class="btn btn-primary" style="margin-top:1rem">Gérer les salaires</a>
    </div>
    <div class="card"><h3>Liens rapides</h3>
        <div style="display:flex;flex-direction:column;gap:0.5rem;margin-top:1rem">
            <a href="<?= base_url('views/admin/employees.php') ?>">Employés</a>
            <a href="<?= base_url('views/admin/leaves.php') ?>">Congés</a>
            <a href="<?= base_url('views/admin/contracts.php') ?>">Contrats</a>
            <a href="<?= base_url('views/admin/reports.php') ?>">Rapports</a>
        </div>
    </div>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
