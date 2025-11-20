<?php
session_start();
require_once 'koneksi.php';

// KEAMANAN: Hanya mahasiswa yang boleh membuat laporan
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'mahasiswa') {
    die("Akses Ditolak: Admin tidak boleh melapor! Hanya mahasiswa yang dapat membuat laporan.");
}

$nama_lengkap = $_SESSION['nama_lengkap'];

// Ambil data lokasi untuk dropdown
$queryLokasi = "SELECT id_lokasi, nama_gedung, lantai, nama_ruangan FROM lokasi ORDER BY nama_gedung, lantai, nama_ruangan";
$stmtLokasi = $pdo->prepare($queryLokasi);
$stmtLokasi->execute();
$lokasiList = $stmtLokasi->fetchAll();

// Ambil data kategori untuk dropdown
$queryKategori = "SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori";
$stmtKategori = $pdo->prepare($queryKategori);
$stmtKategori->execute();
$kategoriList = $stmtKategori->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Laporan - Sistem Pengaduan Fasilitas Kampus</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard_mahasiswa.php">
                <img src="img/logo.jpg" alt="Logo">
                Sistem Pengaduan Kampus
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard_mahasiswa.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="tambah_laporan.php">
                            <i class="bi bi-plus-circle"></i> Buat Laporan
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> <?= htmlspecialchars($nama_lengkap) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-file-earmark-plus"></i> Tambah Laporan Pengaduan
                        </h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> 
                                <?= htmlspecialchars($_GET['error']) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="proses_laporan.php" method="POST" enctype="multipart/form-data">
                            
                            <!-- Lokasi Dropdown -->
                            <div class="mb-3">
                                <label for="lokasi_id" class="form-label">
                                    <i class="bi bi-geo-alt"></i> Lokasi <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="lokasi_id" name="lokasi_id" required>
                                    <option value="">-- Pilih Lokasi --</option>
                                    <?php foreach ($lokasiList as $lokasi): ?>
                                        <option value="<?= $lokasi['id_lokasi'] ?>">
                                            <?= htmlspecialchars($lokasi['nama_gedung']) ?> - 
                                            <?= htmlspecialchars($lokasi['nama_ruangan']) ?> 
                                            (Lantai <?= htmlspecialchars($lokasi['lantai']) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Pilih gedung dan ruangan tempat masalah terjadi</div>
                            </div>

                            <!-- Kategori Dropdown -->
                            <div class="mb-3">
                                <label for="kategori_id" class="form-label">
                                    <i class="bi bi-tags"></i> Kategori <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="kategori_id" name="kategori_id" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategoriList as $kategori): ?>
                                        <option value="<?= $kategori['id_kategori'] ?>">
                                            <?= htmlspecialchars($kategori['nama_kategori']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Pilih kategori yang sesuai dengan pengaduan Anda</div>
                            </div>

                            <!-- Deskripsi Textarea -->
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">
                                    <i class="bi bi-card-text"></i> Deskripsi Masalah <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control" 
                                          id="deskripsi" 
                                          name="deskripsi" 
                                          rows="5" 
                                          required
                                          placeholder="Jelaskan masalah yang Anda temukan secara detail..."></textarea>
                                <div class="form-text">Berikan deskripsi sejelas mungkin tentang masalah fasilitas</div>
                            </div>

                            <!-- Foto Bukti (Optional) -->
                            <div class="mb-4">
                                <label for="foto_bukti" class="form-label">
                                    <i class="bi bi-camera"></i> Foto Bukti (Opsional)
                                </label>
                                <input class="form-control" 
                                       type="file" 
                                       id="foto_bukti" 
                                       name="foto_bukti"
                                       accept="image/*">
                                <div class="form-text">Upload foto bukti jika ada (format: JPG, PNG, GIF - max 5MB)</div>
                            </div>

                            <!-- Buttons -->
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="dashboard_mahasiswa.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Kirim Laporan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="alert alert-info mt-3" role="alert">
                    <i class="bi bi-info-circle"></i> 
                    <strong>Catatan:</strong> Laporan Anda akan segera ditinjau oleh admin dan teknisi kami.
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
