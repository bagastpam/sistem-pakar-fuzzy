<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$variabel = mysqli_query($conn, "SELECT * FROM variabel");
$data_member = mysqli_query($conn, "SELECT membership.*, variabel.nama_variabel 
                                    FROM membership 
                                    JOIN variabel ON membership.variabel_id = variabel.id
                                    ORDER BY variabel.id ASC, membership.id ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Himpunan Membership | Admin Panel</title>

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

        /* Custom Styling */
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #64748b;
        }

        .btn-primary-custom {
            background: var(--primary-accent);
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
            border: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-primary-custom:hover {
            background: #6e2f45;
            transform: translateY(-2px);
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
        }

        .badge-param {
            background: #f8fafc;
            color: var(--primary-accent);
            border: 1px solid #e2e8f0;
            font-family: monospace;
            font-weight: bold;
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
            <a href="membership.php" class="nav-link active"><i class="bi bi-graph-up"></i> Himpunan Fuzzy</a>
            <a href="rules.php" class="nav-link"><i class="bi bi-diagram-3"></i> Basis Aturan</a>
            <hr class="mx-4 text-white opacity-25">
            <a href="profile.php" class="nav-link"><i class="bi bi-person-circle"></i> Profil Saya</a>
            <a href="../auth/logout.php" class="nav-link text-danger"><i class="bi bi-power"></i> Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <div class="mb-4">
            <h2 class="fw-bold m-0">Pengaturan Membership</h2>
            <p class="text-muted">Tentukan nilai $a, b, c$ untuk fungsi keanggotaan kurva segitiga.</p>
        </div>

        <div class="card card-custom p-4 mb-4">
            <h5 class="fw-bold mb-4">Tambah Himpunan Baru</h5>
            <form action="../proses/membership_proses.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Variabel</label>
                        <select name="variabel_id" class="form-select border-0 bg-light" required>
                            <?php while ($v = mysqli_fetch_assoc($variabel)): ?>
                                <option value="<?= $v['id']; ?>"><?= $v['nama_variabel']; ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Nama Himpunan</label>
                        <input type="text" name="nama_himpunan" class="form-select border-0 bg-light"
                            placeholder="E.g. Rendah" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Batas Bawah (a)</label>
                        <input type="number" name="bawah" class="form-control border-0 bg-light" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Puncak (b)</label>
                        <input type="number" name="tengah" class="form-control border-0 bg-light" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Batas Atas (c)</label>
                        <input type="number" name="atas" class="form-control border-0 bg-light" required>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" name="simpan" class="btn btn-primary-custom w-100"><i
                                class="bi bi-save"></i></button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card card-custom overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Variabel</th>
                            <th>Himpunan</th>
                            <th class="text-center">Kurva Segitiga (a, b, c)</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($m = mysqli_fetch_assoc($data_member)): ?>
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold text-dark"><?= $m['nama_variabel']; ?></span>
                                </td>
                                <td>
                                    <span
                                        class="badge bg-secondary-subtle text-secondary rounded-pill px-3"><?= $m['kategori']; ?></span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-param px-3 py-2"><?= $m['batas_bawah']; ?></span>
                                    <span class="badge badge-param px-3 py-2 mx-1"><?= $m['batas_tengah']; ?></span>
                                    <span class="badge badge-param px-3 py-2"><?= $m['batas_atas']; ?></span>
                                </td>
                                <td class="text-center">
                                    <a href="../proses/hapus.php?tabel=membership&id=<?= $m['id']; ?>"
                                        class="btn btn-sm btn-outline-danger border-0"
                                        onclick="return confirm('Hapus data membership ini?')">
                                        <i class="bi bi-trash-fill"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>