<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$query = mysqli_query($conn, "SELECT * FROM variabel ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Variabel | Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --admin-sidebar: #1e293b;
            --primary-accent: #853953;
            --bg-body: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-body);
        }

        /* Sidebar Admin */
        .sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            background: var(--admin-sidebar);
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

        /* Card Custom */
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        }

        .btn-add {
            background: var(--primary-accent);
            color: white;
            border-radius: 10px;
            padding: 12px 20px;
            border: none;
            font-weight: 600;
        }

        .btn-add:hover {
            background: #6e2f45;
            color: white;
            transform: translateY(-2px);
            transition: 0.3s;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #e2e8f0;
            background: #fcfcfc;
        }

        .form-control:focus {
            border-color: var(--primary-accent);
            box-shadow: none;
            background: white;
        }

        table thead {
            background: #f1f5f9;
        }

        table th {
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            font-size: 0.75rem;
            border: none;
            padding: 15px;
        }

        .id-badge {
            background: #f1f5f9;
            color: #64748b;
            padding: 4px 8px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.8rem;
        }
    </style>
</head>

<body>

    <div class="sidebar d-flex flex-column">
        <div class="sidebar-brand d-flex align-items-center gap-2">
            <i class="bi bi-shield-lock-fill fs-3 text-white"></i>
            <span>ADMIN PANEL</span>
        </div>
        <div class="flex-grow-1 mt-3">
            <a href="dashboard.php" class="nav-link"><i class="bi bi-speedometer2"></i> Dashboard</a>
            <a href="user.php" class="nav-link"><i class="bi bi-people"></i> Manajemen User</a>
            <a href="variabel.php" class="nav-link active"><i class="bi bi-sliders"></i> Data Variabel</a>
            <a href="membership.php" class="nav-link"><i class="bi bi-graph-up"></i> Himpunan Fuzzy</a>
            <a href="rules.php" class="nav-link"><i class="bi bi-diagram-3"></i> Basis Aturan</a>
            <hr class="mx-4 text-white opacity-25">
            <a href="profile.php" class="nav-link"><i class="bi bi-person-circle"></i> Profil Saya</a>
            <a href="../auth/logout.php" class="nav-link text-danger"><i class="bi bi-power"></i> Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <div class="mb-4">
            <h2 class="fw-bold m-0">Manajemen Variabel</h2>
            <p class="text-muted">Definisikan variabel input dan output untuk perhitungan logika fuzzy.</p>
        </div>

        <div class="card card-custom p-4 mb-4">
            <h6 class="fw-bold mb-3">Tambah Variabel Baru</h6>
            <form action="../proses/variabel_proses.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-5">
                        <input type="text" name="nama_variabel" class="form-control"
                            placeholder="Nama Variabel (e.g. Pendapatan)" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="keterangan" class="form-control" placeholder="Keterangan singkat">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="tambah" class="btn btn-add w-100">
                            <i class="bi bi-plus-lg me-1"></i> Tambah
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card card-custom overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" width="100">ID</th>
                            <th>Nama Variabel</th>
                            <th>Keterangan</th>
                            <th class="text-center" width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($query) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td class="ps-4">
                                        <span class="id-badge">#<?= $row['id']; ?></span>
                                    </td>
                                    <td>
                                        <span class="fw-bold text-dark"><?= $row['nama_variabel']; ?></span>
                                    </td>
                                    <td>
                                        <span class="text-muted small"><?= $row['keterangan'] ?: '-'; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="../proses/hapus.php?tabel=variabel&id=<?= $row['id']; ?>"
                                            class="btn btn-sm btn-outline-danger border-0"
                                            onclick="return confirm('Hapus variabel ini? Semua data membership dan rule terkait akan ikut terhapus!')">
                                            <i class="bi bi-trash3-fill"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder-x fs-2 d-block mb-2"></i>
                                    Belum ada data variabel.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>



    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>