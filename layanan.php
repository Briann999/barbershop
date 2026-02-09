<?php
include 'koneksi.php';

/* SIMPAN DATA BARU */
if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO layanan (nama_layanan, harga)
        VALUES ('$_POST[nama_layanan]', '$_POST[harga]')");
    header("location:layanan.php");
}

/* UPDATE DATA */
if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE layanan SET
        nama_layanan='$_POST[nama_layanan]',
        harga='$_POST[harga]'
        WHERE id='$_POST[id]'");
    header("location:layanan.php");
}

/* AMBIL DATA EDIT */
$edit = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    $edit = mysqli_fetch_array(
        mysqli_query($koneksi, "SELECT * FROM layanan WHERE id='$id'")
    );
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Layanan</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

<div class="card">
<h2><?= isset($edit) ? 'Edit Layanan' : 'Tambah Layanan' ?></h2>

<form method="post">
<input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

<input type="text" name="nama_layanan" placeholder="Nama Layanan"
value="<?= $edit['nama_layanan'] ?? '' ?>" required>

<input type="number" name="harga" placeholder="Harga"
value="<?= $edit['harga'] ?? '' ?>" required>

<button type="submit" name="<?= isset($edit) ? 'update' : 'simpan' ?>">
<?= isset($edit) ? 'Update' : 'Simpan' ?>
</button>

<?php if (isset($edit)) { ?>
<a href="layanan.php" style="display:block;text-align:center;margin-top:10px;">Batal</a>
<?php } ?>

</form>
</div>

<div class="card">
<h2>Daftar Layanan</h2>

<table>
<tr>
<th>No</th>
<th>Nama Layanan</th>
<th>Harga</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM layanan");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
<td><?= $no++ ?></td>
<td><?= $d['nama_layanan'] ?></td>
<td>Rp <?= number_format($d['harga']) ?></td>
<td>
<a href="layanan.php?edit=<?= $d['id'] ?>">✏️ Edit</a>
</td>
</tr>
<?php } ?>

</table>
</div>

</div>

</body>
</html>
