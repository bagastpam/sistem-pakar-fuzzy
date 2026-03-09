<?php
include '../config/database.php';

if (isset($_POST['simpan'])) {
    $v_id = $_POST['variabel_id'];
    $kat = mysqli_real_escape_string($conn, $_POST['nama_himpunan']); // Masuk ke kolom 'kategori'
    $b_bwh = $_POST['bawah'];  // Masuk ke kolom 'batas_bawah'
    $b_tgh = $_POST['tengah']; // Masuk ke kolom 'batas_tengah'
    $b_ats = $_POST['atas'];   // Masuk ke kolom 'batas_atas'

    // SESUAIKAN DENGAN KOLOM DB KAMU:
    $query = "INSERT INTO membership (variabel_id, kategori, batas_bawah, batas_tengah, batas_atas) 
              VALUES ('$v_id', '$kat', '$b_bwh', '$b_tgh', '$b_ats')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data Membership Berhasil Disimpan!'); window.location='../admin/membership.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>