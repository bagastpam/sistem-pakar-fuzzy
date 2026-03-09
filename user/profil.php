<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'"));
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Sistem Pakar Fuzzy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --bg-color: #F3F4F4;
            --primary-color: #853953;
            --text-dark: #2d3436;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-dark);
        }

        /* Sidebar (Consistency) */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #ffffff;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            z-index: 1000;
        }

        .nav-link {
            color: #636e72;
            padding: 12px 20px;
            border-radius: 10px;
            margin: 5px 15px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.3s;
            text-decoration: none;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: var(--primary-color);
            color: white !important;
        }

        .main-content {
            margin-left: 280px;
            padding: 30px;
        }

        /* Profile Card */
        .card-profile {
            border: none;
            border-radius: 24px;
            background: white;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.02);
            padding: 40px;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            background: #fdf2f5;
            color: var(--primary-color);
            border-radius: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin: 0 auto 25px;
            border: 4px solid white;
            box-shadow: 0 10px 20px rgba(133, 57, 83, 0.1);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #636e72;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #f1f1f1;
            background-color: #fafafa;
        }

        .form-control:focus {
            background-color: white;
            border-color: var(--primary-color);
            box-shadow: none;
        }

        .btn-save {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-save:hover {
            background-color: #6d2e44;
            transform: translateY(-2px);
        }

        .danger-zone {
            margin-top: 40px;
            padding-top: 25px;
            border-top: 1px dashed #eee;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: -280px;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar d-none d-lg-flex flex-column">
        <div class="p-4 mb-4">
            <h4 class="fw-bold" style="color: var(--primary-color);">ExpertSystem</h4>
        </div>
        <div class="flex-grow-1 overflow-y-auto">
            <a href="dashboard.php" class="nav-link "><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="perhitungan.php" class="nav-link"><i class="bi bi-clipboard-plus"></i> Diagnosa Baru</a>
            <a href="riwayat.php" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat</a>
            <a href="rule.php" class="nav-link"><i class="bi bi-diagram-3"></i> Basis Aturan</a>
            <a href="penjelasan.php" class="nav-link"><i class="bi bi-info-circle"></i> Penjelasan</a>
            <a href="profil.php" class="nav-link active"><i class="bi bi-person"></i> Profil</a>
        </div>
        <div class="p-4">
            <a href="../auth/logout.php" class="nav-link text-danger border border-danger-subtle"><i
                    class="bi bi-box-arrow-left"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-8 col-xl-6">

                    <div class="mb-4">
                        <h2 class="fw-bold">Pengaturan Profil</h2>
                        <p class="text-muted">Kelola informasi data diri dan keamanan akun.</p>
                    </div>

                    <div class="card card-profile">
                        <div class="profile-avatar text-uppercase">
                            <?= substr($user['nama'], 0, 1); ?>
                        </div>

                        <form action="../proses/profil_proses.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control"
                                    value="<?= htmlspecialchars($user['nama']); ?>" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control"
                                    value="<?= htmlspecialchars($user['username']); ?>" readonly>
                                <div class="form-text mt-1" style="font-size: 0.75rem;"><i
                                        class="bi bi-lock me-1"></i>Username bersifat permanen.</div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="password" class="form-control"
                                    placeholder="Biarkan kosong jika tidak ingin mengubah">
                            </div>

                            <button type="submit" name="update_profil" class="btn btn-save w-100">
                                <i class="bi bi-check-circle me-2"></i> Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <footer class="text-center py-4 text-muted small mt-4">
                Sistem Fuzzy Perilaku Belanja &copy; <?= date('Y'); ?>
            </footer>
        </div>
    </div>

    <div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3 text-danger">
                        <i class="bi bi-exclamation-triangle-fill" style="font-size: 3rem;"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Hapus Akun Anda?</h5>
                    <p class="text-muted mb-4">Tindakan ini tidak bisa dibatalkan. Semua data diagnosa Anda akan hilang
                        selamanya.</p>

                    <form action="../proses/hapus.php" method="POST">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-light w-100 rounded-3 py-2"
                                data-bs-dismiss="modal">Batalkan</button>
                            <button type="submit" name="confirm_delete" class="btn btn-danger w-100 rounded-3 py-2">Ya,
                                Hapus Akun</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>