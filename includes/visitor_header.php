<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';
$settings = $pdo->query('SELECT * FROM settings LIMIT 1')->fetch();
$siteTheme = $settings['site_theme'] ?? 'light';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($settings['site_name'] ?? 'Event Reservation System') ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body class="theme-<?= e($siteTheme) ?>">
<div class="site-shell">
    <header class="site-topbar">
        <div class="brand-area">
            <a href="<?= BASE_URL ?>/index.php" class="brand-link">
                <i class="far fa-calendar-alt"></i>
                <span><?= e($settings['site_name'] ?? 'E-R-S') ?></span>
            </a>
        </div>
        <nav class="main-nav">
            <a href="<?= BASE_URL ?>/index.php">Accueil</a>
            <a href="<?= BASE_URL ?>/venues.php">Salles</a>
            <a href="<?= BASE_URL ?>/reservation.php">Réserver</a>
            <a href="<?= BASE_URL ?>/about.php">À propos</a>
            <a href="<?= BASE_URL ?>/login.php"><i class="fas fa-briefcase mr-1"></i>Admin</a>
        </nav>
    </header>