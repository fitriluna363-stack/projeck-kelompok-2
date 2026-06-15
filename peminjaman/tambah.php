<?php

include "../config/koneksi.php";

$anggota = mysqli_query($koneksi,
"SELECT * FROM anggota");

$buku = mysqli_query($koneksi,
"SELECT * FROM buku");

if(isset($_POST['simpan'])){

$id_anggota = $_POST['id_anggota'];
$id_buku = $_POST['id_buku'];
$tgl_pinjam = $_POST['tgl_pinjam'];

mysqli_query($koneksi,
"INSERT INTO peminjaman
(id_anggota,id_buku,tgl_pinjam)

VALUES

('$id_anggota','$id_buku','$tgl_pinjam')");

mysqli_query($koneksi,
"UPDATE buku
SET stok = stok - 1
WHERE id_buku='$id_buku'");

header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h2>Tambah Peminjaman</h2>

<form method="POST">

<label>Anggota</label>

<select
name="id_anggota"
class="form-control mb-3">

<?php while($a=mysqli_fetch_array($anggota)){ ?>

<option value="<?= $a['id_anggota'] ?>">

<?= $a['nama'] ?>

</option>

<?php } ?>

</select>

<label>Buku</label>

<select
name="id_buku"
class="form-control mb-3">

<?php while($b=mysqli_fetch_array($buku)){ ?>

<option value="<?= $b['id_buku'] ?>">

<?= $b['judul_buku'] ?>

</option>

<?php } ?>

</select>

<label>Tanggal Pinjam</label>

<input
type="date"
name="tgl_pinjam"
class="form-control mb-3">

<button
type="submit"
name="simpan"
class="btn btn-success">

Simpan

</button>

</form>

</div>

</body>
</html>