<?php
include "../config/koneksi.php";

$bulan = isset($_GET['bulan']) ? $_GET['bulan'] : '';
$tahun = isset($_GET['tahun']) ? $_GET['tahun'] : '';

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

ORDER BY p.tgl_pinjam ASC

");

$total = mysqli_query($koneksi, "

SELECT SUM(denda) AS total

FROM peminjaman p

$where

");

$denda = mysqli_fetch_assoc($total);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Cetak Laporan</title>

<style>

body{
    font-family: Arial, sans-serif;
    margin: 30px;
    font-size: 14px;
}

.judul{
    text-align:center;
}

.judul h2{
    margin:0;
}

.judul h3{
    margin-top:10px;
}

.periode{
    margin-top:20px;
    margin-bottom:20px;
    font-size:16px;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th,
table td{
    border:1px solid #000;
    padding:8px;
}

table th{
    text-align:center;
    background:#f2f2f2;
}

.ttd{
    margin-top:50px;
    text-align:right;
}

@page{
    size:A4 portrait;
    margin:10mm;
}

</style>

</head>

<body>

<div class="judul">

<h2>UNIVERSITAS METAMEDIA</h2>

<h3>LAPORAN PEMINJAMAN DAN PENGEMBALIAN BUKU</h3>

<hr style="border:1px solid black;">

</div>

<div class="periode">

<b>

PERIODE :

<?= ($bulan!='') ? "Bulan ".$bulan : "Semua Bulan" ?>

<?= ($tahun!='') ? " - ".$tahun : "" ?>

</b>

</div>

<table>

<tr>

<th>No</th>
<th>No Anggota</th>
<th>Nama</th>
<th>Judul Buku</th>
<th>Tgl Pinjam</th>
<th>Tgl Kembali</th>
<th>Lama Pinjam</th>
<th>Denda Rp.</th>

</tr>

<?php

$no = 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td align="center">
<?= $no++ ?>
</td>

<td>
<?= $row['no_anggota'] ?>
</td>

<td>
<?= $row['nama'] ?>
</td>

<td>
<?= $row['judul_buku'] ?>
</td>

<td>
<?= date('d-m-Y', strtotime($row['tgl_pinjam'])) ?>
</td>

<td>
<?= !empty($row['tgl_kembali']) ? date('d-m-Y', strtotime($row['tgl_kembali'])) : '-' ?>
</td>

<td>
<?= $row['lama_pinjam'] ?> Hari
</td>

<td>
Rp <?= number_format($row['denda'],0,',','.') ?>
</td>

</tr>

<?php } ?>

<tr>

<td colspan="7" align="right">

<b>Total Denda Rp.</b>

</td>

<td>

<b>

Rp <?= number_format($denda['total'] ?? 0,0,',','.') ?>

</b>

</td>

</tr>

</table>

<div class="ttd">

Padang,
<?= date('d-m-Y') ?>

<br><br><br><br>

Bendahara

<br><br><br>

NIK : 6612

<br>

Indah Desy

</div>

<script>

window.onload = function(){

    window.print();

};

window.addEventListener('focus', function(){

    setTimeout(function(){

        window.location.href = "index.php";

    }, 500);

});

</script>

</body>
</html>