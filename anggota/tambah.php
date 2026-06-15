<?php
include "../config/koneksi.php";

if(isset($_POST['simpan'])){
    $no_anggota = $_POST['no_anggota'];
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];

    mysqli_query($koneksi,
    "INSERT INTO anggota
    (no_anggota,nama,alamat,no_hp)
    VALUES
    ('$no_anggota','$nama','$alamat','$no_hp')");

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

<h2>Tambah Anggota</h2>

<form method="POST">

<div class="mb-3">
    <label>No Anggota</label>
    <input
        type="number"
        name="no_anggota"
        class="form-control"
        required>
</div>

<div class="mb-3">
    <label>Nama</label>
    <input type="text"
        name="nama"
        class="form-control">
</div>

<div class="mb-3">
    <label>Alamat</label>
    <textarea
        name="alamat"
        class="form-control"></textarea>
</div>

<div class="mb-3">
    <label>No HP</label>
    <input type="text"
        name="no_hp"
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