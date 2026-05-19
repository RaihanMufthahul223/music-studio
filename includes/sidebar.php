<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}
$role = $_SESSION['role'] ?? 'member';
$current_page = $_GET['page'] ?? 'home';
?>
<aside class="sidebar">
    <div class="container">
        <ul class="sidebar-nav">
            <li>
                <a href="index.php?page=home" class="<?= $current_page == 'home' ? 'active' : '' ?>">
                    <i class="fa-solid fa-compass"></i> Explore
                </a>
            </li>
            <li>
                <a href="index.php?page=dashboard" class="<?= $current_page == 'dashboard' ? 'active' : '' ?>">
                    <i class="fa-solid fa-house"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="index.php?page=profile" class="<?= $current_page == 'profile' ? 'active' : '' ?>">
                    <i class="fa-solid fa-user"></i> My Profile
                </a>
            </li>
            
            <?php if ($role === 'artist' || $role === 'admin'): ?>
            <li>
                <a href="index.php?page=upload_track" class="<?= $current_page == 'upload_track' ? 'active' : '' ?>">
                    <i class="fa-solid fa-cloud-arrow-up"></i> Upload Track
                </a>
            </li>
            <?php endif; ?>

            <?php if ($role === 'admin'): ?>
            <li>
                <a href="index.php?page=admin_reviews" class="<?= $current_page == 'admin_reviews' ? 'active' : '' ?>">
                    <i class="fa-solid fa-flag"></i> Moderation
                </a>
            </li>
            <li>
                <a href="index.php?page=manage_users" class="<?= $current_page == 'manage_users' ? 'active' : '' ?>">
                    <i class="fa-solid fa-users"></i> Manage Users
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </div>
</aside>
