<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Data Pelanggan</h2>

<form method="post">
    <input type="text" name="nama" placeholder="Nama Pelanggan" required>
    <input type="text" name="no_hp" placeholder="No HP" required>
    <button type="submit" name="simpan">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO pelanggan VALUES('', '$_POST[nama]', '$_POST[no_hp]')");
}
?>

<table>
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>No HP</th>
</tr>

<?php
$no = 1;
$data = mysqli_query($koneksi, "SELECT * FROM pelanggan");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $d['nama'] ?></td>
    <td><?= $d['no_hp'] ?></td>
</tr>
<?php } ?>

</table>

</body>
</html>
