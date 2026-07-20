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
    <title>Jumlah Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root{
            --primary-1:#0f3d73;
            --primary-2:#1d5fa8;
            --success-1:#198754;
            --bg:#f3f6fb;
            --text:#213045;
            --muted:#6c757d;
        }

        *{
            box-sizing:border-box;
        }

        body{
            margin:0;
            background: linear-gradient(180deg,#f3f6fb 0%,#eef4fb 100%);
            font-family:"Segoe UI", sans-serif;
            color:var(--text);
        }

        .topbar{
            background: linear-gradient(135deg,var(--primary-1),var(--primary-2));
            color:#fff;
            padding:18px 0;
            box-shadow:0 8px 30px rgba(0,0,0,.12);
        }

        .brand-wrap{
            display:flex;
            align-items:center;
            gap:12px;
        }

        .brand-logo{
            width:48px;
            height:48px;
            border-radius:14px;
            background:rgba(255,255,255,.12);
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:800;
            flex:0 0 auto;
        }

        .page-wrap{
            max-width:1100px;
            margin-top:-28px;
        }

        .section-title{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
            margin-bottom:18px;
        }

        .section-title h3{
            margin:0;
            font-weight:800;
            color:var(--primary-1);
            letter-spacing:-.3px;
        }

        .section-title small{
            color:var(--muted);
        }

        .btn-back{
            border:none;
            border-radius:12px;
            padding:10px 14px;
            font-weight:600;
            background:#e9eef7;
            color:var(--primary-1);
            box-shadow:0 8px 18px rgba(0,0,0,.05);
        }

        .stat-card{
            border:none;
            border-radius:18px;
            box-shadow:0 14px 40px rgba(17,36,70,.07);
            overflow:hidden;
            background:#fff;
            height:100%;
            transition:.25s ease;
        }

        .stat-card:hover{
            transform:translateY(-5px);
            box-shadow:0 20px 50px rgba(17,36,70,.12);
        }

        .stat-card .card-body{
            padding:28px 20px;
        }

        .icon-box{
            width:64px;
            height:64px;
            border-radius:16px;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
            font-size:1.55rem;
            margin:0 auto 16px;
        }

        .icon-total{
            background:linear-gradient(135deg,var(--primary-1),var(--primary-2));
        }

        .icon-today{
            background:linear-gradient(135deg,var(--success-1),#157347);
        }

        .label{
            color:var(--muted);
            font-weight:600;
            margin-bottom:8px;
        }

        .big-number{
            font-size:clamp(2.2rem, 5vw, 4rem);
            font-weight:800;
            line-height:1;
            letter-spacing:-1px;
            margin:0;
        }

        .big-number.total{
            color:var(--primary-1);
        }

        .big-number.today{
            color:var(--success-1);
        }

        .note{
            color:var(--muted);
            font-size:.92rem;
            margin-top:10px;
        }

        .summary-card{
            border:none;
            border-radius:18px;
            box-shadow:0 14px 40px rgba(17,36,70,.06);
            background:#fff;
            margin-top:18px;
        }

        .summary-card .card-body{
            padding:20px;
        }

        @media (max-width:767px){
            .topbar .container{
                flex-direction:column;
                align-items:flex-start !important;
                gap:12px;
            }

            .page-wrap{
                margin-top:-18px;
            }

            .section-title h3{
                font-size:1.2rem;
            }

            .stat-card .card-body{
                padding:22px 16px;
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
                    <h4 class="m-0">Jumlah Tamu</h4>
                    <small class="text-white-50">Panel admin BAPERIDA</small>
                </div>
            </div>

            <a href="dashboard_admin.php" class="btn btn-light btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="container page-wrap py-4">
        <div class="section-title">
            <div>
                <h3>Jumlah Tamu</h3>
                <small>Ringkasan data pengunjung yang tersimpan di sistem.</small>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-md-6">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="icon-box icon-total">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div class="label">Jumlah Keseluruhan Tamu</div>
                        <h1 class="big-number total"><?= $total_tamu; ?></h1>
                        <div class="note">Total semua tamu yang telah tercatat.</div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6">
                <div class="card stat-card">
                    <div class="card-body text-center">
                        <div class="icon-box icon-today">
                            <i class="fa-solid fa-calendar-day"></i>
                        </div>
                        <div class="label">Jumlah Tamu Hari Ini</div>
                        <h1 class="big-number today"><?= $tamu_hari_ini; ?></h1>
                        <div class="note">Data tamu yang masuk pada hari ini.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card summary-card">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h5 class="mb-2">Info Dashboard</h5>
                    <p class="mb-0 text-muted">Tampilan dibuat responsif agar mudah digunakan di berbagai ukuran layar.</p>
                </div>
                <div class="text-md-end">
                    <small class="text-muted">Data ditampilkan real-time dari database.</small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>