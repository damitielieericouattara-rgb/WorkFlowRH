<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireAuth();
$pageTitle = 'Mes congés';
$types = LeaveModel::types();
$leaves = LeaveModel::list(['user_id' => user_id()]);
$user = Auth::user();
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="page-header">
    <div></div>
    <button class="btn btn-primary" onclick="document.getElementById('leaveModal').classList.remove('hidden')">Nouvelle demande</button>
</div>
<div class="card" style="margin-bottom:1.5rem">
    <p>Solde congés annuel : <strong><?= e((string)($user['annual_leave_balance'] ?? 0)) ?> jours</strong></p>
</div>
<div class="table-wrap"><table>
    <thead><tr><th>Type</th><th>Début</th><th>Fin</th><th>Jours</th><th>Statut</th><th>Date demande</th></tr></thead>
    <tbody>
    <?php foreach ($leaves as $l):
        $statusClass = match($l['status']) {
            'hr_approved' => 'badge-success', 'hr_rejected','manager_rejected' => 'badge-danger',
            'manager_approved' => 'badge-info', default => 'badge-warning'
        };
    ?>
    <tr>
        <td><span style="color:<?= e($l['color']) ?>">●</span> <?= e($l['leave_type_name']) ?></td>
        <td><?= format_date($l['start_date']) ?></td>
        <td><?= format_date($l['end_date']) ?></td>
        <td><?= e((string)$l['days_count']) ?></td>
        <td><span class="badge <?= $statusClass ?>"><?= e($l['status']) ?></span></td>
        <td><?= format_date($l['created_at']) ?></td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table></div>

<div id="leaveModal" class="modal-overlay hidden">
    <div class="modal">
        <div class="modal-header"><h3>Demande de congé</h3><button onclick="this.closest('.modal-overlay').classList.add('hidden')">✕</button></div>
        <form action="<?= base_url('controllers/actions.php') ?>" method="POST" enctype="multipart/form-data">
            <?= Security::csrfField() ?>
            <input type="hidden" name="action" value="leave_request">
            <div class="modal-body">
                <div class="form-group"><label>Type</label>
                    <select name="leave_type_id" required>
                        <?php foreach ($types as $t): ?><option value="<?= $t['id'] ?>"><?= e($t['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="grid grid-2">
                    <div class="form-group"><label>Début</label><input type="date" name="start_date" required></div>
                    <div class="form-group"><label>Fin</label><input type="date" name="end_date" required></div>
                </div>
                <div class="form-group"><label>Motif</label><textarea name="reason" rows="3"></textarea></div>
                <div class="form-group"><label>Justificatif (si requis)</label><input type="file" name="proof_file" accept=".pdf,.jpg,.png"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="document.getElementById('leaveModal').classList.add('hidden')">Annuler</button>
                <button type="submit" class="btn btn-primary">Soumettre</button>
            </div>
        </form>
    </div>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
