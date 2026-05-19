<?php
// config/database.example.php
// Salin file ini menjadi config/database.php dan isi dengan kredensial database Anda

$host    = '127.0.0.1';
$db      = 'needle_db';
$user    = 'root';       // ganti dengan username MySQL Anda
$pass    = '';           // ganti dengan password MySQL Anda
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>
