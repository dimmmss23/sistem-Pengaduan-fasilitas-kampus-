# 🏫 Sistem Pengaduan Fasilitas Kampus

[![PHP Version](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3?style=flat-square&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![License](https://img.shields.io/badge/License-MIT-green.svg?style=flat-square)](LICENSE)

Sistem Pengaduan Fasilitas Kampus adalah aplikasi web berbasis PHP yang dirancang untuk memudahkan mahasiswa dalam melaporkan kerusakan atau masalah fasilitas kampus secara online. Sistem ini memungkinkan admin untuk mengelola dan memantau status pengaduan secara real-time.

## 📋 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Teknologi](#-teknologi)
- [Persyaratan Sistem](#-persyaratan-sistem)
- [Instalasi](#-instalasi)
- [Konfigurasi Database](#-konfigurasi-database)
- [Struktur Database](#-struktur-database)
- [Penggunaan](#-penggunaan)
- [Role Pengguna](#-role-pengguna)
- [Screenshot](#-screenshot)
- [Kontribusi](#-kontribusi)
- [Lisensi](#-lisensi)

## ✨ Fitur Utama

### Untuk Mahasiswa
- 📝 **Buat Laporan Pengaduan** - Laporkan kerusakan fasilitas dengan foto bukti
- 📍 **Pilih Lokasi Detail** - Gedung, lantai, dan ruangan
- 🏷️ **Kategori Kerusakan** - Kelistrikan, Air/Pipa, Proyektor/LCD, AC, Internet/Wifi
- 📊 **Tracking Status** - Pantau status pengaduan (Pending, Sedang Dikerjakan, Selesai, Ditolak)
- 📱 **Dashboard Interaktif** - Lihat riwayat dan statistik pengaduan

### Untuk Admin
- 👥 **Manajemen User** - Tambah, edit, hapus pengguna
- 📋 **Kelola Laporan** - Update status pengaduan
- 📈 **Dashboard Analytics** - Statistik pengaduan berdasarkan kategori dan status
- 🔄 **Riwayat Status** - Log otomatis perubahan status menggunakan trigger database
- 🔍 **Filter & Search** - Cari laporan berdasarkan berbagai kriteria

## 🛠️ Teknologi

- **Backend:** PHP 8.x dengan PDO (PHP Data Objects)
- **Database:** MySQL 8.0
- **Frontend:** HTML5, CSS3, Bootstrap 5
- **JavaScript:** Bootstrap JS, Vanilla JS
- **Server:** Apache (Laragon/XAMPP/WAMP)
- **Database Features:**
  - Stored Procedures
  - Triggers
  - Foreign Keys
  - Views

## 📦 Persyaratan Sistem

- PHP >= 8.0
- MySQL >= 8.0
- Apache Web Server
- Browser modern (Chrome, Firefox, Edge, Safari)
- Extension PHP yang diperlukan:
  - PDO
  - PDO_MYSQL
  - GD (untuk upload gambar)

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/username/pengaduan_kampus.git
cd pengaduan_kampus
```

### 2. Setup Web Server

Jika menggunakan **Laragon**:
```bash
# Letakkan folder di: C:\laragon\www\pengaduan_kampus
# atau D:\laragon\www\pengaduan_kampus
```

Jika menggunakan **XAMPP**:
```bash
# Letakkan folder di: C:\xampp\htdocs\pengaduan_kampus
```

### 3. Import Database

1. Buka phpMyAdmin (http://localhost/phpmyadmin)
2. Buat database baru dengan nama `db_pengaduan_kampus`
3. Import file `database/db_pengaduan_kampus.sql`

Atau menggunakan command line:
```bash
mysql -u root -p < database/db_pengaduan_kampus.sql
```

### 4. Konfigurasi Koneksi Database

Edit file `koneksi.php` sesuai dengan konfigurasi database Anda:

```php
$host = 'localhost';
$dbname = 'db_pengaduan_kampus';
$username = 'root';
$password = ''; // Sesuaikan dengan password MySQL Anda
```

### 5. Set Permission Folder Upload

Pastikan folder `uploads/` memiliki permission untuk write:

**Windows:**
```bash
# Klik kanan folder uploads > Properties > Security
# Berikan Full Control untuk Users
```

**Linux/Mac:**
```bash
chmod 755 uploads/
```

### 6. Akses Aplikasi

Buka browser dan akses:
```
http://localhost/pengaduan_kampus
```

## 🗄️ Konfigurasi Database

### Kredensial Default

| Role | Username | Password |
|------|----------|----------|
| Admin | admin | admin123 |
| Mahasiswa | mahasiswa | mhs123 |

> ⚠️ **Penting:** Segera ganti password default setelah instalasi pertama!

## 📊 Struktur Database

### Tabel Utama

#### `users`
- `id_user` (Primary Key)
- `username`
- `password` (hashed)
- `nama_lengkap`
- `role` (mahasiswa/admin/teknisi)
- `nim` (khusus mahasiswa)

#### `laporan`
- `id_laporan` (Primary Key)
- `user_id` (Foreign Key -> users)
- `lokasi_id` (Foreign Key -> lokasi)
- `kategori_id` (Foreign Key -> kategori)
- `deskripsi`
- `foto_bukti`
- `status` (Pending/Sedang Dikerjakan/Selesai/Ditolak)
- `tgl_lapor`

#### `kategori`
- `id_kategori` (Primary Key)
- `nama_kategori`

Kategori yang tersedia:
- Kelistrikan
- Air/Pipa
- Proyektor/LCD
- AC
- Internet/Wifi

#### `lokasi`
- `id_lokasi` (Primary Key)
- `nama_gedung`
- `lantai`
- `nama_ruangan`

#### `riwayat_status`
- `id_log` (Primary Key)
- `laporan_id` (Foreign Key -> laporan)
- `status_lama`
- `status_baru`
- `waktu_perubahan`

### Stored Procedure

#### `sp_UpdateStatusLaporan`
```sql
CALL sp_UpdateStatusLaporan(id_laporan, status_baru);
```
Mengupdate status laporan dengan parameter yang diberikan.

### Trigger

#### `tr_LogPerubahanStatus`
Otomatis mencatat setiap perubahan status laporan ke tabel `riwayat_status`.

## 💻 Penggunaan

### Login
1. Akses halaman login
2. Masukkan username dan password
3. Sistem akan mengarahkan ke dashboard sesuai role

### Mahasiswa - Membuat Laporan
1. Login sebagai mahasiswa
2. Klik tombol "Buat Laporan Baru"
3. Isi formulir:
   - Pilih lokasi (Gedung, Lantai, Ruangan)
   - Pilih kategori kerusakan
   - Tulis deskripsi detail
   - Upload foto bukti
4. Klik "Submit"

### Admin - Mengelola Laporan
1. Login sebagai admin
2. Lihat daftar semua laporan di dashboard
3. Klik tombol "Update Status" pada laporan
4. Pilih status baru:
   - **Pending**: Laporan baru masuk
   - **Sedang Dikerjakan**: Dalam proses perbaikan
   - **Selesai**: Perbaikan selesai
   - **Ditolak**: Laporan ditolak dengan alasan
5. Konfirmasi perubahan

### Admin - Manajemen User
1. Akses menu "Kelola User"
2. Tambah user baru dengan form yang tersedia
3. Edit atau hapus user yang sudah ada
4. Atur role sesuai kebutuhan

## 👤 Role Pengguna

### Mahasiswa
- Membuat laporan pengaduan
- Melihat status laporan sendiri
- Update profil
- Upload foto bukti

### Admin
- Akses penuh ke semua laporan
- Update status laporan
- Manajemen user (CRUD)
- Lihat statistik dan dashboard analytics
- Export data laporan

### Teknisi (Opsional)
- Melihat laporan yang ditugaskan
- Update progress pekerjaan
- Upload foto setelah perbaikan

## 📸 Screenshot

### Dashboard Mahasiswa
![Dashboard Mahasiswa](screenshots/dashboard-mahasiswa.png)

### Form Laporan
![Form Laporan](screenshots/form-laporan.png)

### Dashboard Admin
![Dashboard Admin](screenshots/dashboard-admin.png)

### Kelola User
![Kelola User](screenshots/kelola-user.png)

> *Note: Tambahkan folder `screenshots/` dengan gambar-gambar screenshot aplikasi*

## 🔒 Keamanan

- ✅ Password di-hash menggunakan `password_hash()` PHP
- ✅ Prepared Statements untuk mencegah SQL Injection
- ✅ Session management untuk autentikasi
- ✅ Validasi input di sisi server
- ✅ Upload file dengan validasi tipe dan ukuran
- ✅ Protection terhadap XSS attacks

## 📁 Struktur Folder

```
pengaduan_kampus/
├── css/                    # Bootstrap CSS files
├── js/                     # Bootstrap JS files
├── img/                    # Gambar dan logo aplikasi
├── uploads/                # Folder untuk foto bukti laporan
├── database/               # SQL dump dan dokumentasi database
│   └── db_pengaduan_kampus.sql
├── auth.php               # Middleware autentikasi
├── koneksi.php            # Konfigurasi database
├── login.php              # Halaman login
├── logout.php             # Proses logout
├── index.php              # Landing page
├── dashboard_mahasiswa.php # Dashboard mahasiswa
├── dashboard_admin.php    # Dashboard admin
├── tambah_laporan.php     # Form buat laporan
├── proses_laporan.php     # Proses submit laporan
├── update_status.php      # Update status laporan
├── kelola_user.php        # Halaman manajemen user
├── tambah_user.php        # Form tambah user
├── edit_user.php          # Form edit user
├── hapus_user.php         # Proses hapus user
├── form_update.php        # Form update status
└── README.md              # Dokumentasi
```

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan ikuti langkah berikut:

1. Fork repository ini
2. Buat branch fitur baru (`git checkout -b feature/AmazingFeature`)
3. Commit perubahan (`git commit -m 'Add some AmazingFeature'`)
4. Push ke branch (`git push origin feature/AmazingFeature`)
5. Buat Pull Request

### Guidelines Kontribusi
- Ikuti coding standards PHP PSR-12
- Tulis komentar yang jelas
- Update dokumentasi jika diperlukan
- Test fitur sebelum submit PR

## 🐛 Bug Report

Jika menemukan bug, silakan buat issue baru dengan:
- Deskripsi bug yang jelas
- Langkah-langkah untuk reproduce
- Screenshot (jika diperlukan)
- Environment (OS, PHP version, MySQL version)

## 📝 TODO / Roadmap

- [ ] Implementasi notifikasi real-time
- [ ] Export laporan ke PDF/Excel
- [ ] Role teknisi dengan task assignment
- [ ] Mobile app (PWA)
- [ ] Email notification
- [ ] Multi-language support
- [ ] Dark mode
- [ ] API REST untuk integrasi

## 📄 Lisensi

Distributed under the MIT License. See `LICENSE` for more information.

## 👨‍💻 Author

**Your Name**
- GitHub: [@yourusername](https://github.com/yourusername)
- Email: your.email@example.com

## 🙏 Acknowledgments

- [Bootstrap](https://getbootstrap.com/) - Framework CSS
- [Bootstrap Icons](https://icons.getbootstrap.com/) - Icon library
- [PHP](https://www.php.net/) - Backend language
- [MySQL](https://www.mysql.com/) - Database management

---

<p align="center">Made with ❤️ for better campus facility management</p>
<p align="center">
  <img src="https://img.shields.io/badge/Made%20with-PHP-777BB4?style=for-the-badge&logo=php">
  <img src="https://img.shields.io/badge/Database-MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white">
  <img src="https://img.shields.io/badge/Frontend-Bootstrap-7952B3?style=for-the-badge&logo=bootstrap">
</p>
