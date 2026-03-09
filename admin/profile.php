<?php
include '../config/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$admin_query = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$data = mysqli_fetch_assoc($admin_query);

if (!$data) {
    die("Data admin tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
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

        .nav-link:hover { color: white; background: rgba(255, 255, 255, 0.05); }
        .nav-link.active { color: white; background: var(--primary-accent); border-left: 4px solid white; }

        .main-content { margin-left: 280px; padding: 40px; }

        .card-profile { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02); }
        .profile-header {
            background: linear-gradient(135deg, var(--primary-accent), #6e2f45);
            height: 120px;
            border-radius: 20px 20px 0 0;
        }
        
        .avatar-wrapper {
            margin-top: -60px;
            padding: 5px;
            background: white;
            border-radius: 50%;
            display: inline-block;
        }

        .avatar-large {
            width: 100px;
            height: 100px;
            background: #e2e8f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--primary-accent);
            font-weight: 700;
        }

        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #e2e8f0; }
        .form-control:focus { border-color: var(--primary-accent); box-shadow: none; }
        
        .btn-save { background: var(--primary-accent); color: white; border: none; border-radius: 10px; padding: 12px 30px; font-weight: 600; }
        .btn-save:hover { background: #6e2f45; color: white; }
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
            <a href="rules.php" class="nav-link"><i class="bi bi-diagram-3"></i> Basis Aturan</a>
            <hr class="mx-4 text-white opacity-25">
            <a href="profil.php" class="nav-link active"><i class="bi bi-person-circle"></i> Profil Saya</a>
            <a href="../auth/logout.php" class="nav-link text-danger"><i class="bi bi-power"></i> Keluar</a>
        </div>
    </div>

    <div class="main-content">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'sukses'): ?>
                    <div class="alert alert-success border-0 rounded-4 mb-4">
                        <i class="bi bi-check-circle-fill me-2"></i> Profil berhasil diperbarui!
                    </div>
                <?php endif; ?>

                <div class="card card-profile">
                    <div class="profile-header text-center"></div>
                    <div class="card-body p-5 pt-0 text-center">
                        <div class="avatar-wrapper">
                            <div class="avatar-large text-uppercase">
                                <?= substr($data['username'], 0, 1); ?>
                            </div>
                        </div>
                        <h3 class="fw-bold mt-3 mb-1 text-dark"><?= $data['username']; ?></h3>
                        <p class="text-muted small mb-4">Administrator System</p>
                        
                        <hr class="my-4 opacity-25">

                        <form action="../proses/profil_proses.php" method="POST" class="text-start">
                            <input type="hidden" name="id" value="<?= $data['id']; ?>">
                            
                            <div class="row g-4">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small text-muted">USERNAME</label>
                                    <input type="text" name="username" class="form-control" value="<?= $data['username']; ?>" required>
                                </div>
                                
                                <div class="col-md-12">
                                    <div class="p-4 bg-light rounded-4 border">
                                        <h6 class="fw-bold mb-3"><i class="bi bi-key-fill me-2"></i>Ganti Password</h6>
                                        <p class="small text-muted mb-3">Kosongkan kolom di bawah jika tidak ingin mengganti password.</p>
                                        
                                        <div class="mb-3">
                                            <label class="form-label small fw-bold">Password Baru</label>
                                            <input type="password" name="new_password" class="form-control" placeholder="Masukkan password baru">
                                        </div>
                                        <div>
                                            <label class="form-label small fw-bold">Konfirmasi Password Baru</label>
                                            <input type="password" name="confirm_password" class="form-control" placeholder="Ulangi password baru">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 text-end mt-4">
                                    <button type="submit" name="update_profil" class="btn btn-save">
                                        Simpan Perubahan
                                    </button>
                                </div>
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