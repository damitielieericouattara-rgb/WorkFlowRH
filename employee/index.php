<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['employee']);
$pageTitle = 'Espace employé';
$user = Auth::user();
$attendance = AttendanceModel::history((int)user_id(), 5);
$leaves = LeaveModel::all(null, (int)user_id());
$payroll = PayrollModel::all((int)user_id());
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<section class="grid grid-4">
  <article class="card"><h3>Solde congés</h3><div class="stat-value"><?= e((string)($user['annual_leave_balance'] ?? 0)) ?></div><p class="stat-change">jours disponibles</p></article>
  <article class="card"><h3>Derniers pointages</h3><div class="stat-value"><?= count($attendance) ?></div><p class="stat-change">historique récent</p></article>
  <article class="card"><h3>Demandes</h3><div class="stat-value"><?= count($leaves) ?></div><p class="stat-change">congés et absences</p></article>
  <article class="card"><h3>Fiches paie</h3><div class="stat-value"><?= count($payroll) ?></div><p class="stat-change">archives</p></article>
</section>
<section class="card mt"><h2>Pointage rapide</h2><div class="clock-widget"><div id="liveClock" class="clock-time">--:--:--</div><div class="clock-actions"><button class="btn btn-success" data-punch="check_in">Entrée GPS</button><button class="btn btn-danger" data-punch="check_out">Sortie GPS</button><button class="btn btn-outline" id="makeQr">QR dynamique</button></div><div id="qrBox" class="qr-display hidden"></div></div></section>
<?php $extraScripts = ['pointage.js']; require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
