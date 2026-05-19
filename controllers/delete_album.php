<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}

require_once 'config/database.php';
require_once 'includes/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['album_id'])) {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die("Invalid CSRF token.");
    }

    $album_id = (int)$_POST['album_id'];
    
    // Verify ownership or admin
    $stmt = $pdo->prepare("SELECT created_by, cover_image FROM albums WHERE id = ?");
    $stmt->execute([$album_id]);
    $album = $stmt->fetch();

    if ($album && ($album['created_by'] == $_SESSION['user_id'] || $_SESSION['role'] === 'admin')) {
        // Get tracks to delete files
        $stmt = $pdo->prepare("SELECT audio_file FROM tracks WHERE album_id = ?");
        $stmt->execute([$album_id]);
        $tracks = $stmt->fetchAll();

        foreach ($tracks as $track) {
            $audio_path = 'uploads/music/' . $track['audio_file'];
            if (file_exists($audio_path)) {
                unlink($audio_path);
            }
        }

        // Delete cover
        if ($album['cover_image'] && $album['cover_image'] !== 'default_cover.png') {
            $cover_path = 'uploads/covers/' . $album['cover_image'];
            if (file_exists($cover_path)) {
                unlink($cover_path);
            }
        }

        // Delete from DB (Cascade will delete tracks, reviews, collections)
        $stmt = $pdo->prepare("DELETE FROM albums WHERE id = ?");
        $stmt->execute([$album_id]);
        
        $_SESSION['flash'] = "Album deleted successfully.";
        header("Location: index.php?page=dashboard");
        exit;
    } else {
        die("Unauthorized.");
    }
} else {
    header("Location: index.php?page=home");
    exit;
}
?>
