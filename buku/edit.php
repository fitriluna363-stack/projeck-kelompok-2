<?php

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM buku
WHERE id_buku='$id'");

$row = mysqli_fetch_array($data);

if(isset($_POST['update'])){

$judul = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$penerbit = $_POST['penerbit'];
$tahun = $_POST['tahun'];
$stok = $_POST['stok'];

mysqli_query($koneksi,

"UPDATE buku SET

judul_buku='$judul',
pengarang='$pengarang',
penerbit='$penerbit',
tahun_terbit='$tahun',
stok='$stok'

WHERE id_buku='$id'");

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

<h2>Edit Buku</h2>

<form method="POST">

<input type="text"
name="judul"
value="<?= $row['judul_buku'] ?>"
class="form-control mb-2">

<input type="text"
name="pengarang"
value="<?= $row['pengarang'] ?>"
class="form-control mb-2">

<input type="text"
name="penerbit"
value="<?= $row['penerbit'] ?>"
class="form-control mb-2">

<input type="number"
name="tahun"
value="<?= $row['tahun_terbit'] ?>"
class="form-control mb-2">

<input type="number"
name="stok"
value="<?= $row['stok'] ?>"
class="form-control mb-2">

<button
name="update"
class="btn btn-warning">
Update
</button>

</form>

</div>

</body>
</html>