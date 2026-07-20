<?php
session_start();
include "koneksi.php";

date_default_timezone_set('Asia/Makassar');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $tujuan = trim($_POST['tujuan'] ?? '');

    $tanggal_kunjungan = date("Y-m-d");
    $jam_kunjungan = date("H:i:s");

    if ($nama === '' || $alamat === '' || $tujuan === '') {
        $_SESSION['flash'] = "Semua field wajib diisi.";
        header("Location: index.php");
        exit;
    }

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO tabel_pengunjung (nama, alamat, tujuan, tanggal_kunjungan, jam_kunjungan) VALUES (?, ?, ?, ?, ?)"
    );

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $tujuan, $tanggal_kunjungan, $jam_kunjungan);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['flash'] = "Data berhasil disimpan.";
        } else {
            $_SESSION['flash'] = "Data gagal disimpan.";
        }

        mysqli_stmt_close($stmt);
    } else {
        $_SESSION['flash'] = "Query gagal disiapkan.";
    }

    header("Location: index.php");
    exit;
}

header("Location: index.php");
exit;
?>