<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Studio - Music Review & Community</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <div class="container flex justify-between items-center">
        <a href="index.php?page=home" class="navbar-brand">
            <i class="fa-solid fa-compact-disc"></i> Music Studio
        </a>
        <ul class="nav-links flex items-center">
            <li><a href="index.php?page=home">Home</a></li>
            <?php if (isset($_SESSION['user_id'])): ?>
                <li><a href="index.php?page=dashboard">Dashboard</a></li>
                <li><a href="index.php?page=profile">Profile</a></li>
                <li><a href="index.php?page=logout" class="btn btn-outline" style="padding: 0.4rem 0.8rem;">Logout</a></li>
            <?php else: ?>
                <li><a href="index.php?page=login">Login</a></li>
                <li><a href="index.php?page=register" class="btn btn-primary" style="color: white;">Sign Up</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
