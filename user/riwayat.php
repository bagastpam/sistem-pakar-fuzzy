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

// Query data riwayat
$query = mysqli_query($conn, "SELECT * FROM perhitungan WHERE user_id = '$user_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Diagnosa | Expert System</title>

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

        /* CRUD Buttons */
        .btn-action-group {
            display: flex;
            gap: 5px;
            justify-content: center;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: 0.3s;
            text-decoration: none;
            border: none;
        }

        .btn-view {
            background: #e3f2fd;
            color: #0d6efd;
        }

        .btn-edit {
            background: #fff3e0;
            color: #ef6c00;
        }

        .btn-delete {
            background: #ffebee;
            color: #c62828;
        }

        .btn-action:hover {
            filter: brightness(0.9);
            transform: translateY(-2px);
        }

        /* Badge Results */
        .badge-fuzzy {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        .badge-berat {
            background: #ffebee;
            color: #c62828;
        }

        .badge-sedang {
            background: #fff3e0;
            color: #ef6c00;
        }

        .badge-ringan {
            background: #e8f5e9;
            color: #2e7d32;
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
            <a href="riwayat.php" class="nav-link active"><i class="bi bi-clock-history"></i> Riwayat</a>
            <a href="rule.php" class="nav-link"><i class="bi bi-diagram-3"></i> Basis Aturan</a>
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
                    <h2 class="fw-bold mb-1">Riwayat Diagnosa</h2>
                    <p class="text-muted small">Kelola data hasil perhitungan fuzzy Anda.</p>
                </div>
            </div>

            <?php if (isset($_GET['pesan'])): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <?= $_GET['pesan'] == 'hapus_berhasil' ? 'Data riwayat berhasil dihapus.' : 'Aksi berhasil dilakukan.'; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Waktu Diagnosa</th>
                                <th>Skor (Z)</th>
                                <th>Hasil</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if (mysqli_num_rows($query) > 0):
                                while ($row = mysqli_fetch_assoc($query)):
                                    $kat = strtolower($row['kategori']);
                                    $badge = ($kat == 'berat') ? 'badge-berat' : (($kat == 'sedang') ? 'badge-sedang' : 'badge-ringan');
                                    ?>
                                    <tr>
                                        <td class="ps-4 fw-bold text-muted"><?= $no++; ?></td>
                                        <td>
                                            <div class="small fw-bold"><?= date('d/m/Y', strtotime($row['created_at'])); ?>
                                            </div>
                                            <div class="text-muted" style="font-size: 0.75rem;">
                                                <?= date('H:i', strtotime($row['created_at'])); ?> WIB
                                            </div>
                                        </td>
                                        <td><code
                                                class="fw-bold text-primary"><?= number_format($row['nilai_akhir'], 2); ?></code>
                                        </td>
                                        <td>
                                            <span class="badge-fuzzy <?= $badge; ?>">
                                                <?= ucfirst($row['kategori']); ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-action-group">
                                                <a href="detail.php?id=<?= $row['id']; ?>" class="btn-action btn-view"
                                                    title="Detail">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="perhitungan.php?re_diagnosa=<?= $row['id']; ?>"
                                                    class="btn-action btn-edit" title="Hitung Ulang">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <button type="button" class="btn-action btn-delete" data-bs-toggle="modal"
                                                    data-bs-target="#modalHapusRiwayat"
                                                    onclick="setDeleteTarget(<?= $row['id']; ?>)">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">Belum ada riwayat.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalHapusRiwayat" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-body p-4 text-center">
                    <i class="bi bi-exclamation-octagon text-danger display-4 mb-3"></i>
                    <h5 class="fw-bold">Hapus Data?</h5>
                    <p class="text-muted small">Data ini akan dihapus permanen dari riwayat Anda.</p>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-light w-100" data-bs-dismiss="modal">Batal</button>
                        <a id="confirmDeleteLink" href="#" class="btn btn-danger w-100">Hapus</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setDeleteTarget(id) {
            // Mengarahkan link hapus ke file proses hapus dengan parameter ID
            document.getElementById('confirmDeleteLink').href = '../proses/hapus_riwayat.php?id=' + id;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>