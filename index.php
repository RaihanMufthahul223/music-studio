<?php
// index.php - Front Controller Router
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
    'logout' => 'controllers/logout.php'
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
