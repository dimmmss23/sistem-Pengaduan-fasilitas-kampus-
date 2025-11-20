<?php
/**
 * Koneksi Database menggunakan PDO
 * Sistem Pengaduan Fasilitas Kampus
 */

$host = 'localhost';
$dbname = 'db_pengaduan_kampus';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Set mode error menjadi exception untuk penanganan error yang lebih baik
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Set mode fetch default menjadi array asosiatif
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}
?>
