<?php
include 'koneksi.php';
$result = mysqli_query($koneksi, "SELECT * FROM stock");

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Stock</title>
    <link rel="stylesheet" href="style.css">


    <style>
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        table { 
            border-collapse: collapse; 
            width: 100%;
            margin-top: 20px;
            background: white;
        }
        th, td { 
            border: 1px solid #ddd;
            padding: 12px; 
            text-align: left;
        }
        th { 
            background: #3498db;
            color: white;
            font-weight: 500;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .btn-add {
            display: inline-block;
            padding: 10px 20px;
            background-color: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s;
        }
        .btn-add:hover {
            background-color: #27ae60;
        }
        .btn-edit {
            color: #3498db;
            text-decoration: none;
            margin: 0 5px;
        }
        .btn-delete {
            color: #e74c3c;
            text-decoration: none;
            margin: 0 5px;
        }
        .btn-edit:hover, .btn-delete:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Daftar Stock</h2>
        <a href="tambah.php" class="btn-add">+ Tambah Data</a>
        <table>
        <tr>
            <th>ID</th>
            <th>Nama Stock</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id_stock'] ?></td>
            <td><?= $row['nama_stock'] ?></td>
            <td><?= $row['jumlah_stock'] ?></td>
            <td><?= $row['harga'] ?></td>
            <td>
                <a href="ubah.php?id=<?= $row['id_stock'] ?>" class="btn-edit">Ubah</a>
                <a href="hapus.php?id=<?= $row['id_stock'] ?>" class="btn-delete" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
