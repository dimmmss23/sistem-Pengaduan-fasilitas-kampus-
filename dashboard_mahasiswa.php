<?php
session_start();
require_once 'koneksi.php';

// PROTEKSI SESSION: Hanya mahasiswa yang boleh akses halaman ini
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'mahasiswa') {
    header("Location: login.php?error=" . urlencode("Akses Ditolak! Silakan login sebagai mahasiswa."));
    exit();
}

// Ambil ID user dari session
$user_id = $_SESSION['id_user'];
$nama_lengkap = $_SESSION['nama_lengkap'];

// ================================================================
// 🔷 MULTI-JOIN QUERY (JOIN 3 TABEL) 🔷
// ================================================================
// PENJELASAN: Query ini menggabungkan 3 tabel sekaligus:
// 1. laporan (l) sebagai tabel utama
// 2. lokasi (lok) untuk detail lokasi fasilitas
// 3. kategori (k) untuk jenis pengaduan
// 
// Filter WHERE: Hanya menampilkan laporan milik mahasiswa yang login
// Hasil: Riwayat laporan pribadi dengan informasi lokasi dan kategori
// ================================================================

// ⬇️⬇️⬇️ MULAI: MULTI-JOIN QUERY ⬇️⬇️⬇️
$query = "
    SELECT 
        l.id_laporan,
        CONCAT(lok.nama_gedung, ' - ', lok.nama_ruangan, ' (Lt. ', lok.lantai, ')') AS lokasi_lengkap,
        k.nama_kategori,
        l.deskripsi,
        l.foto_bukti,
        l.status,
        l.tgl_lapor
    FROM laporan l
    INNER JOIN lokasi lok ON l.lokasi_id = lok.id_lokasi          -- 🔷 JOIN 1: Tabel lokasi
    INNER JOIN kategori k ON l.kategori_id = k.id_kategori        -- 🔷 JOIN 2: Tabel kategori
    WHERE l.user_id = :user_id
    ORDER BY l.tgl_lapor DESC
";
// ⬆️⬆️⬆️ SELESAI: MULTI-JOIN QUERY ⬆️⬆️⬆️

$stmt = $pdo->prepare($query);
$stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$riwayatLaporan = $stmt->fetchAll();


$count_pending = 0;
$count_proses = 0;
$count_selesai = 0;
$count_ditolak = 0;

