<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'user') {
    header("Location: ../auth/login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: riwayat.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$user_id = $_SESSION['user_id'];

// Ambil data perhitungan (Pastikan milik user yang login)
$q_perhitungan = mysqli_query($conn, "SELECT * FROM perhitungan WHERE id = '$id' AND user_id = '$user_id'");
$data = mysqli_fetch_assoc($q_perhitungan);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='riwayat.php';</script>";
    exit;
}

// Ambil rincian fuzzy
$q_detail = mysqli_query($conn, "SELECT * FROM hasil_detail WHERE perhitungan_id = '$id'");

// Logika warna kategori
$kat = strtolower($data['kategori']);
$theme_color = "#2e7d32"; // Hijau (Ringan)
if ($kat == 'berat')
    $theme_color = "#c62828"; // Merah
elseif ($kat == 'sedang')
    $theme_color = "#ef6c00"; // Oranye
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan Diagnosa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
            color: #2d3436;
            padding: 40px 20px;
        }

        .container-detail {
            max-width: 850px;
            margin: 0 auto;
        }

        .btn-back {
            text-decoration: none;
            color: #636e72;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back:hover {
            color: #853953;
        }

        .card-report {
            background: white;
            border-radius: 24px;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
            overflow: hidden;
            margin-top: 20px;
        }

        .report-header {
            background:
                <?= $theme_color; ?>
            ;
            color: white;
            padding: 40px;
            text-align: center;
        }

        .report-body {
            padding: 40px;
        }

        .score-circle {
            width: 120px;
            height: 120px;
            border: 5px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px;
        }

        .table-fuzzy thead th {
            background-color: #f8f9fa;
            border-top: none;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #8e8e8e;
        }

        .table-fuzzy td {
            padding: 15px;
            vertical-align: middle;
        }

        .section-title {
            font-weight: 700;
            color: #2d3436;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        @media print {
            .no-print {
                display: none;
            }

            body {
                padding: 0;
                background: white;
            }

            .card-report {
                box-shadow: none;
                border: 1px solid #eee;
            }
        }
    </style>
</head>

<body>

    <div class="container-detail">
        <div class="d-flex justify-content-between align-items-center no-print px-2">
            <div>
                <a href="riwayat.php" class="btn-back"><i class="bi bi-arrow-left"></i> Kembali ke Riwayat</a>
                <span class="mx-2 text-muted">|</span>
                <a href="dashboard.php" class="btn-back">Dashboard</a>
            </div>
            <button onclick="window.print()" class="btn btn-sm btn-light border">
                <i class="bi bi-printer me-2"></i>Cetak PDF
            </button>
        </div>

        <div class="card-report">
            <div class="report-header">
                <div class="score-circle">
                    <span class="small opacity-75">SKOR</span>
                    <h2 class="fw-bold m-0"><?= number_format($data['nilai_akhir'], 1); ?></h2>
                </div>
                <h3 class="fw-bold text-uppercase mb-1"><?= $data['kategori']; ?></h3>
                <p class="mb-0 opacity-75">Hasil Diagnosa Perilaku Belanja</p>
            </div>

            <div class="report-body">
                <div class="row mb-5 text-center">
                    <div class="col-6 border-end">
                        <p class="text-muted small mb-1">ID PERHITUNGAN</p>
                        <h6 class="fw-bold">#FL-<?= str_pad($data['id'], 4, '0', STR_PAD_LEFT); ?></h6>
                    </div>
                    <div class="col-6">
                        <p class="text-muted small mb-1">TANGGAL PERIKSA</p>
                        <h6 class="fw-bold"><?= date('d F Y, H:i', strtotime($data['created_at'])); ?></h6>
                    </div>
                </div>

                <h5 class="section-title">
                    <i class="bi bi-diagram-3" style="color: <?= $theme_color; ?>;"></i>
                    Rincian Fuzzifikasi
                </h5>
                <p class="text-muted small mb-4">Proses perubahan nilai input menjadi derajat keanggotaan (nilai fuzzy)
                    menggunakan fungsi keanggotaan yang telah ditetapkan.</p>


                <div class="table-responsive">
                    <table class="table table-fuzzy">
                        <thead>
                            <tr>
                                <th>Nama Variabel</th>
                                <th class="text-center">Nilai Input</th>
                                <th class="text-end">Derajat Keanggotaan (μ)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($det = mysqli_fetch_assoc($q_detail)): ?>
                                <tr>
                                    <td class="fw-bold"><?= htmlspecialchars($det['variabel']); ?></td>
                                    <td class="text-center">
                                        <span
                                            class="badge bg-light text-dark border px-3 py-2"><?= $det['nilai_input']; ?></span>
                                    </td>
                                    <td class="text-end text-primary fw-bold">
                                        <?= number_format($det['nilai_fuzzy'], 4); ?>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-5 p-4 rounded-4" style="background-color: #fcfcfc; border: 1px solid #f1f1f1;">
                    <h6 class="fw-bold"><i class="bi bi-info-circle me-2 text-primary"></i>Catatan Sistem:</h6>
                    <p class="text-muted small mb-0">
                        Hasil ini diperoleh menggunakan metode <b>Mamdani</b> dengan teknik defuzzifikasi
                        <b>Centroid</b>.
                        Data ini bersifat sebagai pendukung keputusan untuk menganalisis kecenderungan perilaku belanja
                        Anda.
                    </p>
                </div>
            </div>
        </div>

        <p class="text-center text-muted small mt-4 no-print">
            &copy; <?= date('Y'); ?> Sistem Pakar Fuzzy Logic - Semua data tersimpan secara aman.
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>