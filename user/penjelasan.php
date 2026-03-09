<?php
include '../config/database.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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
    <title>Penjelasan Metode | Sistem Pakar Fuzzy</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es6/tex-mml-chtml.js"></script>

    <style>
        :root {
            --bg-color: #F3F4F4;
            --primary-color: #853953;
            --secondary-bg: #fdf2f5;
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

        /* Card & Content */
        .card-explanation {
            border: none;
            border-radius: 24px;
            background: white;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.02);
            padding: 35px;
            margin-bottom: 30px;
        }

        .step-badge {
            background: var(--primary-color);
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
        }

        .rumus-box {
            background: var(--secondary-bg);
            border-left: 5px solid var(--primary-color);
            padding: 25px;
            border-radius: 0 15px 15px 0;
            margin: 20px 0;
            font-size: 1.1rem;
        }

        /* Flow UI */
        .flow-item {
            background: white;
            border: 2px solid var(--primary-color);
            padding: 15px;
            border-radius: 15px;
            width: 100%;
            max-width: 300px;
            text-align: center;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }

        .flow-line {
            width: 2px;
            height: 30px;
            background: var(--primary-color);
            margin: 0 auto;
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
            <a href="perhitungan.php" class="nav-link"><i class="bi bi-clipboard-plus"></i> Diagnosa Baru</a>
            <a href="riwayat.php" class="nav-link"><i class="bi bi-clock-history"></i> Riwayat</a>
            <a href="rule.php" class="nav-link"><i class="bi bi-diagram-3"></i> Basis Aturan</a>
            <a href="penjelasan.php" class="nav-link active"><i class="bi bi-info-circle"></i> Penjelasan</a>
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

    <div class="main-content">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12">
                    <span class="badge px-3 py-2 mb-2"
                        style="background: var(--secondary-bg); color: var(--primary-color);">Metodologi
                        Penelitian</span>
                    <h2 class="fw-bold">Logika Fuzzy Mamdani</h2>
                    <p class="text-muted">Dokumentasi teknis proses pengambilan keputusan pada sistem.</p>
                </div>
            </div>

            <div class="card-explanation">
                <h4 class="fw-bold mb-3"><i class="bi bi-lightbulb text-warning me-2"></i> Konsep Dasar</h4>
                <p>Sistem ini mengadopsi metode <strong>Mamdani</strong> (Max-Min) untuk menganalisis perilaku belanja.
                    Berbeda dengan logika tegas (Ya/Tidak), Fuzzy memungkinkan adanya nilai di antara keduanya, yang
                    sangat representatif untuk perilaku manusia.</p>
            </div>

            <!-- Fuzzifikasi -->
            <div class="card-explanation">
                <h4 class="fw-bold mb-4"><span class="step-badge">1</span> Fuzzifikasi</h4>
                <p>Mengonversi input numerik \( (x) \) ke dalam derajat keanggotaan menggunakan fungsi segitiga:</p>
                <div class="rumus-box">
                    \[ \mu(x) = \begin{cases}
                    0, & x < a \\ \frac{x-a}{b-a}, & a \leq x \leq b \\ \frac{c-x}{c-b}, & b \leq x \leq c \\ 0, & x> c
                        \end{cases} \]
                </div>
                <p class="small text-muted">Parameter \( a, b, c \) adalah batas bawah, puncak, dan batas atas dari
                    himpunan fuzzy.</p>
            </div>

            <!-- Inferensi -->
            <div class="card-explanation">
                <h4 class="fw-bold mb-4"><span class="step-badge">2</span> Inferensi (Aturan Logika)</h4>
                <p>Sistem mengevaluasi sekumpulan aturan <i>Rule Base</i>. Karena menggunakan operator
                    <strong>AND</strong>, fungsi implikasi yang digunakan adalah <strong>MIN</strong>:
                </p>
                <div class="rumus-box text-center">
                    \[ \alpha\text{-predikat}_k = \min(\mu_{A1}(x), \mu_{A2}(x), ..., \mu_{An}(x)) \]
                </div>
                <p class="mt-3">Hasil dari setiap aturan kemudian dikomposisikan menggunakan operator
                    <strong>MAX</strong>:
                </p>
                <div class="rumus-box text-center">
                    \[ \mu_{sf}(z) = \max(\mu_{sf1}(z), \mu_{sf2}(z), ..., \mu_{sfn}(z)) \]
                </div>
            </div>

            <!-- Defuzzifikasi -->
            <div class="card-explanation">
                <h4 class="fw-bold mb-4"><span class="step-badge">3</span> Defuzzifikasi (Centroid)</h4>
                <p>Tahap terakhir adalah mengubah output fuzzy menjadi nilai riil (Crisp) menggunakan metode Titik Berat
                    (Centroid):</p>
                <div class="rumus-box text-center">
                    \[ Z = \frac{\sum_{i=1}^{n} z_i \cdot \mu(z_i)}{\sum_{i=1}^{n} \mu(z_i)} \]
                </div>
                <p>Hasil akhir \( Z \) akan menentukan kategori akhir perilaku belanja Anda secara presisi.</p>
            </div>

            <div class="card-explanation text-center">
                <h4 class="fw-bold mb-5">Visualisasi Arsitektur Sistem</h4>
                <div class="d-flex flex-column align-items-center">
                    <div class="flow-item">Input (Crisp)</div>
                    <div class="flow-line"></div>
                    <div class="flow-item">Fuzzifikasi</div>
                    <div class="flow-line"></div>
                    <div class="flow-item" style="border-style: dashed;">Inference Engine (Rule Base)</div>
                    <div class="flow-line"></div>
                    <div class="flow-item">Defuzzifikasi</div>
                    <div class="flow-line"></div>
                    <div class="flow-item bg-dark text-white border-0 shadow">Output Diagnosa</div>
                </div>
            </div>

            <footer class="text-center py-4 text-muted small">
                Expert System - Skripsi Perilaku Belanja &copy; 2026
            </footer>
        </div>
    </div>

    <script>
        window.MathJax = {
            tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']],
                displayMath: [['\\[', '\\]']]
            },
            svg: {
                fontCache: 'global'
            }
        };
    </script>

    <script src="https://polyfill.io/v3/polyfill.min.js?features=es6"></script>

    <script id="MathJax-script" src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>