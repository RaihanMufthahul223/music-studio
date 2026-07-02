<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/database.php';
require_once 'includes/csrf.php';

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header('HX-Trigger: {"showToast": "Please login to favorite tracks."}');
    echo '<i class="fa-regular fa-heart"></i>';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        header('HX-Trigger: {"showToast": "Invalid CSRF token. Please refresh."}');
        echo '<i class="fa-regular fa-heart"></i>';
        exit;
    }

    $track_id = (int)($_POST['track_id'] ?? 0);
    if ($track_id <= 0) {
        header('HX-Trigger: {"showToast": "Invalid Track ID."}');
        echo '<i class="fa-regular fa-heart"></i>';
        exit;
    }

    // Check if already favorited
    $stmt = $pdo->prepare("SELECT 1 FROM track_favorites WHERE user_id = ? AND track_id = ?");
    $stmt->execute([$user_id, $track_id]);
    $is_fav = (bool)$stmt->fetch();

    if ($is_fav) {
        // Unlike
        $stmt = $pdo->prepare("DELETE FROM track_favorites WHERE user_id = ? AND track_id = ?");
        $stmt->execute([$user_id, $track_id]);
        
        $trigger = json_encode([
            'showToast' => ['message' => 'Removed from favorites.', 'type' => 'info'],
            'favoriteToggled' => ['trackId' => $track_id, 'isFavorited' => false]
        ]);
        header("HX-Trigger: $trigger");
        echo '<i class="fa-regular fa-heart"></i>';
    } else {
        // Like
        $stmt = $pdo->prepare("INSERT INTO track_favorites (user_id, track_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $track_id]);
        
        $trigger = json_encode([
            'showToast' => ['message' => 'Added to favorites!', 'type' => 'success'],
            'favoriteToggled' => ['trackId' => $track_id, 'isFavorited' => true]
        ]);
        header("HX-Trigger: $trigger");
        echo '<i class="fa-solid fa-heart" style="color: var(--accent);"></i>';
    }
    exit;
} else {
    header("Location: index.php?page=home");
    exit;
}
?>
