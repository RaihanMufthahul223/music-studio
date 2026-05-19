<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php?page=home");
    exit;
}

require_once 'config/database.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $error = "Invalid CSRF token.";
    } else {
        if (isset($_POST['action']) && isset($_POST['review_id'])) {
            $review_id = (int)$_POST['review_id'];
            $action = $_POST['action'];

            if ($action === 'delete') {
                $stmt = $pdo->prepare("DELETE FROM reviews WHERE id = ?");
                if ($stmt->execute([$review_id])) {
                    $success = "Review deleted successfully.";
                }
            } elseif ($action === 'unflag') {
                $stmt = $pdo->prepare("UPDATE reviews SET flagged = 0 WHERE id = ?");
                if ($stmt->execute([$review_id])) {
                    $success = "Review flag cleared.";
                }
            }
        }
    }
}

// Fetch flagged reviews or all reviews
$filter = $_GET['filter'] ?? 'flagged';

if ($filter === 'all') {
    $stmt = $pdo->query("
        SELECT r.*, u.username, a.title as album_title 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        JOIN albums a ON r.album_id = a.id 
        ORDER BY r.created_at DESC
    ");
} else {
    $stmt = $pdo->query("
        SELECT r.*, u.username, a.title as album_title 
        FROM reviews r 
        JOIN users u ON r.user_id = u.id 
        JOIN albums a ON r.album_id = a.id 
        WHERE r.flagged = 1
        ORDER BY r.created_at DESC
    ");
}
$reviews = $stmt->fetchAll();

include 'views/admin_reviews_view.php';
?>
