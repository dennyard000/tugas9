<?php
include 'koneksi.php';

$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM stock WHERE id_stock=$id");

header("Location: index.php");
?>