foreach ($riwayatLaporan as $laporan) {
    $status_lower = strtolower(trim($laporan['status'])); 
    
    if ($status_lower === 'pending') {
        $count_pending++;
    } elseif (in_array($status_lower, ['sedang dikerjakan', 'diproses', 'proses', 'dalam proses', 'dikerjakan'])) {
        // Support berbagai variasi nama status proses
        $count_proses++;
    } elseif ($status_lower === 'selesai') {
        $count_selesai++;
    } elseif ($status_lower === 'ditolak') {
        $count_ditolak++;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - Sistem Pengaduan Fasilitas Kampus</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .stat-card {
            border-left: 4px solid #667eea;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
    </style>
</head>
<body class="bg-light">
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
                        <a class="nav-link active" href="dashboard_mahasiswa.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tambah_laporan.php">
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

    <!-- Main Content -->
    <div class="container mt-4">
        <!-- Welcome Section -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="mb-1">
                            <i class="bi bi-house-door"></i> Selamat Datang, <?= htmlspecialchars($nama_lengkap) ?>!
                        </h4>
                        <p class="text-muted mb-0">Dashboard Mahasiswa - Kelola laporan pengaduan fasilitas kampus Anda</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Success/Error Messages -->
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?= htmlspecialchars($_GET['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($_GET['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Total Laporan</h6>
                                <h3 class="mb-0"><?= count($riwayatLaporan) ?></h3>
                            </div>
                            <div class="text-primary">
                                <i class="bi bi-file-text" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Pending</h6>
                                <h3 class="mb-0"><?= $count_pending ?></h3>
                            </div>
                            <div class="text-warning">
                                <i class="bi bi-clock-history" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Proses</h6>
                                <h3 class="mb-0"><?= $count_proses ?></h3>
                            </div>
                            <div class="text-info">
                                <i class="bi bi-arrow-repeat" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Selesai</h6>
                                <h3 class="mb-0"><?= $count_selesai ?></h3>
                            </div>
                            <div class="text-success">
                                <i class="bi bi-check-circle" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="card stat-card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-1">Ditolak</h6>
                                <h3 class="mb-0"><?= $count_ditolak ?></h3>
                            </div>
                            <div class="text-danger">
                                <i class="bi bi-x-circle" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="row mb-3">
            <div class="col-md-12">
                <a href="tambah_laporan.php" class="btn btn-primary btn-lg shadow">
                    <i class="bi bi-plus-circle"></i> Buat Laporan Baru
                </a>
            </div>
        </div>

        <!-- Riwayat Laporan Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-list-check"></i> Laporan Saya
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($riwayatLaporan) > 0): ?>
                                <?php foreach ($riwayatLaporan as $index => $laporan): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><?= date('d/m/Y', strtotime($laporan['tgl_lapor'])) ?></td>
                                        <td><?= htmlspecialchars($laporan['lokasi_lengkap']) ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= htmlspecialchars($laporan['nama_kategori']) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars(substr($laporan['deskripsi'], 0, 50)) ?>...</td>
                                        <td>
                                            <?php
                                            $badgeClass = 'secondary';
                                            $status_lower = strtolower(trim($laporan['status']));
                                            
                                            if ($status_lower === 'pending') {
                                                $badgeClass = 'warning text-dark';
                                            } elseif (in_array($status_lower, ['sedang dikerjakan', 'diproses', 'proses'])) {
                                                $badgeClass = 'info text-white';
                                            } elseif ($status_lower === 'selesai') {
                                                $badgeClass = 'success';
                                            } elseif ($status_lower === 'ditolak') {
                                                $badgeClass = 'danger';
                                            }
                                            ?>
                                            <span class="badge bg-<?= $badgeClass ?>">
                                                <?= htmlspecialchars($laporan['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#detailModal<?= $laporan['id_laporan'] ?>">
                                                <i class="bi bi-eye"></i> Detail
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Modal Detail Laporan -->
                                    <div class="modal fade" id="detailModal<?= $laporan['id_laporan'] ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail Laporan #<?= $laporan['id_laporan'] ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <p><strong>Tanggal Lapor:</strong><br>
                                                            <?= date('d F Y, H:i', strtotime($laporan['tgl_lapor'])) ?> WIB</p>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <p><strong>Status:</strong><br>
                                                            <?php
                                                            $status_lower_modal = strtolower(trim($laporan['status']));
                                                            $badgeClass_modal = 'secondary';
                                                            
                                                            if ($status_lower_modal === 'pending') {
                                                                $badgeClass_modal = 'warning text-dark';
                                                            } elseif (in_array($status_lower_modal, ['sedang dikerjakan', 'diproses', 'proses'])) {
                                                                $badgeClass_modal = 'info text-white';
                                                            } elseif ($status_lower_modal === 'selesai') {
                                                                $badgeClass_modal = 'success';
                                                            } elseif ($status_lower_modal === 'ditolak') {
                                                                $badgeClass_modal = 'danger';
                                                            }
                                                            ?>
                                                            <span class="badge bg-<?= $badgeClass_modal ?> fs-6">
                                                                <?= htmlspecialchars($laporan['status']) ?>
                                                            </span></p>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                    <p><strong>Lokasi:</strong><br>
                                                    <?= htmlspecialchars($laporan['lokasi_lengkap']) ?></p>
                                                    <p><strong>Kategori:</strong><br>
                                                    <?= htmlspecialchars($laporan['nama_kategori']) ?></p>
                                                    <p><strong>Deskripsi Masalah:</strong><br>
                                                    <?= nl2br(htmlspecialchars($laporan['deskripsi'])) ?></p>
                                                    
                                                    <?php if ($laporan['foto_bukti']): ?>
                                                        <p><strong>Foto Bukti:</strong></p>
                                                        <img src="<?= htmlspecialchars($laporan['foto_bukti']) ?>" 
                                                             alt="Foto Bukti" 
                                                             class="img-fluid rounded">
                                                    <?php endif; ?>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                        <p class="mt-2">Anda belum memiliki laporan pengaduan</p>
                                        <a href="tambah_laporan.php" class="btn btn-primary">
                                            <i class="bi bi-plus-circle"></i> Buat Laporan Pertama
                                        </a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
