<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Tambah Data Persewaan Motor</h2>
<form method="post">
    <label>Plat Nomor</label><br>
    <input type="text" name="plat_nomor" required><br>
    <label>Jenis Kendaraan</label><br>
    <input type="text" name="jenis_kendaraan" required><br>
    <label>Harga Sewa</label><br>
    <input type="number" name="harga_sewa" required><br>
    <label>Durasi (hari)</label><br>
    <input type="number" name="durasi" required><br><br>
    <button type="submit" name="submit">Simpan</button>
</form>

<?php
if (isset($_POST['submit'])) {
    $plat = $_POST['plat_nomor'];
    $jenis = $_POST['jenis_kendaraan'];
    $harga = $_POST['harga_sewa'];
    $durasi = $_POST['durasi'];

    $query = "INSERT INTO persewaan_motor (plat_nomor, jenis_kendaraan, harga_sewa, durasi)
              VALUES ('$plat', '$jenis', '$harga', '$durasi')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil ditambahkan');window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
</body>
</html>
