<?php
include "../config/koneksi.php";

$data = mysqli_query($koneksi,
"SELECT * FROM buku");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h2>📚 Data Buku</h2>

<a href="tambah.php"
class="btn btn-success mb-3">
➕ Tambah Buku
</a>

<table class="table table-bordered table-striped">

<tr>

<th>No</th>
<th>Judul</th>
<th>Pengarang</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Stok</th>
<th>Aksi</th>

</tr>

<?php
$no=1;

while($row=mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['judul_buku'] ?></td>

<td><?= $row['pengarang'] ?></td>

<td><?= $row['penerbit'] ?></td>

<td><?= $row['tahun_terbit'] ?></td>

<td><?= $row['stok'] ?></td>

<td>

<a href="edit.php?id=<?= $row['id_buku'] ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus.php?id=<?= $row['id_buku'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

<a href="../barcode/barcode.php?id=<?= $row['id_buku'] ?>"
class="btn btn-dark btn-sm">
Barcode
</a>

</td>

</tr>

<?php } ?>

</table>

<div class="container mt-4">

<a href="../dashboard.php"
class="btn btn-primary">
🏠 Kembali ke Dashboard
</a>

</div>

</div>

</body>
</html>