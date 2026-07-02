<?php
// database_update.php - Run database migration automatically
require_once __DIR__ . '/../config/database.php';

try {
    $sql = "CREATE TABLE IF NOT EXISTS track_favorites (
        user_id INT NOT NULL,
        track_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (user_id, track_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (track_id) REFERENCES tracks(id) ON DELETE CASCADE
    )";
    $pdo->exec($sql);

    // Check if 'lyrics' column exists in 'tracks' table, if not add it
    $check = $pdo->query("SHOW COLUMNS FROM tracks LIKE 'lyrics'")->fetch();
    if (!$check) {
        $pdo->exec("ALTER TABLE tracks ADD COLUMN lyrics TEXT DEFAULT NULL");
    }
} catch (PDOException $e) {
    error_log("Database update failed: " . $e->getMessage());
}
?>
