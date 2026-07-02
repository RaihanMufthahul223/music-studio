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
$success = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Invalid CSRF token.";
    } else {
        $action = $_POST['action'] ?? 'avatar';

        // --- Handle Avatar Upload ---
        if ($action === 'avatar' && isset($_FILES['avatar'])) {
            $file = $_FILES['avatar'];
            if ($file['error'] === UPLOAD_ERR_OK) {
                $ext   = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime  = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);

                if (in_array($ext, ['jpg', 'jpeg', 'png']) && in_array($mime, ['image/jpeg', 'image/png'])) {
                    if ($file['size'] <= 2 * 1024 * 1024) {
                        $filename = uniqid('avatar_') . '.' . $ext;
                        if (move_uploaded_file($file['tmp_name'], 'uploads/avatars/' . $filename)) {
                            $stmt = $pdo->prepare("UPDATE users SET avatar = ? WHERE id = ?");
                            $stmt->execute([$filename, $user_id]);
                            $_SESSION['avatar'] = $filename;
                            $success = "Avatar updated successfully.";
                        } else {
                            $error = "Failed to save file. Check directory permissions.";
                        }
                    } else {
                        $error = "File too large. Max 2MB.";
                    }
                } else {
                    $error = "Invalid file type. Only JPG and PNG are allowed.";
                }
            } else {
                $error = "No file uploaded or upload error occurred.";
            }
        }

        // --- Handle Change Password ---
        if ($action === 'password') {
            $current  = $_POST['current_password'] ?? '';
            $new_pass = $_POST['new_password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';

            $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $row = $stmt->fetch();

            if (!password_verify($current, $row['password_hash'])) {
                $error = "Current password is incorrect.";
            } elseif (strlen($new_pass) < 8 || !preg_match('/[A-Z]/', $new_pass) || !preg_match('/[a-z]/', $new_pass) || !preg_match('/[0-9]/', $new_pass) || !preg_match('/[^A-Za-z0-9]/', $new_pass)) {
                $error = "New password must be at least 8 characters and contain at least one uppercase letter, one lowercase letter, one number, and one special character.";
            } elseif ($new_pass !== $confirm) {
                $error = "New passwords do not match.";
            } else {
                $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
                $stmt   = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
                $stmt->execute([$hashed, $user_id]);
                session_regenerate_id(true);
                $success = "Password changed successfully.";
            }
        }

        // --- Handle Change Email ---
        if ($action === 'email') {
            $new_email = trim($_POST['new_email'] ?? '');
            if (!filter_var($new_email, FILTER_VALIDATE_EMAIL)) {
                $error = "Please enter a valid email address.";
            } else {
                $check = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                $check->execute([$new_email, $user_id]);
                if ($check->fetch()) {
                    $error = "That email is already in use.";
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET email = ? WHERE id = ?");
                    $stmt->execute([$new_email, $user_id]);
                    session_regenerate_id(true);
                    $success = "Email updated successfully.";
                }
            }
        }
    }
}

// Fetch fresh user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Fetch collections
$stmt = $pdo->prepare("
    SELECT c.*, a.title, a.artist_name, a.cover_image 
    FROM collections c 
    JOIN albums a ON c.album_id = a.id 
    WHERE c.user_id = ? 
    ORDER BY c.saved_at DESC
");
$stmt->execute([$user_id]);
$collections = $stmt->fetchAll();

// Fetch user's own reviews
$stmt = $pdo->prepare("
    SELECT r.*, a.title as album_title, a.id as album_id
    FROM reviews r
    JOIN albums a ON r.album_id = a.id
    WHERE r.user_id = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$user_id]);
$user_reviews = $stmt->fetchAll();

// Fetch user's favorite tracks
$stmt = $pdo->prepare("
    SELECT f.*, t.title as track_title, t.audio_file, a.id as album_id, a.title as album_title, a.artist_name, a.cover_image
    FROM track_favorites f
    JOIN tracks t ON f.track_id = t.id
    JOIN albums a ON t.album_id = a.id
    WHERE f.user_id = ?
    ORDER BY f.created_at DESC
");
$stmt->execute([$user_id]);
$favorite_tracks = $stmt->fetchAll();

include 'views/profile_view.php';
?>
