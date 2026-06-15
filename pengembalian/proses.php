<?php

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi,"
SELECT *
FROM peminjaman
WHERE id_pinjam='$id'
");

$row = mysqli_fetch_array($data);

if(isset($_POST['simpan'])){

    $tgl_kembali = $_POST['tgl_kembali'];

    $tgl_pinjam = strtotime($row['tgl_pinjam']);
    $tgl_kembali2 = strtotime($tgl_kembali);

    $lama_pinjam =
    ($tgl_kembali2 - $tgl_pinjam)
    /(60*60*24);

    $denda = 0;

    if($lama_pinjam > 3){

        $denda =
        ($lama_pinjam - 3) * 1000;
    }

    mysqli_query($koneksi,"
    UPDATE peminjaman SET

    tgl_kembali='$tgl_kembali',
    lama_pinjam='$lama_pinjam',
    denda='$denda'

    WHERE id_pinjam='$id'
    ");

    mysqli_query($koneksi,"
    UPDATE buku
    SET stok = stok + 1
    WHERE id_buku='".$row['id_buku']."'
    ");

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

<h2>Proses Pengembalian</h2>

<form method="POST">

<div class="mb-3">

<label>Tanggal Pinjam</label>

<input
type="date"
id="tgl_pinjam"
value="<?= $row['tgl_pinjam'] ?>"
class="form-control"
readonly>

</div>

<div class="mb-3">

<label>Tanggal Kembali</label>

<input
type="date"
id="tgl_kembali"
name="tgl_kembali"
class="form-control"

onchange="
hitungLamaPinjam();
hitungDenda();
">

</div>

<div class="mb-3">

<label>Lama Pinjam</label>

<input
type="text"
id="lama_pinjam"
class="form-control"
readonly>

</div>

<div class="mb-3">

<label>Denda</label>

<input
type="text"
id="denda"
class="form-control"
readonly>

</div>

<button
type="submit"
name="simpan"
class="btn btn-success">

Simpan

</button>

</form>

</div>

<script>

function hitungLamaPinjam(){

let pinjam =
new Date(
document.getElementById('tgl_pinjam').value
);

let kembali =
new Date(
document.getElementById('tgl_kembali').value
);

let selisih = kembali - pinjam;

let hari =
selisih / (1000*60*60*24);

document.getElementById('lama_pinjam').value = hari;
}

function hitungDenda(){

let lama =
parseInt(
document.getElementById('lama_pinjam').value
) || 0;

let denda = 0;

if(lama > 3){

denda =
(lama - 3) * 1000;
}

document.getElementById('denda').value =
denda;
}

</script>

</body>
</html>