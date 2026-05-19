<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}

require_once 'config/database.php';

$user_id = $_SESSION['user_id'];
$role    = $_SESSION['role'];

// Flash message
$flash = '';
if (!empty($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// Fetch Stats for Admin
$stats = null;
if ($role === 'admin') {
    $stats = [
        'users'   => $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
        'albums'  => $pdo->query("SELECT COUNT(*) FROM albums")->fetchColumn(),
        'reviews' => $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn(),
        'flagged' => $pdo->query("SELECT COUNT(*) FROM reviews WHERE flagged = 1")->fetchColumn(),
    ];
}

// Fetch Artist/Admin releases with details
$my_albums = [];
if ($role === 'artist' || $role === 'admin') {
    $stmt = $pdo->prepare("
        SELECT a.*, 
               COUNT(DISTINCT r.id) as review_count,
               ROUND(AVG(r.rating), 1) as avg_rating
        FROM albums a
        LEFT JOIN reviews r ON a.id = r.album_id
        WHERE a.created_by = ?
        GROUP BY a.id
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $my_albums = $stmt->fetchAll();
}

// Fetch Recent Reviews by this user
$stmt = $pdo->prepare("
    SELECT r.*, a.title, a.id as album_id
    FROM reviews r
    JOIN albums a ON r.album_id = a.id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC 
    LIMIT 5
");
$stmt->execute([$user_id]);
$reviews = $stmt->fetchAll();

include 'views/dashboard_view.php';
?>
