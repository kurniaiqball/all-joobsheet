<?php
include 'config.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM persewaan_motor WHERE id=$id");
header("Location: index.php");
exit();
?>
