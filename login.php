<?php
session_start();
if (isset($_SESSION['admin'])) {
    header("Location: dashboard_admin.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0f3d73, #1d5fa8);
            font-family: "Segoe UI", sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            border: none;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,.2);
        }

        .login-header {
            background: linear-gradient(135deg, #0f3d73, #0b2f57);
            color: #fff;
            padding: 22px;
            text-align: center;
            font-weight: 700;
            font-size: 1.2rem;
        }

        .login-body {
            background: #fff;
            padding: 28px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 14px;
        }

        .btn-login {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            background: linear-gradient(135deg, #0f3d73, #0b2f57);
            border: none;
        }

        .btn-back {
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="login-header">Login Admin</div>
        <div class="login-body">
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger">Username atau password salah.</div>
            <?php endif; ?>

            <form action="proses_login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>

                <button type="submit" class="btn btn-login btn-primary w-100 mb-3">Login</button>

                <a href="index.php" class="btn btn-outline-primary w-100 btn-back">Kembali Beranda</a>
            </form>
        </div>
    </div>
</body>
</html>