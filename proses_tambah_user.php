<?php
session_start();
require_once 'koneksi.php';

// KEAMANAN: Hanya admin yang boleh menambah user
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak: Hanya admin yang dapat menambah user.");
}

// Cek apakah form disubmit via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Ambil data dari form
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        $nama_lengkap = trim($_POST['nama_lengkap']);
        $role = trim($_POST['role']);
        $no_hp = trim($_POST['no_hp']);
        
        // Validasi input tidak kosong
        if (empty($username) || empty($password) || empty($nama_lengkap) || empty($role) || empty($no_hp)) {
            header("Location: tambah_user.php?error=" . urlencode("Semua field harus diisi!"));
            exit();
        }
        
        // Validasi role
        $allowed_roles = ['admin', 'mahasiswa', 'teknisi'];
        if (!in_array($role, $allowed_roles)) {
            header("Location: tambah_user.php?error=" . urlencode("Role tidak valid!"));
            exit();
        }
        
        // Cek apakah username sudah ada
        $checkQuery = "SELECT id_user FROM users WHERE username = :username LIMIT 1";
        $checkStmt = $pdo->prepare($checkQuery);
        $checkStmt->bindParam(':username', $username, PDO::PARAM_STR);
        $checkStmt->execute();
        
        if ($checkStmt->fetch()) {
            header("Location: tambah_user.php?error=" . urlencode("Username sudah digunakan! Pilih username lain."));
            exit();
        }
        
        // Insert user baru ke database (password plain text)
        $query = "INSERT INTO users (username, password, nama_lengkap, role, no_hp) 
                  VALUES (:username, :password, :nama_lengkap, :role, :no_hp)";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->bindParam(':password', $password, PDO::PARAM_STR);
        $stmt->bindParam(':nama_lengkap', $nama_lengkap, PDO::PARAM_STR);
        $stmt->bindParam(':role', $role, PDO::PARAM_STR);
        $stmt->bindParam(':no_hp', $no_hp, PDO::PARAM_STR);
        
        $stmt->execute();
        
        // Redirect dengan pesan sukses
        header("Location: kelola_user.php?success=" . urlencode("User baru berhasil ditambahkan! Username: $username"));
        exit();
        
    } catch (PDOException $e) {
        // Redirect dengan pesan error
        header("Location: tambah_user.php?error=" . urlencode("Gagal menambahkan user: " . $e->getMessage()));
        exit();
    }
} else {
    // Jika diakses langsung tanpa POST, redirect ke form
    header("Location: tambah_user.php");
    exit();
}
?>
