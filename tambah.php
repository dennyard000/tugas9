<?php
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $nama   = $_POST['nama_stock'];
    $jumlah = $_POST['jumlah_stock'];
    $harga  = $_POST['harga'];

    $query = "INSERT INTO stock (nama_stock, jumlah_stock, harga) VALUES ('$nama', '$jumlah', '$harga')";
    mysqli_query($koneksi, $query);

    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Data</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <h2>Tambah Data Stock</h2>
    <form method="post">
        Nama Stock: <input type="text" name="nama_stock" required><br><br>
        Jumlah: <input type="number" name="jumlah_stock" required><br><br>
        Harga: <input type="number" name="harga" required><br><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>
    <br>
    <a href="index.php">Kembali</a>
</body>
</html>
