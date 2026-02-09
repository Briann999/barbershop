<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Transaksi</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
<div class="card">
<h2>Input Transaksi</h2>

<form method="post">
<select name="pelanggan" required>
<option value="">-- Pilih Pelanggan --</option>
<?php
$p = mysqli_query($koneksi, "SELECT * FROM pelanggan");
while ($d = mysqli_fetch_array($p)) {
    echo "<option value='$d[id]'>$d[nama]</option>";
}
?>
</select>

<select name="layanan" required>
<option value="">-- Pilih Layanan --</option>
<?php
$l = mysqli_query($koneksi, "SELECT * FROM layanan");
while ($d = mysqli_fetch_array($l)) {
    echo "<option value='$d[id]|$d[harga]'>$d[nama_layanan] - Rp$d[harga]</option>";
}
?>
</select>

<button name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    $layanan = explode("|", $_POST['layanan']);
    mysqli_query($koneksi, "INSERT INTO transaksi VALUES('', '$_POST[pelanggan]', '$layanan[0]', CURDATE(), '$layanan[1]')");
}
?>

</div>
</div>

</body>
</html>
