<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}
$role = $_SESSION['role'] ?? 'member';
$current_page = $_GET['page'] ?? 'home';
?>
<aside class="sidebar" id="appSidebar">
    <p class="sidebar-section-title">Menu</p>
    <ul class="sidebar-nav">
        <li>
            <a href="index.php?page=home" class="<?= $current_page == 'home' ? 'active' : '' ?>">
                <i class="fa-solid fa-compass"></i> Explore
            </a>
        </li>
        <li>
            <a href="index.php?page=dashboard" class="<?= $current_page == 'dashboard' ? 'active' : '' ?>">
                <i class="fa-solid fa-chart-line"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="index.php?page=profile" class="<?= $current_page == 'profile' ? 'active' : '' ?>">
                <i class="fa-solid fa-user-circle"></i> My Profile
            </a>
        </li>

        <?php if ($role === 'artist' || $role === 'admin'): ?>
        <p class="sidebar-section-title">Artist</p>
        <li>
            <a href="index.php?page=upload_track" class="<?= $current_page == 'upload_track' ? 'active' : '' ?>">
                <i class="fa-solid fa-cloud-arrow-up"></i> Upload Release
            </a>
        </li>
        <?php endif; ?>

        <?php if ($role === 'admin'): ?>
        <p class="sidebar-section-title">Admin</p>
        <li>
            <a href="index.php?page=admin_reviews" class="<?= $current_page == 'admin_reviews' ? 'active' : '' ?>">
                <i class="fa-solid fa-shield-halved"></i> Moderation
            </a>
        </li>
        <li>
            <a href="index.php?page=manage_users" class="<?= $current_page == 'manage_users' ? 'active' : '' ?>">
                <i class="fa-solid fa-users-gear"></i> Manage Users
            </a>
        </li>
        <?php endif; ?>
    </ul>

    <!-- Sidebar Footer -->
    <div style="margin-top: auto; padding: 1.25rem 1rem; border-top: 1px solid var(--glass-border); margin-top: 2rem;">
        <div style="display:flex; align-items:center; gap:0.75rem;">
            <img src="uploads/avatars/<?= htmlspecialchars($_SESSION['avatar'] ?? '../assets/img/default.png') ?>"
                 style="width:36px; height:36px; border-radius:50%; object-fit:cover; border:2px solid var(--primary);"
                 onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($_SESSION['username'] ?? 'U') ?>&background=7c3aed&color=fff&size=36'">
            <div style="overflow:hidden;">
                <div style="font-size:0.82rem; font-weight:600; color:var(--text-main); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                    <?= htmlspecialchars($_SESSION['username'] ?? '') ?>
                </div>
                <div style="font-size:0.72rem; color:var(--primary); text-transform:capitalize;">
                    <?= htmlspecialchars($role) ?>
                </div>
            </div>
        </div>
    </div>
</aside>
