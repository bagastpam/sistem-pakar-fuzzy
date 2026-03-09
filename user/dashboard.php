<?php
include '../config/database.php';
// Pastikan session_start() sudah dijalankan di database.php
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$q_stats = mysqli_query($conn, "SELECT 
    COUNT(*) as total, 
    SUM(CASE WHEN kategori = 'Berat' THEN 1 ELSE 0 END) as berat 
    FROM perhitungan WHERE user_id = '$user_id'");
$stats = mysqli_fetch_assoc($q_stats);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User | Sistem Pakar</title>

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
            overflow-x: hidden;
        }

        /* Sidebar Desktop */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: #ffffff;
            border-right: 1px solid rgba(0, 0, 0, 0.05);
            z-index: 1000;
            transition: all 0.3s;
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
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: var(--primary-color);
            color: white !important;
            box-shadow: 0 4px 12px rgba(133, 57, 83, 0.2);
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 30px;
            min-height: 100vh;
        }

        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s;
            background: white;
        }

        .card-custom:hover {
            transform: translateY(-5px);
        }

        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        /* Mobile View */
        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: -280px;
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }

        .btn-primary-custom {
            background-color: var(--primary-color);
            color: white;
            border-radius: 10px;
            padding: 10px 25px;
            border: none;
            transition: 0.3s;
        }

        .btn-primary-custom:hover {
            background-color: #6d2e44;
            color: white;
        }
    </style>
</head>

<body>

    <div class="sidebar d-none d-lg-flex flex-column">
        <div class="p-4 mb-4">
            <h4 class="fw-bold" style="color: var(--primary-color);">ExpertSystem</h4>
        </div>
        <div class="flex-grow-1 overflow-y-auto">
            <a href="dashboard.php" class="nav-link active"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="perhitungan.php" class="nav-link"><i class="bi bi-clipboard-plus"></i> Diagnosa Baru</a>
            <a href="riwayat.php" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat</a>
            <a href="rule.php" class="nav-link"><i class="bi bi-diagram-3"></i> Basis Aturan</a>
            <a href="penjelasan.php" class="nav-link"><i class="bi bi-info-circle"></i> Penjelasan</a>
            <a href="profil.php" class="nav-link"><i class="bi bi-person"></i> Profil</a>
        </div>
        <div class="p-4">
            <a href="../auth/logout.php" class="nav-link text-danger border border-danger-subtle"><i
                    class="bi bi-box-arrow-left"></i> Logout</a>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg d-lg-none bg-white shadow-sm mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#" style="color: var(--primary-color);">ExpertSystem</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbar">
        <div class="offcanvas-header border-bottom">
            <h5 class="offcanvas-title fw-bold" style="color: var(--primary-color);">Menu Navigasi</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div class="py-3">
                <a href="dashboard.php" class="nav-link active mx-3"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
                <a href="perhitungan.php" class="nav-link mx-3"><i class="bi bi-clipboard-plus"></i> Diagnosa Baru</a>
                <a href="riwayat.php" class="nav-link mx-3"><i class="bi bi-clock-history"></i> Riwayat</a>
                <a href="penjelasan.php" class="nav-link mx-3"><i class="bi bi-info-circle"></i> Penjelasan</a>
                <a href="profil.php" class="nav-link mx-3"><i class="bi bi-person"></i> Profil</a>
                <hr class="mx-4">
                <a href="../auth/logout.php" class="nav-link text-danger mx-3"><i class="bi bi-box-arrow-left"></i>
                    Logout</a>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="container-fluid">
            <div class="row mb-5">
                <div class="col-12">
                    <h2 class="fw-bold mb-1">Halo, <?= $_SESSION['nama']; ?>! 👋</h2>
                    <p class="text-muted">Inilah ringkasan aktivitas diagnosa kamu saat ini.</p>
                </div>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card card-custom p-4">
                        <div class="icon-box bg-primary-subtle text-primary">
                            <i class="bi bi-activity"></i>
                        </div>
                        <h6 class="text-muted mb-1">Total Diagnosa</h6>
                        <h2 class="fw-bold mb-0"><?= $stats['total']; ?> <small class="fs-6 fw-normal">Kali</small></h2>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card card-custom p-4">
                        <div class="icon-box" style="background-color: #ffebee; color: var(--primary-color);">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                        <h6 class="text-muted mb-1">Kategori Berat</h6>
                        <h2 class="fw-bold mb-0"><?= $stats['berat'] ?? 0; ?> <small class="fs-6 fw-normal">Kali</small>
                        </h2>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card card-custom p-4"
                        style="background: linear-gradient(135deg, var(--primary-color), #5a2638); color: white;">
                        <h5 class="fw-bold mb-3 text-white">Butuh Diagnosa Baru?</h5>
                        <p class="small opacity-75 mb-4">Gunakan algoritma Fuzzy kami untuk mengetahui status terbaru
                            perilaku belanja Anda.</p>
                        <a href="perhitungan.php" class="btn btn-light w-100 fw-bold"
                            style="color: var(--primary-color); border-radius: 10px;">
                            Mulai Sekarang <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card card-custom p-4">
                        <h5 class="fw-bold mb-4">Informasi Penggunaan</h5>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 bg-light border-start border-4"
                                    style="border-color: var(--primary-color) !important;">
                                    <h6 class="fw-bold mb-1">Diagnosa Rutin</h6>
                                    <p class="small text-muted mb-0">Disarankan melakukan pengecekan setiap minggu untuk
                                        data akurat.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 bg-light">
                                    <h6 class="fw-bold mb-1">Menu Riwayat</h6>
                                    <p class="small text-muted mb-0">Lihat perkembangan diagnosa Anda pada menu riwayat
                                        di samping.</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="p-3 rounded-4 bg-light">
                                    <h6 class="fw-bold mb-1">Bantuan</h6>
                                    <p class="small text-muted mb-0">Baca menu penjelasan untuk memahami cara kerja
                                        sistem pakar ini.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>