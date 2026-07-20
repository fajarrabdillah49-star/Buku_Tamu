<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

$total_tamu = 0;
$tamu_hari_ini = 0;

$q1 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tabel_pengunjung");
if ($q1) {
    $r1 = mysqli_fetch_assoc($q1);
    $total_tamu = $r1['total'];
}

$q2 = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tabel_pengunjung WHERE DATE(created_at) = CURDATE()");
if ($q2) {
    $r2 = mysqli_fetch_assoc($q2);
    $tamu_hari_ini = $r2['total'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root{
            --primary-1: #0f3d73;
            --primary-2: #1d5fa8;
            --accent: #198754;
            --bg: #f3f6fb;
            --text: #213045;
            --muted: #6c757d;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #f3f6fb 0%, #eef4fb 100%);
            font-family: "Segoe UI", sans-serif;
            color: var(--text);
        }

        .topbar {
            background: linear-gradient(135deg, var(--primary-1), var(--primary-2));
            color: #fff;
            padding: 18px 0;
            box-shadow: 0 8px 30px rgba(0,0,0,.12);
        }

        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,.12);
            font-weight: 800;
            letter-spacing: .5px;
            box-shadow: inset 0 -6px 18px rgba(0,0,0,.08);
            flex: 0 0 auto;
        }

        .page-wrap {
            max-width: 1100px;
            margin-top: -28px;
        }

        .admin-badge {
            background: rgba(255,255,255,.12);
            border: 1px solid rgba(255,255,255,.18);
            color: #fff;
            border-radius: 999px;
            padding: 8px 14px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            backdrop-filter: blur(6px);
        }

        .menu-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 14px 40px rgba(17,36,70,.07);
            transition: .25s ease;
            height: 100%;
            background: #fff;
            overflow: hidden;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(17,36,70,.12);
        }

        .menu-card-inner {
            padding: 22px;
        }

        .menu-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #fff;
            margin-bottom: 14px;
        }

        .bg-total {
            background: linear-gradient(135deg, var(--primary-1), var(--primary-2));
        }

        .bg-data {
            background: linear-gradient(135deg, #198754, #157347);
        }

        .stat-number {
            font-size: 2.3rem;
            font-weight: 800;
            color: var(--primary-1);
            line-height: 1.1;
            margin-bottom: 8px;
        }

        .card-text-muted {
            color: var(--muted);
            font-size: .95rem;
            margin-bottom: 0;
        }

        .content-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 14px 40px rgba(17,36,70,.06);
            background: #fff;
        }

        .content-card .card-body {
            padding: 22px;
        }

        .logout-btn {
            white-space: nowrap;
        }

        @media (max-width: 767px) {
            .topbar {
                padding: 14px 0;
            }

            .topbar .container {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 12px;
            }

            .page-wrap {
                margin-top: -18px;
            }

            .stat-number {
                font-size: 1.8rem;
            }

            .menu-card-inner,
            .content-card .card-body {
                padding: 18px;
            }

            .brand-wrap h4 {
                font-size: 1.05rem;
            }
        }

        @media (max-width: 575px) {
            .admin-badge {
                width: 100%;
                justify-content: space-between;
            }

            .logout-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="brand-wrap">
                <div class="brand-logo">BD</div>
                <div>
                    <h4 class="m-0">Dashboard Admin</h4>
                    <small class="text-white-50">Panel pengelolaan tamu</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                <div class="admin-badge">
                    <i class="fa-solid fa-user-shield"></i>
                    <span><?= htmlspecialchars($_SESSION['admin']); ?> - admin BAPERIDA</span>
                </div>
                <a href="logout.php" class="btn btn-light btn-sm logout-btn">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </a>
            </div>
        </div>
    </div>

    <div class="container page-wrap py-4">
        <div class="row g-4 mb-4">
            <div class="col-12 col-md-6">
                <a href="jumblah_tamu.php" class="text-decoration-none">
                    <div class="menu-card">
                        <div class="menu-card-inner">
                            <div class="d-flex align-items-start gap-3">
                                <div class="menu-icon bg-total">
                                    <i class="fa-solid fa-people-group"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="stat-number"><?= $total_tamu; ?></div>
                                    <h5 class="mb-2 text-dark">Jumlah Tamu</h5>
                                    <p class="card-text-muted">Menampilkan jumlah keseluruhan tamu dan tamu hari ini.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-12 col-md-6">
                <a href="data_tamu.php" class="text-decoration-none">
                    <div class="menu-card">
                        <div class="menu-card-inner">
                            <div class="d-flex align-items-start gap-3">
                                <div class="menu-icon bg-data">
                                    <i class="fa-regular fa-file-lines"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="stat-number"><?= $tamu_hari_ini; ?></div>
                                    <h5 class="mb-2 text-dark">Data Tamu</h5>
                                    <p class="card-text-muted">Menampilkan semua data tamu lengkap dengan tanggal dan jam.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <div class="card content-card">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h5 class="mb-2">Info Dashboard</h5>
                    <p class="mb-0 text-muted">Gunakan menu di atas untuk melihat jumlah tamu dan data tamu lengkap.</p>
                </div>
                <div class="text-md-end">
                    <small class="text-muted">Tampilan responsif untuk desktop, tablet, dan mobile.</small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>