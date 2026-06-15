<?php

include "../config/koneksi.php";

$cari = $_GET['cari'] ?? '';

$batas = 5;

$halaman = isset($_GET['halaman']) ? $_GET['halaman'] : 1;

$mulai = ($halaman - 1) * $batas;

$data = mysqli_query($koneksi, "

SELECT

p.*,
a.nama,
b.judul_buku

FROM peminjaman p

JOIN anggota a
ON p.id_anggota = a.id_anggota

JOIN buku b
ON p.id_buku = b.id_buku

WHERE

a.nama LIKE '%$cari%'

OR

b.judul_buku LIKE '%$cari%'

ORDER BY p.id_pinjam DESC

LIMIT $mulai,$batas

");

$total_data = mysqli_num_rows(

mysqli_query($koneksi, "

SELECT

p.*

FROM peminjaman p

JOIN anggota a
ON p.id_anggota = a.id_anggota

JOIN buku b
ON p.id_buku = b.id_buku

WHERE

a.nama LIKE '%$cari%'

OR

b.judul_buku LIKE '%$cari%'

")

);

$total_halaman = ceil($total_data / $batas);

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Data Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>📖 Data Peminjaman</h2>

<a
href="tambah.php"
class="btn btn-primary mb-3">

➕ Tambah Peminjaman

</a>

<form method="GET">

<div class="d-flex gap-2 mb-3">

<input
type="text"
name="cari"
class="form-control"
placeholder="Cari Nama Anggota atau Judul Buku"
value="<?= $cari ?>">

<button
type="submit"
class="btn btn-success">

🔍 Cari

</button>

<a
href="index.php"
class="btn btn-secondary">

↻ Reset

</a>

</div>

</form>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Nama Anggota</th>
<th>Judul Buku</th>
<th>Tanggal Pinjam</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php

$no = $mulai + 1;

while($row = mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['nama'] ?></td>

<td><?= $row['judul_buku'] ?></td>

<td><?= $row['tgl_pinjam'] ?></td>

<td>

<a
href="hapus.php?id=<?= $row['id_pinjam'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus data ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

<nav>

<ul class="pagination">

<?php

for($i=1;$i<=$total_halaman;$i++){

?>

<li class="page-item <?= ($halaman == $i) ? 'active' : '' ?>">

<a
class="page-link"
href="?halaman=<?= $i ?>&cari=<?= $cari ?>">

<?= $i ?>

</a>

</li>

<?php } ?>

</ul>

</nav>

<div class="container mt-4">

<a href="../dashboard.php"
class="btn btn-primary">

🏠 Kembali ke Dashboard

</a>

</div>

</div>

</body>

</html>