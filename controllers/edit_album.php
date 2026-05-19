<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}

require_once 'config/database.php';

$album_id = $_GET['id'] ?? null;
if (!$album_id) {
    header("Location: index.php?page=dashboard");
    exit;
}

// Fetch album details
$stmt = $pdo->prepare("SELECT * FROM albums WHERE id = ?");
$stmt->execute([$album_id]);
$album = $stmt->fetch();

if (!$album || ($album['created_by'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'admin')) {
    die("Unauthorized or album not found.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Invalid CSRF token.";
    } else {
        $title = trim($_POST['title'] ?? '');
        $artist_name = trim($_POST['artist_name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $genre = trim($_POST['genre'] ?? '');
        $release_year = (int)($_POST['release_year'] ?? date('Y'));

        if (empty($title) || empty($artist_name)) {
            $error = "Title and Artist Name are required.";
        } else {
            $stmt = $pdo->prepare("UPDATE albums SET title = ?, artist_name = ?, description = ?, genre = ?, release_year = ? WHERE id = ?");
            if ($stmt->execute([$title, $artist_name, $description, $genre, $release_year, $album_id])) {
                $success = "Album updated successfully.";
                // Refresh album details
                $album['title'] = $title;
                $album['artist_name'] = $artist_name;
                $album['description'] = $description;
                $album['genre'] = $genre;
                $album['release_year'] = $release_year;
            } else {
                $error = "Failed to update album.";
            }
        }
    }
}

include 'views/edit_album_view.php';
?>
