<?php
require_once __DIR__ . '/../includes/bootstrap.php';
Middleware::requireRole(['super_admin', 'admin_rh']);
if (is_post()) {
    Middleware::validateCsrf();
    ContractModel::create($_POST, $_FILES['contract_file'] ?? null);
    Session::flash('success', 'Contrat enregistré.');
    redirect(base_url('admin/contracts.php'));
}
$pageTitle = 'Contrats';
$rows = ContractModel::all();
$employees = Employee::all();
require WFRH_ROOT . '/views/partials/layout_start.php';
?>
<div class="page-header"><h1>Contrats</h1><button class="btn btn-primary" data-modal="contractModal">Nouveau contrat</button></div>
<div class="table-wrap"><table><thead><tr><th>Employé</th><th>Type</th><th>Titre</th><th>Début</th><th>Fin</th><th>Salaire</th><th>Statut</th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['first_name'].' '.$r['last_name']) ?></td><td><?= e($r['contract_type']) ?></td><td><?= e($r['title']) ?></td><td><?= format_date($r['start_date']) ?></td><td><?= format_date($r['end_date']) ?></td><td><?= format_money((float)$r['salary']) ?></td><td><span class="badge badge-success"><?= e($r['status']) ?></span></td></tr><?php endforeach; ?>
</tbody></table></div>
<div class="modal-overlay hidden" id="contractModal"><form method="post" enctype="multipart/form-data" class="modal"><?= Security::csrfField() ?><div class="modal-header"><h2>Contrat</h2><button type="button" data-close>&times;</button></div><div class="modal-body grid grid-2"><div><label>Employé</label><select name="user_id"><?php foreach ($employees as $e): ?><option value="<?= $e['id'] ?>"><?= e($e['first_name'].' '.$e['last_name']) ?></option><?php endforeach; ?></select></div><div><label>Type</label><select name="contract_type"><option>CDI</option><option>CDD</option><option>Stage</option><option>Consultant</option></select></div><div><label>Titre</label><input name="title" required></div><div><label>Salaire</label><input type="number" name="salary" required></div><div><label>Début</label><input type="date" name="start_date" required></div><div><label>Fin</label><input type="date" name="end_date"></div><div><label>Fichier</label><input type="file" name="contract_file" accept=".pdf,.doc,.docx"></div></div><div class="modal-footer"><button class="btn btn-primary">Enregistrer</button></div></form></div>
<?php require WFRH_ROOT . '/views/partials/layout_end.php'; ?>
