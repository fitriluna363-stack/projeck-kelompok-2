<?php
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM anggota
WHERE id_anggota='$id'");

$row = mysqli_fetch_array($data);

if(isset($_POST['update'])){

    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp  = $_POST['no_hp'];

    mysqli_query($koneksi,"
    UPDATE anggota
    SET
    nama='$nama',
    alamat='$alamat',
    no_hp='$no_hp'
    WHERE id_anggota='$id'
    ");

    echo "
    <script>
    alert('Data berhasil diupdate');
    window.location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Anggota</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

    <h2>Edit Anggota</h2>

    <form method="POST">

        <div class="mb-3">
            <label>Nama</label>
            <input
                type="text"
                name="nama"
                class="form-control"
                value="<?= $row['nama']; ?>"
                required>
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <input
                type="text"
                name="alamat"
                class="form-control"
                value="<?= $row['alamat']; ?>"
                required>
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input
                type="text"
                name="no_hp"
                class="form-control"
                value="<?= $row['no_hp']; ?>"
                required>
        </div>

        <button
            type="submit"
            name="update"
            class="btn btn-warning">
            Update
        </button>

        <a href="index.php"
            class="btn btn-secondary">
            Kembali
        </a>

    </form>

</div>

</body>
</html>