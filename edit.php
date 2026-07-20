<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM tabel_pengunjung WHERE id_pengunjung='$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $tujuan = $_POST['tujuan'];

    mysqli_query($conn, "UPDATE tabel_pengunjung SET nama='$nama', alamat='$alamat', tujuan='$tujuan' WHERE id_pengunjung='$id'");
    header("Location: data_tamu.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Tamu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                <h3 class="mb-4">Edit Data Tamu</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="4" required><?= htmlspecialchars($data['alamat']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Tujuan</label>
                        <input type="text" name="tujuan" class="form-control" value="<?= htmlspecialchars($data['tujuan']); ?>" required>
                    </div>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="data_tamu.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>