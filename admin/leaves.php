<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['super_admin', 'admin_rh']);
if (is_post()) {
    Middleware::validateCsrf();
    LeaveModel::approve((int)$_POST['leave_id'], 'hr', $_POST['action'] === 'approve', $_POST['comment'] ?? null);
    Session::flash('success', 'Décision RH enregistrée.');
    redirect(base_url('admin/leaves.php'));
}
$pageTitle = 'Congés';
$rows = LeaveModel::all();
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<h1>Validation RH des congés</h1>
<div class="table-wrap"><table><thead><tr><th>Employé</th><th>Type</th><th>Période</th><th>Jours</th><th>Statut</th><th>Action</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['first_name'].' '.$r['last_name']) ?></td><td><?= e($r['leave_type_name']) ?></td><td><?= format_date($r['start_date']) ?> - <?= format_date($r['end_date']) ?></td><td><?= e((string)$r['days_count']) ?></td><td><span class="badge badge-info"><?= e($r['status']) ?></span></td><td><form method="post" class="inline-form"><?= Security::csrfField() ?><input type="hidden" name="leave_id" value="<?= $r['id'] ?>"><input name="comment" placeholder="Commentaire"><button name="action" value="approve" class="btn btn-success btn-sm">Valider</button><button name="action" value="reject" class="btn btn-danger btn-sm">Refuser</button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
