<?php

include "../config/koneksi.php";

$data = mysqli_query($koneksi,"
SELECT
p.*,
a.nama,
b.judul_buku

FROM peminjaman p

JOIN anggota a
ON p.id_anggota = a.id_anggota

JOIN buku b
ON p.id_buku = b.id_buku

ORDER BY p.id_pinjam DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Data Pengembalian</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>

<div class="container mt-4">

<h2>🔄 Data Pengembalian</h2>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>
<th>No</th>
<th>Nama Anggota</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Tanggal Kembali</th>
<th>Lama Pinjam</th>
<th>Denda</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php

$no = 1;

while($row = mysqli_fetch_array($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama'] ?></td>

<td><?= $row['judul_buku'] ?></td>

<td><?= $row['tgl_pinjam'] ?></td>

<td>
<?= $row['tgl_kembali'] ? $row['tgl_kembali'] : '-' ?>
</td>

<td>
<?= $row['lama_pinjam'] ? $row['lama_pinjam'].' Hari' : '-' ?>
</td>

<td>
Rp <?= number_format($row['denda']) ?>
</td>

<td>

<?php if(empty($row['tgl_kembali'])){ ?>

<a href="proses.php?id=<?= $row['id_pinjam'] ?>"
class="btn btn-success btn-sm">

Kembalikan

</a>

<?php } else { ?>

<span class="badge bg-primary">
Sudah Kembali
</span>

<?php } ?>

</td>

</tr>

<?php } ?>

</tbody>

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