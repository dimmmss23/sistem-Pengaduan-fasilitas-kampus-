<?php
session_start();
require_once 'koneksi.php';

// KEAMANAN: Hanya mahasiswa yang boleh membuat laporan
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'mahasiswa') {
    die("Akses Ditolak: Admin tidak boleh melapor! Hanya mahasiswa yang dapat membuat laporan.");
}

// Cek apakah form disubmit via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Ambil data dari form
        $lokasi_id = $_POST['lokasi_id'];
        $kategori_id = $_POST['kategori_id'];
        $deskripsi = $_POST['deskripsi'];
        
        // PENTING: Ambil user_id dari SESSION (bukan hardcode)
        $user_id = $_SESSION['id_user'];
        
        // Tangani upload file
        $foto_bukti = null;
        if (isset($_FILES['foto_bukti']) && $_FILES['foto_bukti']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            
            // Buat direktori uploads jika belum ada
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            
            $file_extension = strtolower(pathinfo($_FILES['foto_bukti']['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            // Validasi ekstensi file
            if (in_array($file_extension, $allowed_extensions)) {
                // Generate nama file unik
                $new_filename = 'bukti_' . time() . '_' . uniqid() . '.' . $file_extension;
                $target_file = $upload_dir . $new_filename;
                
                // Pindahkan file yang diupload
                if (move_uploaded_file($_FILES['foto_bukti']['tmp_name'], $target_file)) {
                    $foto_bukti = $target_file;
                }
            }
        }
        
        // Insert ke database menggunakan prepared statement
        $query = "INSERT INTO laporan (user_id, lokasi_id, kategori_id, deskripsi, foto_bukti, status, tgl_lapor) 
                  VALUES (:user_id, :lokasi_id, :kategori_id, :deskripsi, :foto_bukti, 'Pending', NOW())";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':lokasi_id', $lokasi_id, PDO::PARAM_INT);
        $stmt->bindParam(':kategori_id', $kategori_id, PDO::PARAM_INT);
        $stmt->bindParam(':deskripsi', $deskripsi, PDO::PARAM_STR);
        $stmt->bindParam(':foto_bukti', $foto_bukti, PDO::PARAM_STR);
        
        $stmt->execute();
        
        // Redirect dengan pesan sukses ke dashboard mahasiswa
        header("Location: dashboard_mahasiswa.php?success=" . urlencode("Laporan berhasil ditambahkan!"));
        exit();
        
    } catch (PDOException $e) {
        // Redirect dengan pesan error
        header("Location: tambah_laporan.php?error=" . urlencode("Gagal menambahkan laporan: " . $e->getMessage()));
        exit();
    }
} else {
    // Jika diakses langsung tanpa POST, redirect ke form
    header("Location: tambah_laporan.php");
    exit();
}
?>
