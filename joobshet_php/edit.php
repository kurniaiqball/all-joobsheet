<?php include 'config.php'; ?>
<?php
$id = $_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM persewaan_motor WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Edit Data Persewaan Motor</h2>
<form method="post">
    <label>Plat Nomor</label><br>
    <input type="text" name="plat_nomor" value="<?= $row['plat_nomor'] ?>"><br>
    <label>Jenis Kendaraan</label><br>
    <input type="text" name="jenis_kendaraan" value="<?= $row['jenis_kendaraan'] ?>"><br>
    <label>Harga Sewa</label><br>
    <input type="number" name="harga_sewa" value="<?= $row['harga_sewa'] ?>"><br>
    <label>Durasi (hari)</label><br>
    <input type="number" name="durasi" value="<?= $row['durasi'] ?>"><br><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    $plat = $_POST['plat_nomor'];
    $jenis = $_POST['jenis_kendaraan'];
    $harga = $_POST['harga_sewa'];
    $durasi = $_POST['durasi'];

    $query = "UPDATE persewaan_motor SET 
                plat_nomor='$plat', 
                jenis_kendaraan='$jenis', 
                harga_sewa='$harga', 
                durasi='$durasi' 
              WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data berhasil diupdate');window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
</body>
</html>
