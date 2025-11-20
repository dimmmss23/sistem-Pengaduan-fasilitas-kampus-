<?php
session_start();
require_once 'koneksi.php';

// KEAMANAN: Hanya admin yang boleh update status
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?error=" . urlencode("Akses Ditolak! Hanya admin yang dapat update status."));
    exit();
}

$nama_lengkap = $_SESSION['nama_lengkap'];

// Ambil ID laporan dari URL
$id_laporan = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_laporan <= 0) {
    header("Location: dashboard_admin.php?error=" . urlencode("ID laporan tidak valid"));
    exit();
}

// ================================================================
// 🔷 MULTI-JOIN QUERY (JOIN 4 TABEL) 🔷
// ================================================================
// PENJELASAN: Query ini menggabungkan 4 tabel sekaligus:
// 1. laporan (l) sebagai tabel utama
// 2. users (u) untuk mendapatkan nama pelapor
// 3. lokasi (lok) untuk detail lokasi fasilitas
// 4. kategori (k) untuk jenis pengaduan
// 
// Hasil: Detail lengkap 1 laporan untuk form update status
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
    WHERE l.id_laporan = :id_laporan
";
// ⬆️⬆️⬆️ SELESAI: MULTI-JOIN QUERY ⬆️⬆️⬆️

$stmt = $pdo->prepare($query);
$stmt->bindParam(':id_laporan', $id_laporan, PDO::PARAM_INT);
$stmt->execute();
$laporan = $stmt->fetch();

if (!$laporan) {
    header("Location: dashboard_admin.php?error=" . urlencode("Laporan tidak ditemukan"));
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Status - Sistem Pengaduan Fasilitas Kampus</title>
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
                        <a class="nav-link" href="dashboard_admin.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="tambah_user.php">
                            <i class="bi bi-person-plus"></i> Tambah User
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
            <div class="col-md-10">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-pencil-square"></i> Update Status Laporan #<?= $laporan['id_laporan'] ?>
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Detail Laporan -->
                        <div class="alert alert-info">
                            <h5><i class="bi bi-info-circle"></i> Detail Laporan</h5>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <p><strong>Pelapor:</strong> <?= htmlspecialchars($laporan['pelapor']) ?></p>
                                    <p><strong>Lokasi:</strong> <?= htmlspecialchars($laporan['lokasi_lengkap']) ?></p>
                                    <p><strong>Kategori:</strong> 
                                        <span class="badge bg-info"><?= htmlspecialchars($laporan['nama_kategori']) ?></span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <p><strong>Tanggal Lapor:</strong> <?= date('d/m/Y H:i', strtotime($laporan['tgl_lapor'])) ?></p>
                                    <p><strong>Status Saat Ini:</strong> 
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
                                        <span class="badge bg-<?= $badgeClass ?> fs-6"><?= htmlspecialchars($laporan['status']) ?></span>
                                    </p>
                                </div>
                            </div>
                            <p><strong>Deskripsi:</strong></p>
                            <p><?= nl2br(htmlspecialchars($laporan['deskripsi'])) ?></p>
                            
                            <?php if ($laporan['foto_bukti']): ?>
                                <p><strong>Foto Bukti:</strong></p>
                                <img src="<?= htmlspecialchars($laporan['foto_bukti']) ?>" 
                                     alt="Foto Bukti" 
                                     class="img-fluid rounded" 
                                     style="max-height: 300px;">
                            <?php endif; ?>
                        </div>

                        <!-- Form Update Status -->
                        <form action="update_status.php" method="POST">
                            <input type="hidden" name="id" value="<?= $laporan['id_laporan'] ?>">
                            
                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    <i class="bi bi-arrow-repeat"></i> Ubah Status <span class="text-danger">*</span>
                                </label>
                                <select class="form-select form-select-lg" id="status" name="status" required>
                                    <option value="">-- Pilih Status Baru --</option>
                                    <option value="Pending" <?= $laporan['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="Sedang Dikerjakan" <?= $laporan['status'] === 'Sedang Dikerjakan' ? 'selected' : '' ?>>Sedang Dikerjakan</option>
                                    <option value="Selesai" <?= $laporan['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="Ditolak" <?= $laporan['status'] === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                                </select>
                                <div class="form-text">Pilih status baru untuk laporan ini (Sesuai ENUM Database)</div>
                            </div>

                            <!-- ╔════════════════════════════════════════════════════════════════╗ -->
                            <!-- ║  📦 STORED PROCEDURE + 🔔 TRIGGER                             ║ -->
                            <!-- ╚════════════════════════════════════════════════════════════════╝ -->
                            <!-- ✅ STORED PROCEDURE: sp_UpdateStatusLaporan                        -->
                            <!--    - Dieksekusi saat form di-submit                               -->
                            <!--    - UPDATE status laporan ke database                            -->
                            <!--                                                                    -->
                            <!-- ✅ TRIGGER: tr_LogPerubahanStatus                                  -->
                            <!--    - Otomatis berjalan AFTER UPDATE                               -->
                            <!--    - Menyimpan riwayat ke tabel riwayat_status                    -->
                            <!-- ================================================================== -->

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="dashboard_admin.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Update Status
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
