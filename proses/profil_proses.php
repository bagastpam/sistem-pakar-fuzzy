<?php
session_start();
include '../config/database.php';

// Pastikan user/admin login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

if (isset($_POST['update_profil'])) {

    $user_id = $_SESSION['user_id'];

    // Ambil input, escape untuk keamanan SQL
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $password_baru = $_POST['new_password'] ?? '';       // password baru
    $konfirmasi = $_POST['confirm_password'] ?? '';      // konfirmasi password

    // Validasi password baru jika diisi
    if (!empty($password_baru)) {
        if ($password_baru !== $konfirmasi) {
            echo "<script>
                    alert('Password dan konfirmasi tidak cocok!');
                    window.history.back();
                  </script>";
            exit;
        }
        $hashed_password = password_hash($password_baru, PASSWORD_DEFAULT);
        $query = "UPDATE users SET nama='$nama', password='$hashed_password' WHERE id='$user_id'";
    } else {
        // Update nama saja jika password kosong
        $query = "UPDATE users SET nama='$nama' WHERE id='$user_id'";
    }

    // Eksekusi query
    if (mysqli_query($conn, $query)) {
        $_SESSION['nama'] = $nama; // update session
        echo "<script>
                alert('Profil berhasil diperbarui!');
                window.location='../user/profil.php';
              </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>