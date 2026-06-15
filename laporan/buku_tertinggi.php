<?php

include "../config/koneksi.php";

$data = mysqli_query($koneksi, "

SELECT

b.judul_buku,
COUNT(p.id_buku) as total_pinjam

FROM peminjaman p

JOIN buku b
ON p.id_buku = b.id_buku

GROUP BY p.id_buku

ORDER BY total_pinjam DESC

");

?>

<!DOCTYPE html>
<html>
<head>

<title>Laporan Buku Terbanyak Dipinjam</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h3>
Laporan Buku Terbanyak Dipinjam
</h3>

</div>

<div class="card-body">

<button
onclick="window.print()"
class="btn btn-success mb-3">

Cetak Laporan

</button>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Judul Buku</th>
<th>Total Dipinjam</th>

</tr>

</thead>

<tbody>

<?php

$no=1;

while($row=mysqli_fetch_assoc($data)){

?>

<tr>

<td><?= $no++ ?></td>

<td><?= $row['judul_buku'] ?></td>

<td><?= $row['total_pinjam'] ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>