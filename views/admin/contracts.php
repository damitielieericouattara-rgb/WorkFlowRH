<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireRole(['admin_rh', 'super_admin']);
$pageTitle = 'Contrats';
$contracts = ContractModel::list(get('expiring') ? ['expiring' => true] : []);
$users = UserModel::all(['is_active' => 1]);
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="page-header">
    <a href="?expiring=1" class="btn btn-warning">Contrats expirant</a>
    <a href="?" class="btn btn-outline">Tous</a>
    <button class="btn btn-primary" onclick="document.getElementById('contractModal').classList.remove('hidden')">+ Contrat</button>
</div>
<div class="table-wrap"><table>
    <thead><tr><th>Employé</th><th>Type</th><th>Titre</th><th>Début</th><th>Fin</th><th>Salaire</th><th>Statut</th></tr></thead>
    <tbody><?php foreach ($contracts as $c): ?><tr>
        <td><?= e($c['first_name'].' '.$c['last_name']) ?></td>
        <td><?= e($c['contract_type']) ?></td>
        <td><?= e($c['title'] ?? '') ?></td>
        <td><?= format_date($c['start_date']) ?></td>
        <td><?= $c['end_date'] ? format_date($c['end_date']) : '—' ?></td>
        <td><?= format_money((float)($c['salary']??0)) ?></td>
        <td><span class="badge badge-<?= $c['status']==='active'?'success':'warning' ?>"><?= e($c['status']) ?></span></td>
    </tr><?php endforeach; ?></tbody>
</table></div>

<div id="contractModal" class="modal-overlay hidden">
    <div class="modal">
        <form action="<?= base_url('controllers/actions.php') ?>" method="POST" enctype="multipart/form-data">
            <?= Security::csrfField() ?><input type="hidden" name="action" value="contract_create">
            <div class="modal-header"><h3>Nouveau contrat</h3></div>
            <div class="modal-body">
                <div class="form-group"><label>Employé</label><select name="user_id" required><?php foreach ($users as $u): ?>
                <option value="<?= $u['id'] ?>"><?= e($u['first_name'].' '.$u['last_name']) ?></option><?php endforeach; ?></select></div>
                <div class="form-group"><label>Type</label><select name="contract_type"><option>CDI</option><option>CDD</option><option>Stage</option><option>Consultant</option></select></div>
                <div class="form-group"><label>Titre</label><input name="title"></div>
                <div class="grid grid-2">
                    <div class="form-group"><label>Début</label><input type="date" name="start_date" required></div>
                    <div class="form-group"><label>Fin (CDD)</label><input type="date" name="end_date"></div>
                </div>
                <div class="form-group"><label>Salaire</label><input type="number" name="salary"></div>
                <div class="form-group"><label>Fichier PDF</label><input type="file" name="contract_file" accept=".pdf"></div>
            </div>
            <div class="modal-footer"><button type="submit" class="btn btn-primary">Enregistrer</button></div>
        </form>
    </div>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
