<?php
session_start();
require_once 'koneksi.php';

// KEAMANAN: Hanya admin yang boleh menghapus user
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak: Hanya admin yang dapat menghapus user.");
}

// Ambil ID user dari URL
$id_user = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_user <= 0) {
    header("Location: kelola_user.php?error=" . urlencode("ID user tidak valid"));
    exit();
}

// Proteksi: Jangan biarkan admin menghapus dirinya sendiri
if ($id_user == $_SESSION['id_user']) {
    header("Location: kelola_user.php?error=" . urlencode("Anda tidak dapat menghapus akun Anda sendiri!"));
    exit();
}

try {
    // Ambil username untuk pesan konfirmasi
    $queryCheck = "SELECT username FROM users WHERE id_user = :id_user";
    $stmtCheck = $pdo->prepare($queryCheck);
    $stmtCheck->bindParam(':id_user', $id_user, PDO::PARAM_INT);
    $stmtCheck->execute();
    $user = $stmtCheck->fetch();
    
    if (!$user) {
        header("Location: kelola_user.php?error=" . urlencode("User tidak ditemukan"));
        exit();
    }
    
    $username = $user['username'];
    
    // ================================================================
    // MULAI TRANSACTION untuk menghapus data terkait secara aman
    // ================================================================
    $pdo->beginTransaction();
    
    try {
        // STEP 1: Hapus semua laporan milik user ini terlebih dahulu
        // Ini mengatasi error "Integrity constraint violation: 1451"
        $queryDeleteLaporan = "DELETE FROM laporan WHERE user_id = :user_id";
        $stmtDeleteLaporan = $pdo->prepare($queryDeleteLaporan);
        $stmtDeleteLaporan->bindParam(':user_id', $id_user, PDO::PARAM_INT);
        $stmtDeleteLaporan->execute();
        
        // STEP 2: Setelah laporan dihapus, baru hapus user
        $queryDeleteUser = "DELETE FROM users WHERE id_user = :id_user";
        $stmtDeleteUser = $pdo->prepare($queryDeleteUser);
        $stmtDeleteUser->bindParam(':id_user', $id_user, PDO::PARAM_INT);
        $stmtDeleteUser->execute();
        
        // COMMIT: Semua query berhasil, simpan perubahan
        $pdo->commit();
        
        // Redirect dengan pesan sukses
        header("Location: kelola_user.php?success=" . urlencode("User '$username' dan semua laporannya berhasil dihapus!"));
        exit();
        
    } catch (PDOException $e) {
        // ROLLBACK: Jika ada error, batalkan semua perubahan
        $pdo->rollBack();
        throw $e; // Lempar ke catch luar
    }
    
} catch (PDOException $e) {
    // Redirect dengan pesan error
    header("Location: kelola_user.php?error=" . urlencode("Gagal menghapus user: " . $e->getMessage()));
    exit();
}
?>
