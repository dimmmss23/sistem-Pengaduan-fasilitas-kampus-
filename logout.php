<?php
session_start();

// Hapus semua data session
session_unset();
session_destroy();

// Redirect ke halaman login
header("Location: login.php?message=" . urlencode("Anda telah berhasil logout"));
exit();
?>
