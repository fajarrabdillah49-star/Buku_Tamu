<?php
session_start();
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu BAPERIDA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #0f3d73;
            --primary-dark: #0b2f57;
            --secondary: #243447;
            --bg-overlay: rgba(255, 255, 255, 0.28);
            --card-bg: rgba(255, 255, 255, 0.97);
            --text: #102033;
            --border: #dbe3ee;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            font-family: "Segoe UI", sans-serif;
            color: var(--text);
            background:
                linear-gradient(var(--bg-overlay), var(--bg-overlay)),
                url('bagroung.jpeg') center center / cover no-repeat fixed;
        }

        .navbar-glass {
            background: linear-gradient(135deg, rgba(15, 61, 115, 0.97), rgba(11, 47, 87, 0.93));
            box-shadow: 0 10px 30px rgba(0, 0, 0, .14);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            padding-top: 14px;
            padding-bottom: 14px;
        }

        .brand-logo {
            height: 52px;
            width: 52px;
            object-fit: cover;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.92);
            padding: 4px;
            box-shadow: 0 4px 12px rgba(0,0,0,.12);
        }

        .brand-title {
            color: #fff;
            font-weight: 800;
            font-size: 1.08rem;
        }

        .brand-subtitle {
            color: rgba(255, 255, 255, .78);
            font-size: .86rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, .90) !important;
            font-weight: 700;
            transition: all .25s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #fff !important;
            background: rgba(255, 255, 255, .12);
            transform: translateY(-1px);
        }

        .hero {
            padding: 48px 0 24px;
        }

        .hero-badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(15, 61, 115, .14);
            color: var(--primary-dark);
            font-weight: 600;
            font-size: .95rem;
            margin-bottom: 16px;
            border: 1px solid rgba(15, 61, 115, .12);
        }

        .hero-title {
            font-size: clamp(1.8rem, 3vw, 2.6rem);
            font-weight: 800;
            color: var(--primary-dark);
            margin-bottom: 10px;
            text-shadow: 0 1px 2px rgba(255, 255, 255, .75);
        }

        .hero-subtitle {
            color: var(--secondary);
            max-width: 820px;
            margin: 0 auto;
            line-height: 1.7;
            text-shadow: 0 1px 2px rgba(255, 255, 255, .65);
        }

        .card-form {
            border: 1px solid rgba(219, 227, 238, .9);
            border-radius: 22px;
            overflow: hidden;
            background: var(--card-bg);
            box-shadow: 0 12px 32px rgba(15, 23, 42, .08);
            backdrop-filter: blur(6px);
        }

        .card-form .card-header {
            background: linear-gradient(135deg, var(--primary), #1d5fa8);
            color: #fff;
            padding: 18px 24px;
            font-size: 1.15rem;
            font-weight: 700;
            text-align: center;
        }

        .card-form .card-body {
            padding: 28px;
        }

        .form-label {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 14px;
            border: 1px solid var(--border);
        }

        .form-control:focus {
            border-color: rgba(15, 61, 115, .45);
            box-shadow: 0 0 0 .2rem rgba(15, 61, 115, .10);
        }

        .btn-primary {
            border-radius: 12px;
            padding: 12px 16px;
            font-weight: 600;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
        }

        .footer {
            text-align: center;
            color: #1f2937;
            font-size: .95rem;
            padding: 28px 0 40px;
            text-shadow: 0 1px 2px rgba(255, 255, 255, .7);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top navbar-glass">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-3" href="index.php">
            <img src="logo.png" alt="Logo BAPERIDA" class="brand-logo">
            <div class="d-flex flex-column">
                <span class="brand-title">BAPERIDA Selayar</span>
                <small class="brand-subtitle">Buku Tamu Digital</small>
            </div>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active px-3 py-2 rounded-pill" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 rounded-pill" href="login.php">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<?php if (isset($_SESSION['flash'])): ?>
<div class="container mt-3">
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= htmlspecialchars($_SESSION['flash']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
</div>
<?php unset($_SESSION['flash']); endif; ?>

<div class="hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="hero-badge">Buku Tamu Digital</div>
                <div class="hero-title">Selamat Datang di BAPERIDA</div>
                <p class="hero-subtitle">
                    Badan Perencanaan Pembangunan, Riset dan Inovasi Daerah
                    Kabupaten Kepulauan Selayar
                </p>

                <div class="mt-4">
                    <span class="badge bg-primary fs-6 px-3 py-2">
                        Waktu Sekarang: <span id="jamRealtime">--:--:--</span> WITA
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container pb-4">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card card-form">
                <div class="card-header">Silakan Mengisi Buku Tamu</div>
                <div class="card-body">
                    <form action="simpan.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="4" placeholder="Masukkan alamat lengkap" required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Tujuan</label>
                            <input type="text" name="tujuan" class="form-control" placeholder="Masukkan tujuan kunjungan" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan Buku Tamu</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="footer">© 2026 BAPERIDA Kabupaten Kepulauan Selayar</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function updateJam() {
    const now = new Date();
    const options = {
        timeZone: 'Asia/Makassar',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
    };
    document.getElementById('jamRealtime').textContent =
        new Intl.DateTimeFormat('id-ID', options).format(now);
}
updateJam();
setInterval(updateJam, 1000);
</script>
</body>
</html>