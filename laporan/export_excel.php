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

header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=Laporan_Perpustakaan.xls");

$data = mysqli_query($koneksi, "

SELECT

p.*,
a.nama,
b.judul_buku

FROM peminjaman p

JOIN anggota a
ON p.id_anggota=a.id_anggota

JOIN buku b
ON p.id_buku=b.id_buku

$where

ORDER BY p.tgl_pinjam ASC

");

$total = 0;

?>

<table border="1">

<tr>

<th colspan="7">

LAPORAN PERPUSTAKAAN

</th>

</tr>

<tr>

<th>No</th>
<th>Nama</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Lama Pinjam</th>
<th>Denda</th>

</tr>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

$total += $row['denda'];

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama'] ?></td>

<td><?= $row['judul_buku'] ?></td>

<td><?= $row['tgl_pinjam'] ?></td>

<td><?= $row['tgl_kembali'] ?></td>

<td><?= $row['lama_pinjam'] ?> Hari</td>

<td><?= $row['denda'] ?></td>

</tr>

<?php } ?>

<tr>

<td colspan="6">

<b>Total Denda</b>

</td>

<td>

<b><?= $total ?></b>

</td>

</tr>

</table>