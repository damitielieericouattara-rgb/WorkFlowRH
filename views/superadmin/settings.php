<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['super_admin']);
$pageTitle = 'Configuration système';
$settings = Database::fetchAll('SELECT * FROM system_settings ORDER BY setting_key');
if (is_post()) {
    Middleware::validateCsrf();
    foreach (post('settings', []) as $key => $value) {
        Database::query('UPDATE system_settings SET setting_value = ? WHERE setting_key = ?', [$value, $key]);
    }
    Session::flash('success', 'Configuration enregistrée.');
    redirect(base_url('views/superadmin/settings.php'));
}
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="card" style="max-width:700px">
    <form method="POST"><?= Security::csrfField() ?>
        <?php foreach ($settings as $s): ?>
        <div class="form-group">
            <label><?= e($s['description'] ?? $s['setting_key']) ?></label>
            <input name="settings[<?= e($s['setting_key']) ?>]" value="<?= e($s['setting_value']) ?>">
        </div>
        <?php endforeach; ?>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
<div class="card" style="margin-top:1.5rem">
    <h3>Zones géofencing</h3>
    <?php $zones = Database::fetchAll('SELECT * FROM geofence_zones'); ?>
    <table><thead><tr><th>Nom</th><th>Lat</th><th>Lng</th><th>Rayon (m)</th></tr></thead>
    <tbody><?php foreach ($zones as $z): ?><tr>
        <td><?= e($z['name']) ?></td><td><?= $z['latitude'] ?></td><td><?= $z['longitude'] ?></td><td><?= $z['radius_meters'] ?></td>
    </tr><?php endforeach; ?></tbody></table>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
