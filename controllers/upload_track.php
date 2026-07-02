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
        
        // Ambil input array
        $track_titles = $_POST['track_title'] ?? [];
        $track_lyrics = $_POST['track_lyrics'] ?? [];
        $audios = $_FILES['audio'] ?? null;
        $cover = $_FILES['cover'] ?? null;

        if (empty($title) || empty($artist_name) || empty($track_titles) || !$cover || !$audios) {
            $error = "All fields and files are required.";
        } elseif ($cover['error'] !== UPLOAD_ERR_OK) {
            if ($cover['error'] === UPLOAD_ERR_INI_SIZE || $cover['error'] === UPLOAD_ERR_FORM_SIZE) {
                $error = "Cover image exceeds the server's upload size limit (Max 2MB).";
            } else {
                $error = "Failed to upload cover image. Please check the file and try again.";
            }
        } else {
            // Validasi Cover Image
            $cover_ext = strtolower(pathinfo($cover['name'], PATHINFO_EXTENSION));
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $cover_mime = finfo_file($finfo, $cover['tmp_name']);
            
            if (!in_array($cover_ext, ['jpg', 'jpeg', 'png']) || !in_array($cover_mime, ['image/jpeg', 'image/png'])) {
                $error = "Cover image must be a valid JPG or PNG.";
            } elseif ($cover['size'] > 2 * 1024 * 1024) {
                $error = "Cover image exceeds 2MB limit.";
            } else {
                
                // 1. Lakukan LOOPING untuk validasi SELURUH track yang diunggah
                $valid_tracks = [];
                $has_upload_error = false;

                for ($i = 0; $i < count($track_titles); $i++) {
                    $t_title = trim($track_titles[$i]);
                    $a_name  = $audios['name'][$i];
                    $a_tmp   = $audios['tmp_name'][$i];
                    $a_size  = $audios['size'][$i];
                    $a_error = $audios['error'][$i];

                    // Cek jika field kosong atau ada error file
                    if (empty($t_title) || $a_error !== UPLOAD_ERR_OK) {
                        $error = "Track title and valid audio file are required for all tracks.";
                        $has_upload_error = true;
                        break;
                    }

                    $audio_ext = strtolower(pathinfo($a_name, PATHINFO_EXTENSION));
                    $audio_mime = finfo_file($finfo, $a_tmp);

                    if (!in_array($audio_ext, ['mp3', 'wav']) || !in_array($audio_mime, ['audio/mpeg', 'audio/wav', 'audio/x-wav'])) {
                        $error = "Track '" . htmlspecialchars($t_title) . "' must be a valid MP3 or WAV.";
                        $has_upload_error = true;
                        break;
                    } elseif ($a_size > 10 * 1024 * 1024) {
                        $error = "Track '" . htmlspecialchars($t_title) . "' exceeds 10MB limit.";
                        $has_upload_error = true;
                        break;
                    }

                    // Simpan data track valid ke array sementara
                    $valid_tracks[] = [
                        'title'  => $t_title,
                        'lyrics' => trim($track_lyrics[$i] ?? ''),
                        'tmp'    => $a_tmp,
                        'ext'    => $audio_ext
                    ];
                }
                finfo_close($finfo);

                // 2. Jika lolos SEMUA validasi, jalankan proses Database & Upload
                if (!$has_upload_error) {
                    $cover_name = uniqid('cover_') . '.' . $cover_ext;
                    $cover_path = 'uploads/covers/' . $cover_name;

                    if (move_uploaded_file($cover['tmp_name'], $cover_path)) {
                        try {
                            $pdo->beginTransaction();
                            
                            // Insert 1 Album Data
                            $stmt = $pdo->prepare("INSERT INTO albums (title, artist_name, description, cover_image, genre, release_year, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)");
                            $stmt->execute([$title, $artist_name, $description, $cover_name, $genre, $release_year, $_SESSION['user_id']]);
                            $album_id = $pdo->lastInsertId();

                            // Insert Lagu (Tracks) sebanyak yang diunggah
                            $track_number = 1;
                            foreach ($valid_tracks as $track) {
                                // Buat nama file audio unik dengan imbuhan nomor urut track
                                $audio_name = uniqid('audio_') . '_t' . $track_number . '.' . $track['ext'];
                                $audio_path = 'uploads/music/' . $audio_name;

                                if (move_uploaded_file($track['tmp'], $audio_path)) {
                                    $stmt = $pdo->prepare("INSERT INTO tracks (album_id, title, audio_file, track_number, lyrics) VALUES (?, ?, ?, ?, ?)");
                                    $stmt->execute([$album_id, $track['title'], $audio_name, $track_number, $track['lyrics']]);
                                    $track_number++;
                                } else {
                                    throw new Exception("Failed to upload audio file for track: " . $track['title']);
                                }
                            }

                            $pdo->commit();
                            $success = "Release uploaded successfully! <a href='index.php?page=album_detail&id=$album_id'>View Release</a>";
                        } catch (Exception $e) {
                            $pdo->rollBack();
                            $error = "Database error: " . $e->getMessage();
                        }
                    } else {
                        $error = "Failed to upload cover image. Check directory permissions.";
                    }
                }
            }
        }
    }
}

include 'views/upload_track_view.php';
?>