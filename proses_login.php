<?php
session_start();
include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$stmt = mysqli_prepare($conn, "SELECT id_admin, username, password FROM tabel_admin WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$user = mysqli_fetch_assoc($result);

if ($user && $password === $user['password']) {
    $_SESSION['admin'] = $user['username'];
    $_SESSION['id_admin'] = $user['id_admin'];
    header("Location: dashboard_admin.php");
    exit;
} else {
    header("Location: login.php?error=1");
    exit;
}
?>