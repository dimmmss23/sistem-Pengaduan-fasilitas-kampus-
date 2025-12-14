<?php
session_start();
require_once 'koneksi.php';

// KEAMANAN: Hanya admin yang boleh edit user
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak: Hanya admin yang dapat edit user.");
}

// Cek apakah form disubmit via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Ambil data dari form
        $id_user = isset($_POST['id_user']) ? intval($_POST['id_user']) : 0;
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $nama_lengkap = isset($_POST['nama_lengkap']) ? trim($_POST['nama_lengkap']) : '';
        $no_hp = isset($_POST['no_hp']) ? trim($_POST['no_hp']) : '';
        $role = isset($_POST['role']) ? trim($_POST['role']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        
        // Validasi input
        if ($id_user <= 0) {
            throw new Exception("ID user tidak valid");
        }
        
        if (empty($username) || empty($nama_lengkap) || empty($no_hp) || empty($role)) {
            throw new Exception("Semua field wajib diisi kecuali password");
        }
        
        // Validasi role
        $allowed_roles = ['admin', 'mahasiswa', 'teknisi'];
        if (!in_array($role, $allowed_roles)) {
            throw new Exception("Role tidak valid");
        }
        
        // Cek apakah username sudah digunakan user lain
        $queryCheck = "SELECT id_user FROM users WHERE username = :username AND id_user != :id_user";
        $stmtCheck = $pdo->prepare($queryCheck);
        $stmtCheck->bindParam(':username', $username, PDO::PARAM_STR);
        $stmtCheck->bindParam(':id_user', $id_user, PDO::PARAM_INT);
        $stmtCheck->execute();
        
        if ($stmtCheck->fetch()) {
            throw new Exception("Username '$username' sudah digunakan oleh user lain");
        }
        
        // Update user berdasarkan apakah password diisi atau tidak
        if (!empty($password)) {
            // Update dengan password baru (plain text sesuai sistem)
            $query = "UPDATE users SET 
                        username = :username, 
                        nama_lengkap = :nama_lengkap, 
                        no_hp = :no_hp, 
                        role = :role,
                        password = :password
                      WHERE id_user = :id_user";
            
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->bindParam(':nama_lengkap', $nama_lengkap, PDO::PARAM_STR);
            $stmt->bindParam(':no_hp', $no_hp, PDO::PARAM_STR);
            $stmt->bindParam(':role', $role, PDO::PARAM_STR);
            $stmt->bindParam(':password', $password, PDO::PARAM_STR);
            $stmt->bindParam(':id_user', $id_user, PDO::PARAM_INT);
        } else {
            // Update tanpa mengubah password
            $query = "UPDATE users SET 
                        username = :username, 
                        nama_lengkap = :nama_lengkap, 
                        no_hp = :no_hp, 
                        role = :role
                      WHERE id_user = :id_user";
            
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':username', $username, PDO::PARAM_STR);
            $stmt->bindParam(':nama_lengkap', $nama_lengkap, PDO::PARAM_STR);
            $stmt->bindParam(':no_hp', $no_hp, PDO::PARAM_STR);
            $stmt->bindParam(':role', $role, PDO::PARAM_STR);
            $stmt->bindParam(':id_user', $id_user, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        
        // Redirect dengan pesan sukses
        header("Location: kelola_user.php?success=" . urlencode("User '$username' berhasil diupdate!"));
        exit();
        
    } catch (PDOException $e) {
        // Redirect dengan pesan error
        header("Location: edit_user.php?id=$id_user&error=" . urlencode("Gagal update user: " . $e->getMessage()));
        exit();
    } catch (Exception $e) {
        // Redirect dengan pesan error
        header("Location: edit_user.php?id=$id_user&error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    // Jika diakses tanpa POST, redirect ke kelola user
    header("Location: kelola_user.php");
    exit();
}
?>
