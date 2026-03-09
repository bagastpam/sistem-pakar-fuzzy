<?php
session_start();

$host = "127.0.0.1";
$user = "root";
$pass = "";
$db = "sistem_pakar_fuzzy";
$port = 3000;

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8");
?>