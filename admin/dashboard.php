<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi halaman admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil statistik
$total_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE role = 'user'"))['total'];
$total_tes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM perhitungan"))['total'];
$total_rules = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM rules"))['total'];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Expert System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --admin-bg: #f0f2f5;
            --admin-sidebar: #1e293b;
            /* Biru gelap/hitam agar beda dengan user */
            --primary-accent: #853953;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--admin-bg);
        }

        /* Sidebar Admin */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            background: var(--admin-sidebar);
            color: #94a3b8;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 30px;
            color: white;
            font-weight: 700;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .nav-link {
            color: #94a3b8;
            padding: 14px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: 0.3s;
            border-radius: 0;
            margin: 0;
        }

        .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.05);
        }

        .nav-link.active {
            color: white;
            background: var(--primary-accent);
            border-left: 4px solid white;
        }

        .main-content {
            margin-left: 280px;
            padding: 40px;
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border: none;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }

        .bg-user {
            background: #e0f2fe;
            color: #0ea5e9;
        }

        .bg-tes {
            background: #fef2f2;
            color: #ef4444;
        }

        .bg-rule {
            background: #f0fdf4;
            color: #22c55e;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar d-flex flex-column">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <i class="bi bi-shield-lock-fill fs-3"></i>
            <span>ADMIN PANEL</span>
        </div>
        <div class="flex-grow-1 mt-3">
            <a href="dashboard.php" class="nav-link active"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="user.php" class="nav-link"><i class="bi bi-people"></i> Manajemen User</a>
            <a href="variabel.php" class="nav-link"><i class="bi bi-sliders"></i> Data Variabel</a>
            <a href="membership.php" class="nav-link"><i class="bi bi-graph-up"></i> Himpunan Fuzzy</a>
            <a href="rules.php" class="nav-link"><i class="bi bi-diagram-3"></i> Basis Aturan</a>
            <hr class="mx-4 text-white opacity-25">
            <a href="profile.php" class="nav-link"><i class="bi bi-person-circle"></i> Profil Saya</a>
            <a href="../auth/logout.php" class="nav-link text-danger"><i class="bi bi-power"></i> Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <div class="row mb-5">
            <div class="col-12">
                <h2 class="fw-bold">Selamat Datang, Administrator</h2>
                <p class="text-muted">Pantau aktivitas sistem dan kelola parameter fuzzy di sini.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-box bg-user">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h6 class="text-muted mb-1">Total Pengguna</h6>
                    <h2 class="fw-bold m-0"><?= $total_user; ?> <small class="fs-6 fw-normal">Orang</small></h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-box bg-tes">
                        <i class="bi bi-activity"></i>
                    </div>
                    <h6 class="text-muted mb-1">Total Diagnosa</h6>
                    <h2 class="fw-bold m-0"><?= $total_tes; ?> <small class="fs-6 fw-normal">Records</small></h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-box bg-rule">
                        <i class="bi bi-gear-fill"></i>
                    </div>
                    <h6 class="text-muted mb-1">Basis Aturan</h6>
                    <h2 class="fw-bold m-0"><?= $total_rules; ?> <small class="fs-6 fw-normal">Aturan</small></h2>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-12 text-center text-muted">
                <p class="small">Sistem Pakar Diagnosa Perilaku Belanja Fuzzy Mamdani &bull; v1.0</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>