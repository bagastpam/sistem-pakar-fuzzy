<?php
include '../config/database.php';

// Pastikan hanya admin yang bisa akses proses ini
if ($_SESSION['role'] !== 'admin') {
    exit("Akses Ditolak");
}

if (isset($_POST['tambah'])) {
    $nama_var = mysqli_real_escape_string($conn, $_POST['nama_variabel']);
    $ket = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $query = "INSERT INTO variabel (nama_variabel, keterangan) VALUES ('$nama_var', '$ket')";

    if (mysqli_query($conn, $query)) {
        header("Location: ../admin/variabel.php?status=sukses");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}