<?php
include '../config/database.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $query = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $query);
    if (mysqli_num_rows($result) === 1) {
        $data = mysqli_fetch_assoc($result);
        // Verifikasi password yang sudah di-hash
        if (password_verify($password, $data['password'])) {
            // Set Session data
            $_SESSION['user_id'] = $data['id'];
            $_SESSION['nama'] = $data['nama'];
            $_SESSION['role'] = $data['role'];
            // Arahkan sesuai role
            if ($data['role'] == 'admin') {
                header("Location: ../admin/dashboard.php");
            } else {
                header("Location: ../user/dashboard.php");
            }
            exit;
        }
    }
    // Jika gagal
    header("Location: login.php?pesan=gagal");
    exit;
}
?>