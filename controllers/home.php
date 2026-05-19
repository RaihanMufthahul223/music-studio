<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';

// Search & Filter
$search = trim($_GET['q'] ?? '');
$genre  = trim($_GET['genre'] ?? '');

$params = [];
$where  = [];

if ($search !== '') {
    $where[]  = "(a.title LIKE ? OR a.artist_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($genre !== '') {
    $where[]  = "a.genre = ?";
    $params[] = $genre;
}

$where_sql = count($where) ? 'WHERE ' . implode(' AND ', $where) : '';

$stmt = $pdo->prepare("
    SELECT a.*, 
           ROUND(AVG(r.rating), 1) as avg_rating,
           COUNT(DISTINCT r.id) as review_count
    FROM albums a
    LEFT JOIN reviews r ON a.id = r.album_id AND r.flagged = 0
    $where_sql
    GROUP BY a.id
    ORDER BY a.created_at DESC
    LIMIT 24
");
$stmt->execute($params);
$albums = $stmt->fetchAll();

// Fetch distinct genres for filter dropdown
$genres = $pdo->query("SELECT DISTINCT genre FROM albums WHERE genre IS NOT NULL AND genre != '' ORDER BY genre ASC")->fetchAll(PDO::FETCH_COLUMN);

include 'views/index_view.php';
?>
