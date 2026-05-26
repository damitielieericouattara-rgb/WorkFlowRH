<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['super_admin', 'admin_rh']);
$type = $_GET['type'] ?? '';
if ($type === 'attendance') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=rapport-presence.csv');
    echo "Employe,Date,Entree,Sortie,Retard,Heures sup\n";
    foreach (AttendanceModel::today() as $r) {
        echo '"' . $r['first_name'].' '.$r['last_name'] . '",' . $r['work_date'] . ',' . $r['check_in'] . ',' . $r['check_out'] . ',' . $r['late_minutes'] . ',' . $r['overtime_minutes'] . "\n";
    }
    exit;
}
$pageTitle = 'Rapports & exports';
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<section class="grid grid-3"><article class="card"><h2>Présence</h2><p>Journalier, mensuel, retards, heures supplémentaires.</p><a class="btn btn-primary" href="?type=attendance">CSV/Excel</a></article><article class="card"><h2>Paie</h2><p>Masse salariale, brut, net, CNPS, impôts.</p><a class="btn btn-outline" href="<?= base_url('api/v1/payroll') ?>">JSON</a></article><article class="card"><h2>Audit RH</h2><p>Historique des actions administratives.</p><a class="btn btn-outline" href="<?= base_url('admin/logs.php') ?>">Consulter</a></article></section>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
