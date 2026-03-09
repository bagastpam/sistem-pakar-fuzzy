<?php
include '../config/database.php';

if (isset($_POST['tambah'])) {
    $text = mysqli_real_escape_string($conn, $_POST['rule_text']);
    $hasil = $_POST['hasil']; // Sesuai nama kolom 'hasi' di DB kamu
    $query = "INSERT INTO rules (rule_text, hasil) VALUES ('$text', '$hasil')";
    if (mysqli_query($conn, $query)) {
        header("Location: ../admin/rules.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>