<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/admin_auth.php';
$settings = $pdo->query('SELECT * FROM settings LIMIT 1')->fetch();
$siteTheme = $settings['site_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - <?= e($settings['site_name']) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="theme-<?= e($siteTheme) ?>">
<div class="admin-shell">
    <aside class="admin-sidebar">
        <div class="admin-sidebar-brand"><?= e($settings['site_name']) ?></div>
        <nav class="admin-menu">
            <a href="<?= BASE_URL ?>/admin/dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
            <a href="<?= BASE_URL ?>/admin/venues.php"><i class="fas fa-map-marker-alt"></i> Salles</a>
            <a href="<?= BASE_URL ?>/admin/services.php"><i class="fas fa-concierge-bell"></i> Services</a>
            <a href="<?= BASE_URL ?>/admin/reservations.php"><i class="fas fa-file-invoice"></i> Réservations</a>
            <a href="<?= BASE_URL ?>/admin/testimonials.php"><i class="fas fa-comments"></i> Avis clients</a>
            <a href="<?= BASE_URL ?>/admin/report_reservations.php"><i class="fas fa-print"></i> Rapports</a>
            <a href="<?= BASE_URL ?>/admin/users.php"><i class="fas fa-users"></i> Utilisateurs</a>
            <a href="<?= BASE_URL ?>/admin/settings.php"><i class="fas fa-cogs"></i> Paramètres du système</a>
        </nav>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <div class="admin-title">Administration</div>
            <div class="admin-user-actions">
                <span>Bonjour, <?= e($_SESSION['admin_name']) ?></span>
                <a href="<?= BASE_URL ?>/logout.php" class="btn btn-sm btn-outline-light">Déconnexion</a>
            </div>
        </div>

        <div class="admin-content-wrap">