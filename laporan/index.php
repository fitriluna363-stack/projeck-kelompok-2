<?php
include "../config/koneksi.php";

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '2024';

$where = "WHERE 1=1";

if($bulan != ''){
    $where .= " AND MONTH(p.tgl_pinjam)='$bulan'";
}

if($tahun != ''){
    $where .= " AND YEAR(p.tgl_pinjam)='$tahun'";
}

$data = mysqli_query($koneksi, "

SELECT
p.*,
a.no_anggota,
a.nama,
b.judul_buku

FROM peminjaman p

JOIN anggota a
ON p.id_anggota = a.id_anggota

JOIN buku b
ON p.id_buku = b.id_buku

$where

ORDER BY p.tgl_pinjam DESC

");

$total_denda = mysqli_query($koneksi, "

SELECT SUM(denda) AS total

FROM peminjaman p

$where

");

$denda = mysqli_fetch_assoc($total_denda);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Laporan Perpustakaan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-dark text-white">

<h3 class="mb-0">
📄 Laporan Perpustakaan
</h3>

</div>

<div class="card-body">

<form method="GET">

<div class="row">

<div class="col-md-3 mb-2">

<select
name="bulan"
class="form-select">

<option value="">
Semua Bulan
</option>

<?php
for($i=1;$i<=12;$i++){
?>

<option
value="<?= $i ?>"
<?= ($bulan==$i)?'selected':'' ?>>

<?= $i ?>

</option>

<?php } ?>

</select>

</div>

<div class="col-md-3 mb-2">

<input
type="number"
name="tahun"
class="form-control"
placeholder="Tahun"
value="<?= $tahun ?>">

</div>

<div class="col-md-6 mb-2">

<button
type="submit"
class="btn btn-primary">

Filter

</button>

<a
href="index.php"
class="btn btn-secondary">

Reset

</a>

<a
href="cetak.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
class="btn btn-success">

Cetak

</a>

<a
href="export_excel.php?bulan=<?= $bulan ?>&tahun=<?= $tahun ?>"
class="btn btn-warning">

Export Excel

</a>

<a
href="buku_tertinggi.php"
class="btn btn-info text-white">

Buku Terbanyak

</a>

</div>

</div>

</form>

<hr>

<div class="alert alert-danger">

<b>Total Denda :</b>

Rp <?= number_format($denda['total'] ?? 0,0,',','.') ?>

</div>

<div class="table-responsive">

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>
<th>No Anggota</th>
<th>Nama</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Lama Pinjam</th>
<th>Denda</th>

</tr>

</thead>

<tbody>

<?php

if(mysqli_num_rows($data) > 0){

$no = 1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['no_anggota'] ?></td>

<td><?= $row['nama'] ?></td>

<td><?= $row['judul_buku'] ?></td>

<td>
<?= date('d-m-Y', strtotime($row['tgl_pinjam'])) ?>
</td>

<td>
<?= date('d-m-Y', strtotime($row['tgl_kembali'])) ?>
</td>

<td>
<?= $row['lama_pinjam'] ?> Hari
</td>

<td>
Rp <?= number_format($row['denda'],0,',','.') ?>
</td>

</tr>

<?php

}

}else{

?>

<tr>

<td colspan="8" class="text-center">

Tidak ada data ditemukan

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

<div class="container mt-3">

<a href="../dashboard.php"
class="btn btn-primary">

🏠 Kembali ke Dashboard

</a>

</div>

</div>

</div>

</div>

</body>
</html>