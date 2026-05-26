<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['admin_rh', 'super_admin']);
$pageTitle = 'Rapports & Exports';
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="grid grid-3">
    <div class="card">
        <h3>Rapport présences</h3>
        <p>Export journalier, hebdomadaire ou mensuel</p>
        <a href="<?= base_url('exports/attendance.php?from='.date('Y-m-01').'&to='.date('Y-m-d')) ?>" class="btn btn-primary">CSV Présences</a>
    </div>
    <div class="card">
        <h3>Masse salariale</h3>
        <p>État des salaires du mois en cours</p>
        <a href="<?= base_url('exports/payroll_bank.php?month='.date('n').'&year='.date('Y')) ?>" class="btn btn-primary">CSV Virements</a>
    </div>
    <div class="card">
        <h3>Audit RH</h3>
        <p>Historique des actions administratives</p>
        <a href="<?= base_url('exports/audit.php') ?>" class="btn btn-primary">CSV Audit</a>
    </div>
    <div class="card">
        <h3>Congés</h3>
        <a href="<?= base_url('exports/leaves.php') ?>" class="btn btn-outline">Export congés</a>
    </div>
    <div class="card">
        <h3>Absentéisme</h3>
        <p>Taux par département — <?= AttendanceModel::todayStats()['absent'] ?> absents aujourd'hui</p>
    </div>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
