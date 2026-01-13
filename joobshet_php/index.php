<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Persewaan Motor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Data Persewaan Motor</h2>
<a href="tambah.php" class="btn">+ Tambah Data</a>
<table border="1">
    <tr>
        <th>No</th>
        <th>Plat Nomor</th>
        <th>Jenis Kendaraan</th>
        <th>Harga Sewa</th>
        <th>Durasi (hari)</th>
        <th>Total Harga</th>
        <th>Aksi</th>
    </tr>
    <?php
    $result = mysqli_query($conn, "SELECT * FROM persewaan_motor ORDER BY id DESC");
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $total = $row['harga_sewa'] * $row['durasi'];
        echo "
        <tr>
            <td>$no</td>
            <td>{$row['plat_nomor']}</td>
            <td>{$row['jenis_kendaraan']}</td>
            <td>Rp {$row['harga_sewa']}</td>
            <td>{$row['durasi']}</td>
            <td>Rp $total</td>
            <td>
                <a href='edit.php?id={$row['id']}' class='edit'>Edit</a>
                <a href='hapus.php?id={$row['id']}' class='hapus' onclick='return confirm(\"Yakin hapus data ini?\")'>Hapus</a>
            </td>
        </tr>";
        $no++;
    }
    ?>
</table>
</body>
</html>
