<?php
include '../config/database.php';
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mulai Diagnosa | Sistem Pakar Fuzzy</title>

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

        /* Sidebar Desktop (Sama dengan dashboard) */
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

        /* Form Styling */
        .card-form {
            border: none;
            border-radius: 24px;
            background: white;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.02);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #4b5563;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(133, 57, 83, 0.1);
        }

        .input-group-text {
            background: white;
            border-radius: 12px;
            border: 2px solid #e5e7eb;
            border-right: none;
        }

        .input-group .form-control {
            border-left: none;
        }

        .btn-hitung {
            background: var(--primary-color);
            color: white;
            padding: 15px;
            border-radius: 15px;
            font-weight: 700;
            border: none;
            transition: 0.3s;
            width: 100%;
            margin-top: 20px;
        }

        .btn-hitung:hover {
            background: #6d2e44;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(133, 57, 83, 0.3);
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
            <a href="dashboard.php" class="nav-link"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="perhitungan.php" class="nav-link active"><i class="bi bi-clipboard-plus"></i>Diagnosa Baru</a>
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
            <h5 class="offcanvas-title fw-bold" style="color: var(--primary-color);">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <a href="dashboard.php" class="nav-link"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a>
            <a href="perhitungan.php" class="nav-link active"><i class="bi bi-clipboard-plus"></i> Diagnosa Baru</a>
            <a href="riwayat.php" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat</a>
            <a href="penjelasan.php" class="nav-link"><i class="bi bi-info-circle"></i> Penjelasan</a>
            <a href="profil.php" class="nav-link"><i class="bi bi-person"></i> Profil</a>
        </div>
    </div>

    <div class="main-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-xl-8">

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div>
                            <h2 class="fw-bold mb-1">Mulai Diagnosa</h2>
                            <p class="text-muted">Masukkan Parameter</p>
                        </div>
                    </div>

                    <div class="card card-form p-4 p-md-5">
                        <form action="../proses/perhitungan_proses.php" method="POST">
                            <div class="alert alert-info border-0 rounded-4 mb-4 small">
                                <i class="bi bi-info-circle-fill me-2"></i> Masukkan angka antara <strong>1 sampai
                                    100</strong> berdasarkan kondisi yang Anda rasakan.
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label">Frekuensi Belanja</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-bag-check"></i></span>
                                        <input type="number" name="frekuensi" class="form-control" placeholder="0 - 100"
                                            min="1" max="100" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Jumlah Pembelian</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-cart-plus"></i></span>
                                        <input type="number" name="pembelian" class="form-control" placeholder="0 - 100"
                                            min="1" max="100" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Total Pengeluaran</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-wallet2"></i></span>
                                        <input type="number" name="pengeluaran" class="form-control"
                                            placeholder="0 - 100" min="1" max="100" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Sifat Impulsif</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-lightning-charge"></i></span>
                                        <input type="number" name="impulsif" class="form-control" placeholder="0 - 100"
                                            min="1" max="100" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Faktor Psikologis</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-brain"></i></span>
                                        <input type="number" name="psikologis" class="form-control"
                                            placeholder="0 - 100" min="1" max="100" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Faktor Sosial</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-people"></i></span>
                                        <input type="number" name="sosial" class="form-control" placeholder="0 - 100"
                                            min="1" max="100" required>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center mt-4">
                                <button type="submit" name="hitung" class="btn-hitung">
                                    <i class="bi bi-cpu me-2"></i> Proses Perhitungan Fuzzy
                                </button>
                                <p class="text-muted small mt-3 italic text-center">
                                    Sistem akan menghitung otomatis menggunakan logika Fuzzy Mamdani/Sugeno.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>