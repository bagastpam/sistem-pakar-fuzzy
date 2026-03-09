<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi: Hanya admin yang bisa menambah user lewat proses ini
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak.");
}

if (isset($_POST['tambah'])) {
    // Ambil data dan bersihkan dari karakter aneh (security)
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $role = 'user'; // Secara default role adalah user

    // 1. Cek apakah username sudah ada di database
    $cek_user = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Username sudah digunakan! Gunakan nama lain.'); window.location='../admin/user.php';</script>";
        exit;
    }

    // 2. Hash Password (Keamanan Standar)
    $password_aman = password_hash($password, PASSWORD_BCRYPT);

    // 3. Insert ke database
    $query = "INSERT INTO users (username, password, role) VALUES ('$username', '$password_aman', '$role')";
    $simpan = mysqli_query($conn, $query);

    if ($simpan) {
        header("Location: ../admin/user.php?pesan=tambah_berhasil");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    header("Location: ../admin/user.php");
}
?>