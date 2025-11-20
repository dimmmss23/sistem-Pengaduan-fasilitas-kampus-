<?php
session_start();
require_once 'koneksi.php';

// Cek apakah form disubmit via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Ambil data dari form
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);
        
        // Validasi input tidak kosong
        if (empty($username) || empty($password)) {
            header("Location: login.php?error=" . urlencode("Username dan Password harus diisi!"));
            exit();
        }
        
        // Query untuk cek username di database
        $query = "SELECT id_user, username, password, nama_lengkap, role, no_hp 
                  FROM users 
                  WHERE username = :username 
                  LIMIT 1";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        
        $user = $stmt->fetch();
        
        // Cek apakah user ditemukan
        if ($user) {
            // PENTING: Untuk saat ini, cek password plain text (tidak menggunakan hash)
            // Karena password di database masih berupa text biasa seperti '123'
            if ($password === $user['password']) {
                // Login berhasil - Simpan data ke session
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['no_hp'] = $user['no_hp'];
                
                // Redirect berdasarkan role user
                if ($user['role'] === 'mahasiswa') {
                    // Mahasiswa -> ke dashboard mahasiswa
                    header("Location: dashboard_mahasiswa.php");
                    exit();
                } elseif ($user['role'] === 'admin') {
                    // Admin -> ke dashboard admin
                    header("Location: dashboard_admin.php");
                    exit();
                } else {
                    // Role lain (teknisi) -> ke dashboard admin juga
                    header("Location: dashboard_admin.php");
                    exit();
                }
            } else {
                // Password salah
                header("Location: login.php?error=" . urlencode("Password yang Anda masukkan salah!"));
                exit();
            }
        } else {
            // Username tidak ditemukan
            header("Location: login.php?error=" . urlencode("Username tidak ditemukan!"));
            exit();
        }
        
    } catch (PDOException $e) {
        // Error database
        header("Location: login.php?error=" . urlencode("Terjadi kesalahan sistem: " . $e->getMessage()));
        exit();
    }
} else {
    // Jika diakses tanpa POST, redirect ke login
    header("Location: login.php");
    exit();
}
?>
