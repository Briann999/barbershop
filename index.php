<?php
include 'koneksi.php';

// Hitung data
$pelanggan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pelanggan"));
$layanan   = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM layanan"));
$transaksi = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM transaksi WHERE tanggal=CURDATE()"));
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Barbershop</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

<!-- HERO -->
<div class="hero">
    <h1>Barbershop Management System</h1>
    <p>Kelola pelanggan, layanan, dan transaksi barbershop dengan mudah dan cepat.</p>
</div>

<!-- STAT CARD -->
<div class="grid">

    <div class="card stat">
        <h3>Total Pelanggan</h3>
        <p><?= $pelanggan ?></p>
    </div>

    <div class="card stat">
        <h3>Total Layanan</h3>
        <p><?= $layanan ?></p>
    </div>

    <div class="card stat">
        <h3>Transaksi Hari Ini</h3>
        <p><?= $transaksi ?></p>
    </div>

</div>

</div>

</body>
</html>
