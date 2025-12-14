<?php
session_start();
require_once 'koneksi.php';

// KEAMANAN: Hanya admin yang boleh edit user
if (!isset($_SESSION['id_user']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php?error=" . urlencode("Akses Ditolak! Hanya admin yang dapat edit user."));
    exit();
}

$nama_lengkap = $_SESSION['nama_lengkap'];

// Ambil ID user dari URL
$id_user = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id_user <= 0) {
    header("Location: kelola_user.php?error=" . urlencode("ID user tidak valid"));
    exit();
}

// Ambil data user yang akan diedit
$query = "SELECT id_user, username, nama_lengkap, role, no_hp FROM users WHERE id_user = :id_user";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':id_user', $id_user, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch();

if (!$user) {
    header("Location: kelola_user.php?error=" . urlencode("User tidak ditemukan"));
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - Sistem Pengaduan Fasilitas Kampus</title>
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

    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-danger text-white">
                        <h4 class="mb-0">
                            <i class="bi bi-pencil-square"></i> Edit User: <?= htmlspecialchars($user['username']) ?>
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Error/Success Messages -->
                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i> <?= htmlspecialchars($_GET['error']) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <form action="proses_edit_user.php" method="POST">
                            <input type="hidden" name="id_user" value="<?= $user['id_user'] ?>">
                            
                            <div class="mb-3">
                                <label for="username" class="form-label">
                                    <i class="bi bi-person"></i> Username <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="username" name="username" 
                                       value="<?= htmlspecialchars($user['username']) ?>" required>
                                <div class="form-text">Username untuk login</div>
                            </div>

                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">
                                    <i class="bi bi-person-badge"></i> Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" 
                                       value="<?= htmlspecialchars($user['nama_lengkap']) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="no_hp" class="form-label">
                                    <i class="bi bi-telephone"></i> No. HP <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" 
                                       value="<?= htmlspecialchars($user['no_hp']) ?>" 
                                       placeholder="Contoh: 08123456789" required>
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label">
                                    <i class="bi bi-shield"></i> Role <span class="text-danger">*</span>
                                </label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                    <option value="mahasiswa" <?= $user['role'] === 'mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
                                    <option value="teknisi" <?= $user['role'] === 'teknisi' ? 'selected' : '' ?>>Teknisi</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-key"></i> Password Baru
                                </label>
                                <input type="password" class="form-control" id="password" name="password" 
                                       placeholder="Kosongkan jika tidak ingin mengubah password">
                                <div class="form-text">Isi hanya jika ingin mengubah password</div>
                            </div>

                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> 
                                <strong>Info:</strong> Kosongkan field password jika tidak ingin mengubah password user ini.
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="kelola_user.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Update User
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
