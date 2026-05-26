<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireAuth();
$pageTitle = 'Pointage';
$uid = (int) user_id();
$today = Database::fetch('SELECT * FROM attendance_sessions WHERE user_id = ? AND work_date = CURDATE()', [$uid]);
$history = AttendanceModel::history($uid, date('Y-m-01'), date('Y-m-d'), 30);
$qr = AttendanceModel::generateQrToken($uid);
require dirname(__DIR__) . '/partials/layout_start.php';
$extraScripts = ['attendance.js'];
?>
<div class="grid grid-2">
    <div class="card clock-widget">
        <div class="clock-time" id="liveClock">--:--:--</div>
        <p id="geoStatus" class="auth-demo">Géolocalisation : en attente...</p>
        <div class="clock-actions">
            <?php if (!$today || !$today['check_in']): ?>
            <button class="btn btn-success" id="btnCheckIn" data-method="gps">Entrée GPS</button>
            <button class="btn btn-primary" id="btnCheckInManual" data-method="manual">Entrée manuelle</button>
            <?php elseif ($today['check_in'] && !$today['check_out']): ?>
            <button class="btn btn-danger" id="btnCheckOut" data-method="gps">Sortie GPS</button>
            <button class="btn btn-outline" id="btnCheckOutManual" data-method="manual">Sortie manuelle</button>
            <?php else: ?>
            <p class="alert alert-success">Journée terminée — <?= (int)($today['total_minutes']/60) ?>h <?= $today['total_minutes']%60 ?>min</p>
            <?php endif; ?>
        </div>
    </div>
    <div class="card">
        <h3>QR Code dynamique (60s)</h3>
        <div class="qr-display" id="qrToken"><?= e($qr['token']) ?></div>
        <p style="text-align:center;font-size:0.8rem;color:var(--text-muted)">Expire : <span id="qrExpires"><?= e($qr['expires_at']) ?></span></p>
        <div class="form-group" style="margin-top:1rem">
            <label>Scanner un QR (terminal)</label>
            <input type="text" id="scanQrInput" placeholder="Coller le token QR">
            <button class="btn btn-primary btn-block" id="btnScanQr" style="margin-top:0.5rem">Valider scan</button>
        </div>
    </div>
</div>
<div class="card" style="margin-top:1.5rem">
    <h3>Historique du mois</h3>
    <div class="table-wrap"><table>
        <thead><tr><th>Date</th><th>Entrée</th><th>Sortie</th><th>Durée</th><th>HS</th><th>Méthode</th></tr></thead>
        <tbody>
        <?php foreach ($history as $h): ?>
        <tr>
            <td><?= format_date($h['work_date']) ?></td>
            <td><?= $h['check_in'] ? date('H:i', strtotime($h['check_in'])) : '—' ?></td>
            <td><?= $h['check_out'] ? date('H:i', strtotime($h['check_out'])) : '—' ?></td>
            <td><?= $h['total_minutes'] ? floor($h['total_minutes']/60).'h'.($h['total_minutes']%60).'m' : '—' ?></td>
            <td><?= $h['overtime_minutes'] ? floor($h['overtime_minutes']/60).'h' : '—' ?></td>
            <td><?= e($h['check_in_method'] ?? '') ?></td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
