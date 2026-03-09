<?php
include '../config/database.php';

// 1. Pastikan session dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Cek apakah yang menghapus benar-benar Admin
// Jika session role kosong atau bukan admin, maka ditolak
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Akses Ditolak: Anda tidak memiliki izin untuk menghapus data.");
}

// 3. Ambil parameter dari URL
$tabel = $_GET['tabel'];
$id = $_GET['id'];

// 4. Validasi nama tabel untuk mencegah SQL Injection
$allowed_tables = ['variabel', 'membership', 'rules', 'users'];
if (!in_array($tabel, $allowed_tables)) {
    die("Akses Ditolak: Tabel tidak valid.");
}

// 5. Eksekusi Penghapusan
$query = "DELETE FROM $tabel WHERE id = '$id'";
$hapus = mysqli_query($conn, $query);

if ($hapus) {
    // Redirect kembali ke halaman pengirim berdasarkan nama tabel
    if ($tabel == 'variabel') {
        header("Location: ../admin/variabel.php?pesan=hapus_berhasil");
    } elseif ($tabel == 'membership') {
        header("Location: ../admin/membership.php?pesan=hapus_berhasil");
    } elseif ($tabel == 'rules') {
        header("Location: ../admin/rules.php?pesan=hapus_berhasil");
    } else {
        header("Location: ../admin/dashboard.php");
    }
} else {
    // Jika gagal (biasanya karena Foreign Key)
    echo "Gagal menghapus data. Kemungkinan data ini masih terhubung dengan tabel lain.<br>";
    echo "Error: " . mysqli_error($conn);
}
?>