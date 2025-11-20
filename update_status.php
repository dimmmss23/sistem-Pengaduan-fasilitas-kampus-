<?php
session_start();
require_once 'koneksi.php';

// KEAMANAN: Hanya admin yang boleh update status
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak: Hanya admin yang dapat update status laporan.");
}

// Cek apakah form disubmit via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Ambil data dari form
        $id_laporan = isset($_POST['id']) ? intval($_POST['id']) : 0;
        $status_baru = isset($_POST['status']) ? trim($_POST['status']) : '';
        
        // Validasi input
        if ($id_laporan <= 0) {
            throw new Exception("ID laporan tidak valid");
        }
        
        // PENTING: Validasi status sesuai ENUM di database (Case Sensitive!)
        $allowed_statuses = ['Pending', 'Sedang Dikerjakan', 'Selesai', 'Ditolak'];
        if (!in_array($status_baru, $allowed_statuses)) {
            throw new Exception("Status tidak valid. Pilih: Pending, Sedang Dikerjakan, Selesai, atau Ditolak");
        }
        
        // ╔════════════════════════════════════════════════════════════════╗
        // ║  📦 STORED PROCEDURE: sp_UpdateStatusLaporan                  ║
        // ║  🔔 TRIGGER: tr_LogPerubahanStatus (Otomatis)                ║
        // ╚════════════════════════════════════════════════════════════════╝
        // 
        // ✅ PENJELASAN STORED PROCEDURE:
        //    - Nama: sp_UpdateStatusLaporan
        //    - Parameter: id_laporan (INT), status_baru (VARCHAR)
        //    - Fungsi: UPDATE status di tabel laporan
        //    - Eksekusi: Menggunakan CALL statement
        // 
        // ✅ PENJELASAN TRIGGER:
        //    - Nama: tr_LogPerubahanStatus
        //    - Waktu: AFTER UPDATE ON laporan
        //    - Fungsi: Auto-insert riwayat ke tabel riwayat_status
        //    - Trigger berjalan OTOMATIS setelah stored procedure selesai
        // 
        // ================================================================
        
        // ⬇️⬇️⬇️ MULAI: STORED PROCEDURE ⬇️⬇️⬇️
        $query = "CALL sp_UpdateStatusLaporan(:id_laporan, :status_baru)"; // 📦 CALL STORED PROCEDURE
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id_laporan', $id_laporan, PDO::PARAM_INT);
        $stmt->bindParam(':status_baru', $status_baru, PDO::PARAM_STR);
        
        $stmt->execute(); // 🔔 TRIGGER tr_LogPerubahanStatus berjalan otomatis di sini
        // ⬆️⬆️⬆️ SELESAI: STORED PROCEDURE + TRIGGER ⬆️⬆️⬆️
        
        // Redirect dengan pesan sukses
        header("Location: dashboard_admin.php?success=" . urlencode("Status laporan #$id_laporan berhasil diupdate menjadi: " . ucfirst($status_baru)));
        exit();
        
    } catch (PDOException $e) {
        // Redirect dengan pesan error
        header("Location: dashboard_admin.php?error=" . urlencode("Gagal update status: " . $e->getMessage()));
        exit();
    } catch (Exception $e) {
        // Redirect dengan pesan error
        header("Location: dashboard_admin.php?error=" . urlencode($e->getMessage()));
        exit();
    }
} else {
    // Jika diakses tanpa POST, redirect ke dashboard
    header("Location: dashboard_admin.php");
    exit();
}
?>
