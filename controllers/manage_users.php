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
        if (isset($_POST['action']) && isset($_POST['target_user_id'])) {
            $target_id = (int)$_POST['target_user_id'];
            $action = $_POST['action'];

            // Prevent self-deletion
            if ($target_id === $_SESSION['user_id']) {
                $error = "You cannot modify your own account from here.";
            } else {
                if ($action === 'delete') {
                    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
                    if ($stmt->execute([$target_id])) {
                        $success = "User deleted successfully.";
                    }
                } elseif ($action === 'change_role') {
                    $new_role = $_POST['new_role'] ?? 'member';
                    if (in_array($new_role, ['member', 'artist', 'admin'])) {
                        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
                        if ($stmt->execute([$new_role, $target_id])) {
                            $success = "User role updated successfully.";
                        }
                    }
                }
            }
        }
    }
}

$stmt = $pdo->query("SELECT id, username, email, role, avatar, created_at FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

include 'views/manage_users_view.php';
?>
