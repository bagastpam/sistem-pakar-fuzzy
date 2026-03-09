<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role'])) {
    header("Location: ../auth/login.php");
    exit;
}

// Ambil data rules dari database
$query = mysqli_query($conn, "SELECT * FROM rules ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basis Aturan | Expert System</title>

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

        /* Sidebar Style */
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

        /* Rule Card Styling */
        .rule-card {
            background: white;
            border: none;
            border-radius: 15px;
            margin-bottom: 12px;
            border-left: 4px solid #dfe6e9;
            transition: 0.2s;
        }

        .rule-card:hover {
            border-left-color: var(--primary-color);
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .badge-if {
            background: #e3f2fd;
            color: #0d6efd;
            font-weight: 700;
            font-size: 0.7rem;
            padding: 4px 8px;
            border-radius: 5px;
        }

        .badge-then {
            background: #fdf2f5;
            color: var(--primary-color);
            font-weight: 700;
            font-size: 0.7rem;
            padding: 4px 8px;
            border-radius: 5px;
        }

        .rule-text {
            font-size: 0.9rem;
            color: #4b5563;
        }

        .rule-id {
            min-width: 40px;
            font-weight: 700;
            color: #b2bec3;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                margin-left: -280px;
            }

            .main-content {
                margin-left: 0;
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
            <a href="rule.php" class="nav-link active"><i class="bi bi-diagram-3"></i> Basis Aturan</a>
            <a href="penjelasan.php" class="nav-link"><i class="bi bi-info-circle"></i> Penjelasan</a>
            <a href="profil.php" class="nav-link"><i class="bi bi-person"></i> Profil</a>
        </div>
        <div class="p-4">
            <a href="../auth/logout.php" class="nav-link text-danger border border-danger-subtle"><i
                    class="bi bi-box-arrow-left"></i> Logout</a>
        </div>
    </div>

    <div class="main-content">
        <div class="container-fluid">

            <div class="row mb-4 align-items-center">
                <div class="col-md-6">
                    <h2 class="fw-bold mb-1">Basis Aturan (Rules)</h2>
                    <p class="text-muted small">Logika IF-THEN yang digunakan dalam proses diagnosa.</p>
                </div>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <div class="col-md-6 text-md-end">
                        <a href="tambah_rule.php" class="btn text-white"
                            style="background-color: var(--primary-color); border-radius: 10px;">
                            <i class="bi bi-plus-lg me-2"></i> Tambah Aturan
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="row">
                <div class="col-lg-12">
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($query) > 0):
                        while ($row = mysqli_fetch_assoc($query)):
                            ?>
                            <div class="card rule-card">
                                <div class="card-body p-3 d-flex align-items-center">
                                    <div class="rule-id">R<?= $no++; ?></div>
                                    <div class="rule-text flex-grow-1">
                                        <span class="badge-if me-2">IF</span>
                                        <span><?= $row['rule_text']; ?></span>
                                        <span class="badge-then mx-2">THEN</span>
                                        <span class="fw-bold text-dark"><?= $row['hasil']; ?></span>
                                    </div>
                                    <?php if ($_SESSION['role'] === 'admin'): ?>
                                        <div class="ms-3">
                                            <a href="edit_rule.php?id=<?= $row['id']; ?>" class="btn btn-sm text-warning"><i
                                                    class="bi bi-pencil"></i></a>
                                            <a href="../proses/hapus_rule.php?id=<?= $row['id']; ?>" class="btn btn-sm text-danger"
                                                onclick="return confirm('Hapus aturan ini?')"><i class="bi bi-trash"></i></a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; else: ?>
                        <div class="text-center py-5">
                            <i class="bi bi-journal-x display-1 text-muted"></i>
                            <p class="mt-3 text-muted">Belum ada aturan yang dikonfigurasi.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <footer class="text-center py-4 text-muted small mt-4">
                Expert System - Skripsi Perilaku Belanja &copy; 2026
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>