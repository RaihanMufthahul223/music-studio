<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config/database.php';

$album_id = (int)($_GET['id'] ?? 0);
if (!$album_id) {
    header("Location: index.php?page=home");
    exit;
}

// Fetch album details
$stmt = $pdo->prepare("SELECT * FROM albums WHERE id = ?");
$stmt->execute([$album_id]);
$album = $stmt->fetch();

if (!$album) {
    http_response_code(404);
    die("<h1>Album not found.</h1><a href='index.php?page=home'>Go back</a>");
}

// Fetch tracks
$stmt = $pdo->prepare("SELECT * FROM tracks WHERE album_id = ? ORDER BY track_number ASC");
$stmt->execute([$album_id]);
$tracks = $stmt->fetchAll();

// Fetch reviews (exclude flagged for non-admins)
$user_id  = $_SESSION['user_id'] ?? null;
$is_admin = ($_SESSION['role'] ?? '') === 'admin';

// Fetch user's track favorites for highlighting liked tracks
$user_favorites = [];
if ($user_id) {
    $stmt = $pdo->prepare("SELECT track_id FROM track_favorites WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user_favorites = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

$reviews_query = $is_admin
    ? "SELECT r.*, u.username, u.avatar FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.album_id = ? ORDER BY r.created_at DESC"
    : "SELECT r.*, u.username, u.avatar FROM reviews r JOIN users u ON r.user_id = u.id WHERE r.album_id = ? AND r.flagged = 0 ORDER BY r.created_at DESC";

$stmt = $pdo->prepare($reviews_query);
$stmt->execute([$album_id]);
$reviews = $stmt->fetchAll();

// Calculate average rating
$avg_rating = 0;
if (count($reviews) > 0) {
    $total = array_sum(array_column($reviews, 'rating'));
    $avg_rating = round($total / count($reviews), 1);
}

$in_collection = false;
$msg = '';

// Flash message from redirect
if (!empty($_SESSION['flash'])) {
    $msg = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

if ($user_id) {
    // Check if in collection
    $stmt = $pdo->prepare("SELECT * FROM collections WHERE user_id = ? AND album_id = ?");
    $stmt->execute([$user_id, $album_id]);
    $in_collection = (bool)$stmt->fetch();

    // Handle all POST requests
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = "Invalid CSRF token. Please refresh and try again.";
        } else {
            // Handle Review Submission
            if (isset($_POST['submit_review'])) {
                $rating  = (int)($_POST['rating'] ?? 0);
                $content = trim($_POST['content'] ?? '');

                // Prevent duplicate review
                $check = $pdo->prepare("SELECT id FROM reviews WHERE user_id = ? AND album_id = ?");
                $check->execute([$user_id, $album_id]);

                if ($check->fetch()) {
                    $_SESSION['flash'] = "You have already reviewed this album.";
                } elseif ($rating >= 1 && $rating <= 5 && !empty($content)) {
                    $stmt = $pdo->prepare("INSERT INTO reviews (user_id, album_id, rating, content) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$user_id, $album_id, $rating, $content]);
                    $_SESSION['flash'] = "Review submitted successfully!";
                } else {
                    $_SESSION['flash'] = "Please select a star rating and write your review.";
                }
                header("Location: index.php?page=album_detail&id=" . $album_id);
                exit;
            }

            // Handle Flag Review
            if (isset($_POST['flag_review'])) {
                $review_id = (int)$_POST['review_id'];
                $stmt = $pdo->prepare("UPDATE reviews SET flagged = 1 WHERE id = ? AND user_id != ?");
                $stmt->execute([$review_id, $user_id]);
                $_SESSION['flash'] = "Review has been reported.";
                header("Location: index.php?page=album_detail&id=" . $album_id);
                exit;
            }

            // Handle Delete Review
            if (isset($_POST['delete_review'])) {
                $review_id = (int)$_POST['review_id'];
                $stmt = $pdo->prepare("SELECT user_id FROM reviews WHERE id = ?");
                $stmt->execute([$review_id]);
                $rev = $stmt->fetch();
                if ($rev && ($rev['user_id'] == $user_id || $is_admin)) {
                    $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
                    $stmt->execute([$review_id]);
                    $_SESSION['flash'] = "Review deleted.";
                }
                header("Location: index.php?page=album_detail&id=" . $album_id);
                exit;
            }

            // Handle Collection Toggle
            if (isset($_POST['toggle_collection'])) {
                if ($in_collection) {
                    $stmt = $pdo->prepare("DELETE FROM collections WHERE user_id = ? AND album_id = ?");
                    $stmt->execute([$user_id, $album_id]);
                    $_SESSION['flash'] = "Removed from collection.";
                } else {
                    $stmt = $pdo->prepare("INSERT INTO collections (user_id, album_id) VALUES (?, ?)");
                    $stmt->execute([$user_id, $album_id]);
                    $_SESSION['flash'] = "Added to collection!";
                }
                header("Location: index.php?page=album_detail&id=" . $album_id);
                exit;
            }
        }
    }
}

include 'views/album_detail_view.php';
?>
