<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM tabel_pengunjung ORDER BY id_pengunjung DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root{
            --primary-1:#0f3d73;
            --primary-2:#1d5fa8;
            --success-1:#198754;
            --danger-1:#dc3545;
            --warning-1:#ffc107;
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
            max-width:1200px;
            margin-top:-28px;
        }

        .page-card{
            border:none;
            border-radius:18px;
            box-shadow:0 14px 40px rgba(17,36,70,.07);
            overflow:hidden;
        }

        .section-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
            margin-bottom:18px;
        }

        .title-box h3{
            margin:0;
            font-weight:800;
            color:var(--primary-1);
            letter-spacing:-.3px;
        }

        .title-box small{
            color:var(--muted);
        }

        .action-bar{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
        }

        .btn-soft{
            border:none;
            border-radius:12px;
            padding:10px 14px;
            font-weight:600;
            box-shadow:0 8px 18px rgba(0,0,0,.05);
        }

        .btn-back{
            background:#e9eef7;
            color:var(--primary-1);
        }

        .btn-export{
            background:linear-gradient(135deg,var(--success-1),#12805d);
            color:#fff;
        }

        .table-wrap{
            padding:6px;
        }

        .table{
            margin-bottom:0;
        }

        thead th{
            background: linear-gradient(135deg,var(--primary-1),var(--primary-2)) !important;
            color:#fff !important;
            border-color: rgba(255,255,255,.08) !important;
            white-space: nowrap;
        }

        tbody td{
            vertical-align: middle;
        }

        .table-hover tbody tr:hover{
            background:#f4f8ff;
        }

        .action-btn{
            border-radius:10px;
            padding:6px 10px;
            font-size:.88rem;
            font-weight:600;
        }

        .footer-note{
            color:var(--muted);
            font-size:.9rem;
            margin-top:12px;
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

            .title-box h3{
                font-size:1.2rem;
            }

            .page-card .card-body{
                padding:14px;
            }
        }

        @media (max-width:575px){
            .btn-soft{
                width:100%;
                justify-content:center;
            }

            .action-bar{
                width:100%;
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
                    <h4 class="m-0">Data Tamu</h4>
                    <small class="text-white-50">Panel admin BAPERIDA</small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap justify-content-end">
                <a href="dashboard_admin.php" class="btn btn-light btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="container page-wrap py-4">
        <div class="section-header">
            <div class="title-box">
                <h3>Data Tamu</h3>
                <small>Daftar lengkap pengunjung yang sudah masuk ke sistem.</small>
            </div>
            <div class="action-bar">
                <a href="export_word.php" class="btn btn-soft btn-export">
                    <i class="fa-solid fa-file-word me-1"></i> Unduh Word
                </a>
            </div>
        </div>

        <div class="card page-card">
            <div class="card-body table-wrap">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width:70px;">No</th>
                                <th>Nama</th>
                                <th>Alamat</th>
                                <th>Tujuan</th>
                                <th>Tanggal</th>
                                <th>Jam</th>
                                <th style="width:180px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['alamat']); ?></td>
                                <td><?= htmlspecialchars($row['tujuan']); ?></td>
                                <td><?= htmlspecialchars($row['tanggal_kunjungan']); ?></td>
                                <td><?= htmlspecialchars($row['jam_kunjungan']); ?></td>
                                <td>
                                    <div class="d-flex gap-2 flex-wrap">
                                        <a href="edit.php?id=<?= $row['id_pengunjung']; ?>" class="btn btn-warning btn-sm action-btn">
                                            <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                                        </a>
                                        <a href="hapus.php?id=<?= $row['id_pengunjung']; ?>" class="btn btn-danger btn-sm action-btn" onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            <i class="fa-solid fa-trash me-1"></i> Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="footer-note">
            Tampilan dibuat responsif agar nyaman digunakan di laptop, tablet, dan HP.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>