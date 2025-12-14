<?php
session_start();
require_once 'koneksi.php';

// PROTEKSI SESSION: Hanya admin yang boleh akses halaman ini
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?error=" . urlencode("Akses Ditolak! Hanya admin yang dapat mengelola user."));
    exit();
}

$nama_lengkap = $_SESSION['nama_lengkap'];

// Query untuk mengambil semua user
$query = "SELECT id_user, username, nama_lengkap, role, no_hp FROM users ORDER BY role, nama_lengkap";
$stmt = $pdo->prepare($query);
$stmt->execute();
$allUsers = $stmt->fetchAll();

// Hitung jumlah user per role
$count_admin = count(array_filter($allUsers, fn($u) => $u['role'] === 'admin'));
$count_mahasiswa = count(array_filter($allUsers, fn($u) => $u['role'] === 'mahasiswa'));
$count_teknisi = count(array_filter($allUsers, fn($u) => $u['role'] === 'teknisi'));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User - Sistem Pengaduan Fasilitas Kampus</title>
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
                        <a class="nav-link" href="dashboard_admin.php">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="kelola_user.php">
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
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm border-start border-danger border-5">
                    <div class="card-body">
                        <h4 class="mb-1">
                            <i class="bi bi-people-fill"></i> Kelola User
                        </h4>
                        <p class="text-muted mb-0">Manajemen semua pengguna sistem pengaduan</p>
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
                                <h6 class="text-muted mb-1">Total User</h6>
                                <h3 class="mb-0"><?= count($allUsers) ?></h3>
                            </div>
                            <div class="text-danger">
                                <i class="bi bi-people" style="font-size: 2.5rem;"></i>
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
                                <h6 class="text-muted mb-1">Admin</h6>
                                <h3 class="mb-0"><?= $count_admin ?></h3>
                            </div>
                            <div class="text-danger">
                                <i class="bi bi-shield-check" style="font-size: 2.5rem;"></i>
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
                                <h6 class="text-muted mb-1">Mahasiswa</h6>
                                <h3 class="mb-0"><?= $count_mahasiswa ?></h3>
                            </div>
                            <div class="text-primary">
                                <i class="bi bi-person-badge" style="font-size: 2.5rem;"></i>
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
                                <h6 class="text-muted mb-1">Teknisi</h6>
                                <h3 class="mb-0"><?= $count_teknisi ?></h3>
                            </div>
                            <div class="text-info">
                                <i class="bi bi-tools" style="font-size: 2.5rem;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="row mb-3">
            <div class="col-md-12">
                <a href="tambah_user.php" class="btn btn-danger btn-lg shadow">
                    <i class="bi bi-person-plus"></i> Tambah User Baru
                </a>
            </div>
        </div>

        <!-- Tabel Semua User -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul"></i> Daftar Semua User
                </h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-danger">
                            <tr>
                                <th>ID</th>
                                <th>Username</th>
                                <th>Nama Lengkap</th>
                                <th>Role</th>
                                <th>No. HP</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($allUsers) > 0): ?>
                                <?php foreach ($allUsers as $user): ?>
                                    <tr>
                                        <td><?= $user['id_user'] ?></td>
                                        <td>
                                            <i class="bi bi-person-circle"></i> 
                                            <strong><?= htmlspecialchars($user['username']) ?></strong>
                                        </td>
                                        <td><?= htmlspecialchars($user['nama_lengkap']) ?></td>
                                        <td>
                                            <?php
                                            $badgeClass = 'secondary';
                                            $icon = 'person';
                                            switch ($user['role']) {
                                                case 'admin':
                                                    $badgeClass = 'danger';
                                                    $icon = 'shield-check';
                                                    break;
                                                case 'mahasiswa':
                                                    $badgeClass = 'primary';
                                                    $icon = 'person-badge';
                                                    break;
                                                case 'teknisi':
                                                    $badgeClass = 'info';
                                                    $icon = 'tools';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge bg-<?= $badgeClass ?>">
                                                <i class="bi bi-<?= $icon ?>"></i> <?= htmlspecialchars(ucfirst($user['role'])) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($user['no_hp']) ?></td>
                                        <td>
                                            <?php if ($user['id_user'] != $_SESSION['id_user']): ?>
                                                <a href="edit_user.php?id=<?= $user['id_user'] ?>" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <button class="btn btn-sm btn-danger" 
                                                        onclick="confirmDelete(<?= $user['id_user'] ?>, '<?= htmlspecialchars($user['username']) ?>')">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            <?php else: ?>
                                                <a href="edit_user.php?id=<?= $user['id_user'] ?>" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <span class="badge bg-secondary">
                                                    <i class="bi bi-person-check"></i> Anda
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                        <p class="mt-2">Belum ada user</p>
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
    <script>
        function confirmDelete(userId, username) {
            if (confirm('Apakah Anda yakin ingin menghapus user "' + username + '"?\n\nPeringatan: Semua laporan yang dibuat oleh user ini akan ikut terhapus!')) {
                window.location.href = 'hapus_user.php?id=' + userId;
            }
        }
    </script>
</body>
</html>
