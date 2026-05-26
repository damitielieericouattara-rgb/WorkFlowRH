<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['employee']);
$pageTitle = 'Pointage';
$rows = AttendanceModel::history((int)user_id());
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<section class="card"><h1>Pointer ma présence</h1><div class="clock-widget"><div id="liveClock" class="clock-time">--:--:--</div><div class="clock-actions"><button class="btn btn-success" data-punch="check_in">Entrée</button><button class="btn btn-danger" data-punch="check_out">Sortie</button><button class="btn btn-outline" id="makeQr">Générer QR</button></div><div id="qrBox" class="qr-display hidden"></div></div></section>
<section class="mt"><h2>Historique</h2><div class="table-wrap"><table><thead><tr><th>Date</th><th>Entrée</th><th>Sortie</th><th>Temps</th><th>Retard</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= format_date($r['work_date']) ?></td><td><?= format_datetime($r['check_in']) ?></td><td><?= format_datetime($r['check_out']) ?></td><td><?= (int)$r['total_minutes'] ?> min</td><td><?= (int)$r['late_minutes'] ?> min</td></tr><?php endforeach; ?></tbody></table></div></section>
<?php $extraScripts = ['pointage.js']; require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
