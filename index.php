<?php
// index.php - Front Controller Router

// 1. Security Headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline' https://unpkg.com; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com; font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; img-src 'self' data: https://ui-avatars.com https://via.placeholder.com; media-src 'self'; connect-src 'self';");

// 2. Database Auto-Migration
require_once 'config/database.php';
require_once 'database/database_update.php';

// 3. CSRF & Session Setup
require_once 'includes/csrf.php';

// Whitelist of allowed pages
$allowed_pages = [
    'home' => 'controllers/home.php',
    'login' => 'controllers/login.php',
    'register' => 'controllers/register.php',
    'dashboard' => 'controllers/dashboard.php',
    'profile' => 'controllers/profile.php',
    'album_detail' => 'controllers/album_detail.php',
    'upload_track' => 'controllers/upload_track.php',
    'admin_reviews' => 'controllers/admin_reviews.php',
    'manage_users' => 'controllers/manage_users.php',
    'edit_album' => 'controllers/edit_album.php',
    'delete_album' => 'controllers/delete_album.php',
    'logout' => 'controllers/logout.php',
    'favorite_track' => 'controllers/favorite_track.php'
];

// Get the requested page, default to 'home'
$page = $_GET['page'] ?? 'home';

// Secure Routing: Check if the requested page exists in our whitelist
if (array_key_exists($page, $allowed_pages)) {
    // Include the corresponding controller
    require_once $allowed_pages[$page];
} else {
    // 404 Not Found Handling
    http_response_code(404);
    echo "<h1>404 Not Found</h1>";
    echo "<p>The page you are looking for does not exist.</p>";
    echo "<a href='index.php?page=home'>Go back to Home</a>";
    exit;
}
?>

