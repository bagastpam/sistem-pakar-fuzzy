<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$rules = mysqli_query($conn, "SELECT * FROM rules ORDER BY id ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basis Aturan | Admin Expert System</title>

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

        /* Card & UI Elements */
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        }

        .badge-if {
            background: #e3f2fd;
            color: #0d6efd;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 5px 10px;
            border-radius: 6px;
        }

        .badge-then {
            background: #fdf2f5;
            color: var(--primary-accent);
            font-weight: 700;
            font-size: 0.75rem;
            padding: 5px 10px;
            border-radius: 6px;
        }

        .btn-add {
            background: var(--primary-accent);
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-add:hover {
            background: #6e2f45;
            transform: translateY(-2px);
            color: white;
        }

        .form-control,
        .form-select {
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
            <a href="variabel.php" class="nav-link"><i class="bi bi-sliders"></i> Data Variabel</a>
            <a href="membership.php" class="nav-link"><i class="bi bi-graph-up"></i> Himpunan Fuzzy</a>
            <a href="rules.php" class="nav-link active"><i class="bi bi-diagram-3"></i> Basis Aturan</a>
            <hr class="mx-4 text-white opacity-25">
            <a href="profile.php" class="nav-link"><i class="bi bi-person-circle"></i> Profil Saya</a>
            <a href="../auth/logout.php" class="nav-link text-danger"><i class="bi bi-power"></i> Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <div class="mb-4">
            <h2 class="fw-bold m-0">Pengelolaan Basis Aturan</h2>
            <p class="text-muted">Susun logika keputusan (Knowledge Base) sistem pakar Anda.</p>
        </div>

        <div class="card card-custom p-4 mb-4">
            <h6 class="fw-bold mb-3">Tambah Rule IF-THEN Baru</h6>
            <form action="../proses/rules_proses.php" method="POST">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-7">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"
                                style="border-radius: 10px 0 0 10px;">IF</span>
                            <input type="text" name="rule_text" class="form-control border-start-0"
                                placeholder="E.g. Frekuensi Tinggi AND Pengeluaran Tinggi" required
                                style="border-radius: 0 10px 10px 0;">
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"
                                style="border-radius: 10px 0 0 10px;">THEN</span>
                            <select name="hasil" class="form-select border-start-0"
                                style="border-radius: 0 10px 10px 0;">
                                <option value="Ringan">Ringan</option>
                                <option value="Sedang">Sedang</option>
                                <option value="Berat">Berat</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-2">
                        <button type="submit" name="tambah" class="btn btn-add w-100">
                            <i class="bi bi-plus-circle me-1"></i> Simpan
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
                            <th class="ps-4" width="80">ID</th>
                            <th>Logika Aturan (Kondisi)</th>
                            <th width="150" class="text-center">Hasil (Konklusi)</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($rules) > 0): ?>
                            <?php while ($r = mysqli_fetch_assoc($rules)): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-muted">#<?= $r['id']; ?></td>
                                    <td>
                                        <span class="badge-if me-2">IF</span>
                                        <span class="text-dark"><?= $r['rule_text']; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge-then"><?= $r['hasil']; ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="../proses/hapus.php?tabel=rules&id=<?= $r['id']; ?>"
                                            class="btn btn-sm btn-outline-danger border-0"
                                            onclick="return confirm('Hapus aturan ini?')">
                                            <i class="bi bi-trash3"></i> Hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted small">
                                    Belum ada aturan yang dibuat.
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