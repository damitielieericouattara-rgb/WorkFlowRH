<?php
$user = Auth::user();
$unreadNotifs = NotificationModel::countUnread((int) user_id());
$roleSlug = role_slug();
$menu = match ($roleSlug) {
    'super_admin' => [
        ['url' => 'admin/index.php', 'icon' => '▣', 'label' => 'Tableau de bord'],
        ['url' => 'admin/users.php', 'icon' => '◎', 'label' => 'Utilisateurs'],
        ['url' => 'admin/roles.php', 'icon' => '◇', 'label' => 'Rôles'],
        ['url' => 'admin/logs.php', 'icon' => '≡', 'label' => 'Logs sécurité'],
        ['url' => 'admin/settings.php', 'icon' => '⚙', 'label' => 'Configuration'],
    ],
    'admin_rh' => [
        ['url' => 'admin/index.php', 'icon' => '▣', 'label' => 'Tableau de bord'],
        ['url' => 'admin/employees.php', 'icon' => '◎', 'label' => 'Employés'],
        ['url' => 'admin/attendance.php', 'icon' => '◷', 'label' => 'Présences'],
        ['url' => 'admin/leaves.php', 'icon' => '◌', 'label' => 'Congés'],
        ['url' => 'admin/payroll.php', 'icon' => '$', 'label' => 'Salaires'],
        ['url' => 'admin/contracts.php', 'icon' => '□', 'label' => 'Contrats'],
        ['url' => 'admin/reports.php', 'icon' => '↧', 'label' => 'Rapports'],
    ],
    'manager' => [
        ['url' => 'manager/index.php', 'icon' => '▣', 'label' => 'Tableau de bord'],
        ['url' => 'manager/team.php', 'icon' => '◎', 'label' => 'Mon équipe'],
        ['url' => 'manager/attendance.php', 'icon' => '◷', 'label' => 'Présences'],
        ['url' => 'manager/leaves.php', 'icon' => '◌', 'label' => 'Congés'],
        ['url' => 'manager/calendar.php', 'icon' => '□', 'label' => 'Calendrier'],
    ],
    default => [
        ['url' => 'employee/index.php', 'icon' => '▣', 'label' => 'Tableau de bord'],
        ['url' => 'employee/attendance.php', 'icon' => '◷', 'label' => 'Pointage'],
        ['url' => 'employee/leaves.php', 'icon' => '◌', 'label' => 'Mes congés'],
        ['url' => 'employee/payroll.php', 'icon' => '$', 'label' => 'Fiches de paie'],
        ['url' => 'employee/profile.php', 'icon' => '◎', 'label' => 'Mon profil'],
    ],
};
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="fr" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'WorkFlowRH') ?></title>
    <link rel="stylesheet" href="<?= asset_url('css/main.css') ?>">
    <link rel="stylesheet" href="<?= asset_url('css/dashboard.css') ?>">
</head>
<body class="app-layout">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <span class="brand-icon">WF</span>
            <span class="brand-text">WorkFlowRH</span>
        </div>
        <nav class="sidebar-nav">
            <?php foreach ($menu as $item): ?>
            <a href="<?= base_url($item['url']) ?>" class="nav-item <?= $currentPage === basename($item['url']) ? 'active' : '' ?>">
                <span class="nav-icon"><?= $item['icon'] ?></span>
                <span><?= e($item['label']) ?></span>
            </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer">
            <button type="button" class="theme-toggle" id="themeToggle" title="Mode sombre">◐</button>
        </div>
    </aside>
    <div class="main-wrapper">
        <header class="topbar">
            <button class="sidebar-toggle" id="sidebarToggle">☰</button>
            <h2 class="page-heading"><?= e($pageTitle ?? '') ?></h2>
            <div class="topbar-actions">
                <div class="notif-bell" id="notifBell">
                    ●
                    <?php if ($unreadNotifs > 0): ?><span class="badge"><?= $unreadNotifs ?></span><?php endif; ?>
                </div>
                <div class="user-menu">
                    <span><?= e($user['first_name'] ?? '') ?></span>
                    <small><?= e($user['role_name'] ?? '') ?></small>
                    <a href="<?= base_url('logout.php') ?>" class="btn btn-sm btn-outline">Déconnexion</a>
                </div>
            </div>
        </header>
        <main class="content">
            <?php if ($msg = Session::flash('success')): ?><div class="alert alert-success toast-show"><?= e($msg) ?></div><?php endif; ?>
            <?php if ($msg = Session::flash('error')): ?><div class="alert alert-error toast-show"><?= e($msg) ?></div><?php endif; ?>
