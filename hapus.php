<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}
include "koneksi.php";

$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM tabel_pengunjung WHERE id_pengunjung='$id'");
header("Location: data_tamu.php");
exit;
?>