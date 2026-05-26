<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
Middleware::requireAuth();
$pageTitle = 'Mon tableau de bord';
$user = Auth::user();
$today = Database::fetch('SELECT * FROM attendance_sessions WHERE user_id = ? AND work_date = CURDATE()', [user_id()]);
$recentAttendance = AttendanceModel::history((int) user_id(), null, null, 5);
$pendingLeaves = Database::fetch('SELECT COUNT(*) AS c FROM leave_requests WHERE user_id = ? AND status IN ("pending","manager_approved")', [user_id()]);
$lastPayroll = Database::fetch('SELECT * FROM payrolls WHERE user_id = ? ORDER BY period_year DESC, period_month DESC LIMIT 1', [user_id()]);
require dirname(__DIR__) . '/partials/layout_start.php';
?>
<div class="grid grid-4">
    <div class="card"><h3>Solde congés annuel</h3><div class="stat-value"><?= e((string)($user['annual_leave_balance'] ?? 0)) ?> j</div></div>
    <div class="card"><h3>Statut aujourd'hui</h3><div class="stat-value" style="font-size:1.25rem">
        <?php if ($today && $today['check_in'] && !$today['check_out']): ?>En service<?php elseif ($today && $today['check_out']): ?>Terminé<?php else: ?>Non pointé<?php endif; ?>
    </div></div>
    <div class="card"><h3>Demandes en cours</h3><div class="stat-value"><?= (int)($pendingLeaves['c'] ?? 0) ?></div></div>
    <div class="card"><h3>Dernière paie</h3><div class="stat-value" style="font-size:1rem">
        <?= $lastPayroll ? format_money((float)$lastPayroll['net_salary']) : '—' ?>
    </div></div>
</div>
<div class="grid grid-2" style="margin-top:1.5rem">
    <div class="card">
        <h3>Derniers pointages</h3>
        <div class="table-wrap"><table>
            <thead><tr><th>Date</th><th>Entrée</th><th>Sortie</th><th>Retard</th></tr></thead>
            <tbody>
            <?php foreach ($recentAttendance as $a): ?>
            <tr>
                <td><?= format_date($a['work_date']) ?></td>
                <td><?= $a['check_in'] ? date('H:i', strtotime($a['check_in'])) : '—' ?></td>
                <td><?= $a['check_out'] ? date('H:i', strtotime($a['check_out'])) : '—' ?></td>
                <td><?= $a['is_late'] ? '<span class="badge badge-warning">' . $a['late_minutes'] . ' min</span>' : '—' ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <a href="<?= base_url('views/employee/attendance.php') ?>" class="btn btn-outline" style="margin-top:1rem">Pointer maintenant</a>
    </div>
    <div class="card">
        <h3>Actions rapides</h3>
        <div style="display:flex;flex-direction:column;gap:0.75rem;margin-top:1rem">
            <a href="<?= base_url('views/employee/leaves.php') ?>" class="btn btn-primary">Demander un congé</a>
            <a href="<?= base_url('views/employee/payroll.php') ?>" class="btn btn-outline">Mes fiches de paie</a>
            <a href="<?= base_url('views/employee/profile.php') ?>" class="btn btn-outline">Modifier mon profil</a>
        </div>
    </div>
</div>
<?php require dirname(__DIR__) . '/partials/layout_end.php'; ?>
