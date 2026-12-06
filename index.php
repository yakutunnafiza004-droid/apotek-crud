<?php
require_once 'config/koneksi.php';

// Menghitung jumlah kategori obat
$query_kategori = mysqli_query($conn, "SELECT COUNT(*) AS total FROM kategori_obat");
$data_kategori = mysqli_fetch_assoc($query_kategori);

// Menghitung jumlah obat
$query_obat = mysqli_query($conn, "SELECT COUNT(*) AS total FROM obat");
$data_obat = mysqli_fetch_assoc($query_obat);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Apotek</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h1>Dashboard Apotek</h1>
    <p>Selamat datang di aplikasi manajemen data apotek.</p>

    <h2>Ringkasan Data</h2>

    <p>Jumlah Kategori Obat:
        <strong><?php echo $data_kategori['total']; ?></strong>
    </p>

    <p>Jumlah Obat:
        <strong><?php echo $data_obat['total']; ?></strong>
    </p>

    <h2>Menu Utama</h2>

    <p>
        <a href="kategori/index.php">Kelola Kategori Obat</a>
    </p>

    <p>
        <a href="obat/index.php">Kelola Data Obat</a>
    </p>
</div>

</body>
</html>