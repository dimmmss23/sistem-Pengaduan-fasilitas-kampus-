<?php
session_start();
require_once 'koneksi.php';

// PROTEKSI SESSION: Hanya admin yang boleh akses halaman ini
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?error=" . urlencode("Akses Ditolak! Silakan login sebagai admin."));
    exit();
}

$nama_lengkap = $_SESSION['nama_lengkap'];

// ================================================================
// 🔷 MULTI-JOIN QUERY (JOIN 4 TABEL) 🔷
// ================================================================
// PENJELASAN: Query ini menggabungkan 4 tabel sekaligus:
// 1. laporan (l) sebagai tabel utama
// 2. users (u) untuk mendapatkan nama pelapor
// 3. lokasi (lok) untuk detail lokasi fasilitas
// 4. kategori (k) untuk jenis pengaduan
// 
// Hasil: Data laporan LENGKAP dengan informasi pelapor, lokasi, dan kategori
// ================================================================

// ⬇️⬇️⬇️ MULAI: MULTI-JOIN QUERY ⬇️⬇️⬇️
$query = "
    SELECT 
        l.id_laporan,
        u.nama_lengkap AS pelapor,
        CONCAT(lok.nama_gedung, ' - ', lok.nama_ruangan, ' (Lt. ', lok.lantai, ')') AS lokasi_lengkap,
        k.nama_kategori,
        l.deskripsi,
        l.foto_bukti,
        l.status,
        l.tgl_lapor
    FROM laporan l
    INNER JOIN users u ON l.user_id = u.id_user                    -- 🔷 JOIN 1: Tabel users
    INNER JOIN lokasi lok ON l.lokasi_id = lok.id_lokasi          -- 🔷 JOIN 2: Tabel lokasi
    INNER JOIN kategori k ON l.kategori_id = k.id_kategori        -- 🔷 JOIN 3: Tabel kategori
    ORDER BY l.tgl_lapor DESC
";
// ⬆️⬆️⬆️ SELESAI: MULTI-JOIN QUERY ⬆️⬆️⬆️

$stmt = $pdo->prepare($query);
$stmt->execute();
$semuaLaporan = $stmt->fetchAll();

// ============================================================
// PERBAIKAN: Counter untuk setiap status (Case Sensitive)
// ============================================================
$count_pending = 0;
$count_proses = 0;
$count_selesai = 0;
$count_ditolak = 0;

foreach ($semuaLaporan as $laporan) {
    $status_lower = strtolower(trim($laporan['status'])); // Normalisasi ke lowercase
    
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
    <title>Dashboard Admin - Sistem Pengaduan Fasilitas Kampus</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        .stat-card {
            border-left: 4px solid #dc3545;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard_admin.php">
                <img src="img/logo.jpg" alt="Logo">
                Sistem Pengaduan Kampus - ADMIN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard_admin.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="kelola_user.php">
                            <i class="bi bi-people"></i> Kelola User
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
                <div class="card border-0 shadow-sm border-start border-danger border-5">
                    <div class="card-body">
                        <h4 class="mb-1">
                            <i class="bi bi-shield-check"></i> Selamat Datang, Administrator!
                        </h4>
                        <p class="text-muted mb-0">Dashboard Admin - Kelola semua laporan pengaduan dan manajemen user</p>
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
                                <h3 class="mb-0"><?= count($semuaLaporan) ?></h3>
                            </div>
                            <div class="text-danger">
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

        <!-- Action Button - HAPUS TOMBOL TAMBAH USER -->
        <!-- Fitur tambah user sudah dipindah ke halaman Kelola User -->

        <!-- Tabel Semua Laporan Masuk -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-list-check"></i> Semua Laporan Masuk
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-danger">
                            <tr>
                                <th>ID</th>
                                <th>Pelapor</th>
                                <th>Tanggal</th>
                                <th>Lokasi</th>
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($semuaLaporan) > 0): ?>
                                <?php foreach ($semuaLaporan as $laporan): ?>
                                    <tr>
                                        <td><?= $laporan['id_laporan'] ?></td>
                                        <td><?= htmlspecialchars($laporan['pelapor']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($laporan['tgl_lapor'])) ?></td>
                                        <td><?= htmlspecialchars($laporan['lokasi_lengkap']) ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?= htmlspecialchars($laporan['nama_kategori']) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars(substr($laporan['deskripsi'], 0, 40)) ?>...</td>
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
                                            <a href="form_update.php?id=<?= $laporan['id_laporan'] ?>" 
                                               class="btn btn-sm btn-primary">
                                                <i class="bi bi-pencil-square"></i> Update Status
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                        <p class="mt-2">Belum ada laporan pengaduan</p>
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
