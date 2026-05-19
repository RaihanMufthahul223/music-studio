<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}

if ($_SESSION['role'] !== 'artist' && $_SESSION['role'] !== 'admin') {
    die("Access denied. Only artists can upload tracks.");
}

require_once 'config/database.php';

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
        $track_title = trim($_POST['track_title'] ?? '');

    $cover = $_FILES['cover'] ?? null;
    $audio = $_FILES['audio'] ?? null;

    if (empty($title) || empty($artist_name) || empty($track_title) || !$cover || !$audio) {
        $error = "All fields and files are required.";
    } else {
        // Validate Cover (JPG/PNG, Max 2MB)
        $cover_ext = strtolower(pathinfo($cover['name'], PATHINFO_EXTENSION));
        $audio_ext = strtolower(pathinfo($audio['name'], PATHINFO_EXTENSION));

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $cover_mime = finfo_file($finfo, $cover['tmp_name']);
        $audio_mime = finfo_file($finfo, $audio['tmp_name']);
        finfo_close($finfo);

        if (!in_array($cover_ext, ['jpg', 'jpeg', 'png']) || !in_array($cover_mime, ['image/jpeg', 'image/png'])) {
            $error = "Cover image must be a valid JPG or PNG.";
        } elseif ($cover['size'] > 2 * 1024 * 1024) {
            $error = "Cover image exceeds 2MB limit.";
        } elseif (!in_array($audio_ext, ['mp3', 'wav']) || !in_array($audio_mime, ['audio/mpeg', 'audio/wav', 'audio/x-wav'])) {
            $error = "Audio file must be a valid MP3 or WAV.";
        } elseif ($audio['size'] > 10 * 1024 * 1024) {
            $error = "Audio file exceeds 10MB limit.";
        } else {
            // Processing Uploads
            $cover_name = uniqid('cover_') . '.' . $cover_ext;
            $audio_name = uniqid('audio_') . '.' . $audio_ext;

            $cover_path = 'uploads/covers/' . $cover_name;
            $audio_path = 'uploads/music/' . $audio_name;

            if (move_uploaded_file($cover['tmp_name'], $cover_path) && move_uploaded_file($audio['tmp_name'], $audio_path)) {
                
                try {
                    $pdo->beginTransaction();
                    
                    // Insert Album
                    $stmt = $pdo->prepare("INSERT INTO albums (title, artist_name, description, cover_image, genre, release_year, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$title, $artist_name, $description, $cover_name, $genre, $release_year, $_SESSION['user_id']]);
                    $album_id = $pdo->lastInsertId();

                    // Insert Track
                    $stmt = $pdo->prepare("INSERT INTO tracks (album_id, title, audio_file, track_number) VALUES (?, ?, ?, 1)");
                    $stmt->execute([$album_id, $track_title, $audio_name]);

                    $pdo->commit();
                    $success = "Release uploaded successfully! <a href='index.php?page=album_detail&id=$album_id'>View Release</a>";
                } catch (Exception $e) {
                    $pdo->rollBack();
                    $error = "Database error: " . $e->getMessage();
                }

            } else {
                $error = "Failed to upload files. Check directory permissions.";
            }
        }
        }
    }
}

include 'views/upload_track_view.php';
?>
