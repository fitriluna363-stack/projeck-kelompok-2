<?php
include "../config/koneksi.php";

$query = mysqli_query($koneksi,"
SELECT MAX(kode_buku) as kode_terbesar
FROM buku
");

$data_kode = mysqli_fetch_assoc($query);

$kode = $data_kode['kode_terbesar'];

$urut = (int) substr($kode, 2);

$urut++;

$kode_baru = "BK" . sprintf("%03s", $urut);

if(isset($_POST['simpan'])){

$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun'];
$stok = $_POST['stok'];

mysqli_query($koneksi,
"INSERT INTO buku
(kode_buku,judul_buku,pengarang,penerbit,tahun_terbit,stok)

VALUES

('$kode_baru', '$judul','$pengarang','$penerbit','$tahun','$stok')");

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

<h2>Tambah Buku</h2>

<form method="POST">

<div class="mb-3">
    <label>Kode Buku</label>
    <input
        type="text"
        class="form-control"
        value="<?= $kode_baru ?>"
        readonly>
</div>

<div class="mb-3">
    <label>Judul Buku</label>
    <input type="text"
        name="judul"
        class="form-control">
</div>

<div class="mb-3">
    <label>Pengarang</label>
    <input type="text"
        name="pengarang"
        class="form-control">
</div>

<div class="mb-3">
    <label>Penerbit</label>
    <input type="text"
        name="penerbit"
        class="form-control">
</div>

<div class="mb-3">
    <label>Tahun Terbit</label>
    <input type="number"
        name="tahun"
        class="form-control">
</div>

<div class="mb-3">
    <label>Stok</label>
    <input type="number"
        name="stok"
        class="form-control">
</div>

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