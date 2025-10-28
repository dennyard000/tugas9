<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM stock WHERE id_stock=$id");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama   = $_POST['nama_stock'];
    $jumlah = $_POST['jumlah_stock'];
    $harga  = $_POST['harga'];

    $sql = "UPDATE stock SET nama_stock='$nama', jumlah_stock='$jumlah', harga='$harga' WHERE id_stock=$id";
    mysqli_query($koneksi, $sql);

    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <h2>Ubah Data Stock</h2>
    <form method="post">
        Nama Stock: <input type="text" name="nama_stock" value="<?= $data['nama_stock'] ?>" required><br><br>
        Jumlah: <input type="number" name="jumlah_stock" value="<?= $data['jumlah_stock'] ?>" required><br><br>
        Harga: <input type="number" name="harga" value="<?= $data['harga'] ?>" required><br><br>
        <button type="submit" name="update">Update</button>
    </form>
    <br>
    <a href="index.php">Kembali</a>
</body>
</html>
