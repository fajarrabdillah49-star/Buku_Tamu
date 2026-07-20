<?php
include "koneksi.php";

header("Content-Type: application/vnd.ms-word");
header("Content-Disposition: attachment; filename=data_tamu.doc");
header("Pragma: no-cache");
header("Expires: 0");

$query = mysqli_query($conn, "SELECT * FROM tabel_pengunjung ORDER BY id_pengunjung DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Tamu</title>
</head>
<body>
    <h2 style="text-align:center;">Data Tamu BAPERIDA</h2>
    <table border="1" cellspacing="0" cellpadding="8" width="100%">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Tujuan</th>
            <th>Tanggal</th>
            <th>Jam</th>
        </tr>
        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama']); ?></td>
            <td><?= htmlspecialchars($row['alamat']); ?></td>
            <td><?= htmlspecialchars($row['tujuan']); ?></td>
            <td><?= $row['tanggal_kunjungan']; ?></td>
            <td><?= $row['jam_kunjungan']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>