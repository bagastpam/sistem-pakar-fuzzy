<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Cek keamanan: Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

// 2. Cek apakah ada ID yang dikirim
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $user_id = $_SESSION['user_id'];

    // 3. Verifikasi kepemilikan data (Keamanan Tambahan)
    // Pastikan ID perhitungan tersebut benar-benar milik user yang sedang login
    $check_owner = mysqli_query($conn, "SELECT id FROM perhitungan WHERE id = '$id' AND user_id = '$user_id'");

    if (mysqli_num_rows($check_owner) > 0) {
        // A. Hapus detail hasil terlebih dahulu (Foreign Key)
        // Jika tabel hasil_detail kamu menggunakan ON DELETE CASCADE di database, 
        // bagian ini bisa dilewati. Tapi untuk keamanan kode, lebih baik dihapus manual.
        mysqli_query($conn, "DELETE FROM hasil_detail WHERE perhitungan_id = '$id'");

        // B. Hapus data utama perhitungan
        $query_hapus = "DELETE FROM perhitungan WHERE id = '$id' AND user_id = '$user_id'";

        if (mysqli_query($conn, $query_hapus)) {
            // Berhasil: Alihkan kembali ke riwayat dengan pesan sukses
            header("Location: ../user/riwayat.php?pesan=hapus_berhasil");
            exit;
        } else {
            // Gagal di level query database
            header("Location: ../user/riwayat.php?pesan=gagal_hapus");
            exit;
        }
    } else {
        // Jika user mencoba menghapus ID yang bukan miliknya (melalui manipulasi URL)
        header("Location: ../user/riwayat.php?pesan=akses_ditolak");
        exit;
    }
} else {
    // Jika file diakses langsung tanpa parameter ID
    header("Location: ../user/riwayat.php");
    exit;
}
?>