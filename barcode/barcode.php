<?php

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi,"SELECT * FROM buku WHERE id_buku='$id'"
);

$buku = mysqli_fetch_assoc($data);

?>

<!DOCTYPE html>
<html>

<head>

<title>Barcode Buku</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body>

<div class="container mt-5 text-center">

<h3><?= $buku['judul_buku']; ?></h3>

<img
src="https://barcode.tec-it.com/barcode.ashx?data=<?= $buku['kode_buku']; ?>&code=Code128"
alt="barcode">

<p>

<?= $buku['kode_buku']; ?>

</p>

<button
onclick="window.print()"
class="btn btn-success">

Cetak Barcode

</button>

</div>

</body>

</html>