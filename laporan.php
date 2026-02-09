<?php
include 'koneksi.php';

/* PROSES HAPUS */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM transaksi WHERE id='$id'");
    header("location:laporan.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Laporan Transaksi</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
<div class="card">

<h2>Laporan Transaksi</h2>

<form method="get">
<input type="date" name="awal" required>
<input type="date" name="akhir" required>
<button type="submit">Filter</button>
</form>

<table>
<tr>
<th>No</th>
<th>Pelanggan</th>
<th>Layanan</th>
<th>Tanggal</th>
<th>Total</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;
$total = 0;

$where = "";
if (isset($_GET['awal'])) {
    $where = "WHERE tanggal BETWEEN '$_GET[awal]' AND '$_GET[akhir]'";
}

$q = mysqli_query($koneksi, "
SELECT transaksi.*, pelanggan.nama, layanan.nama_layanan
FROM transaksi
JOIN pelanggan ON transaksi.id_pelanggan = pelanggan.id
JOIN layanan ON transaksi.id_layanan = layanan.id
$where
");

while ($d = mysqli_fetch_array($q)) {
    $total += $d['total'];
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama'] ?></td>
<td><?= $d['nama_layanan'] ?></td>
<td><?= $d['tanggal'] ?></td>
<td>Rp <?= number_format($d['total']) ?></td>
<td>
<a href="laporan.php?hapus=<?= $d['id'] ?>"
   onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
   🗑 Hapus
</a>
</td>
</tr>
<?php } ?>

<tr>
<th colspan="4">Total Pemasukan</th>
<th colspan="2">Rp <?= number_format($total) ?></th>
</tr>

</table>

</div>
</div>

</body>
</html>
