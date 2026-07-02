<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_page_header = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Music Studio — Temukan, dengarkan, dan review musik indie & independen favorit kamu. Bergabung dengan komunitas musik terbaik.">
    <title>Music Studio — Music Review & Community</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime('assets/css/style.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://unpkg.com/htmx.org@1.9.12"></script>
    <script src="assets/js/main.js?v=<?= filemtime('assets/js/main.js') ?>" defer></script>
    <script src="assets/js/player.js?v=<?= filemtime('assets/js/player.js') ?>" defer></script>
</head>
<body hx-boost="true" hx-target="#main-container" hx-select="#main-container">

<!-- Toast Container -->
<div id="toast-container"></div>

<nav class="navbar">
    <div class="container">
        <a href="index.php?page=home" class="navbar-brand">
            <i class="fa-solid fa-compact-disc"></i>
            Music Studio
        </a>

        <!-- Desktop Nav -->
        <ul class="nav-links">
            <li><a href="index.php?page=home" class="<?= $current_page_header == 'home' ? 'active' : '' ?>">
                <i class="fa-solid fa-compass fa-fw" style="margin-right:0.2rem; font-size:0.8rem;"></i> Explore
            </a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="index.php?page=dashboard" class="<?= $current_page_header == 'dashboard' ? 'active' : '' ?>">Dashboard</a></li>
                <li><a href="index.php?page=profile" class="<?= $current_page_header == 'profile' ? 'active' : '' ?>">Profile</a></li>
                <li>
                    <a href="index.php?page=logout" class="btn btn-outline" style="padding:0.4rem 1rem; font-size:0.85rem;" hx-boost="false">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </li>
            <?php else: ?>
                <li><a href="index.php?page=login" class="<?= $current_page_header == 'login' ? 'active' : '' ?>">Login</a></li>
                <li>
                    <a href="index.php?page=register" class="btn btn-primary" style="color:white; font-size:0.85rem; padding:0.45rem 1.1rem;">
                        <i class="fa-solid fa-user-plus"></i> Sign Up
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <!-- Hamburger (Mobile) -->
        <button class="hamburger" id="hamburgerBtn" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>
</nav>

<!-- Mobile Nav Overlay -->
<div class="mobile-nav-overlay" id="mobileNav">
    <a href="index.php?page=home"><i class="fa-solid fa-compass fa-fw"></i> Explore</a>
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="index.php?page=dashboard"><i class="fa-solid fa-house fa-fw"></i> Dashboard</a>
        <a href="index.php?page=profile"><i class="fa-solid fa-user fa-fw"></i> Profile</a>
        <?php $role_header = $_SESSION['role'] ?? 'member'; ?>
        <?php if ($role_header === 'artist' || $role_header === 'admin'): ?>
            <a href="index.php?page=upload_track"><i class="fa-solid fa-cloud-arrow-up fa-fw"></i> Upload Track</a>
        <?php endif; ?>
        <a href="index.php?page=logout" hx-boost="false" style="color: #f43f5e;"><i class="fa-solid fa-right-from-bracket fa-fw"></i> Logout</a>
    <?php else: ?>
        <a href="index.php?page=login"><i class="fa-solid fa-right-to-bracket fa-fw"></i> Login</a>
        <a href="index.php?page=register" style="color: #a855f7; font-weight:700;"><i class="fa-solid fa-user-plus fa-fw"></i> Sign Up Free</a>
    <?php endif; ?>
</div>

<div id="main-container">