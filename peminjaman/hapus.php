<?php

include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($koneksi,
"SELECT * FROM peminjaman
WHERE id_pinjam='$id'");

$row = mysqli_fetch_array($data);

mysqli_query($koneksi,
"UPDATE buku
SET stok = stok + 1
WHERE id_buku='".$row['id_buku']."'");

mysqli_query($koneksi,
"DELETE FROM peminjaman
WHERE id_pinjam='$id'");

header("Location:index.php");