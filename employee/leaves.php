<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['employee']);
if (is_post()) {
    Middleware::validateCsrf();
    LeaveModel::request((int)user_id(), $_POST);
    Session::flash('success', 'Demande envoyée.');
    redirect(base_url('employee/leaves.php'));
}
$pageTitle = 'Mes congés';
$types = LeaveModel::types();
$rows = LeaveModel::all(null, (int)user_id());
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<div class="page-header"><h1>Mes congés</h1><button class="btn btn-primary" data-modal="leaveModal">Nouvelle demande</button></div>
<div class="table-wrap"><table><thead><tr><th>Type</th><th>Période</th><th>Jours</th><th>Statut</th><th>Motif</th></tr></thead><tbody><?php foreach ($rows as $r): ?><tr><td><?= e($r['leave_type_name']) ?></td><td><?= format_date($r['start_date']) ?> - <?= format_date($r['end_date']) ?></td><td><?= e((string)$r['days_count']) ?></td><td><span class="badge badge-info"><?= e($r['status']) ?></span></td><td><?= e($r['reason']) ?></td></tr><?php endforeach; ?></tbody></table></div>
<div class="modal-overlay hidden" id="leaveModal"><form method="post" class="modal"><?= Security::csrfField() ?><div class="modal-header"><h2>Demande congé</h2><button type="button" data-close>&times;</button></div><div class="modal-body grid grid-2"><div><label>Type</label><select name="leave_type_id"><?php foreach ($types as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?></select></div><div><label>Début</label><input type="date" name="start_date" required></div><div><label>Fin</label><input type="date" name="end_date" required></div><div><label>Motif</label><textarea name="reason"></textarea></div></div><div class="modal-footer"><button class="btn btn-primary">Envoyer</button></div></form></div>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
