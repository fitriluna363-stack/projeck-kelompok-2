<?php

session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include "config/koneksi.php";

$jml_anggota = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM anggota")
);

$jml_buku = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM buku")
);

$jml_pinjam = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM peminjaman")
);

$total_denda = mysqli_fetch_assoc(
    mysqli_query(
        $koneksi,
        "SELECT SUM(denda) AS total FROM peminjaman"
    )
);

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Perpustakaan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

body{
    background:#f4f6f9;
}

.navbar{
    box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.card-hover{
    transition:0.3s;
}

.card-hover:hover{
    transform:translateY(-5px);
}

.menu-card{
    border:none;
    border-radius:15px;
}

.stat-card{
    border:none;
    border-radius:15px;
}

.icon-menu{
    font-size:45px;
}

</style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">

<div class="container">

<a class="navbar-brand fw-bold" href="#">
📚 Sistem Informasi Perpustakaan
</a>

<span class="text-white">
<?= $_SESSION['username']; ?>
</span>

</div>

</nav>

<div class="container mt-4">

<div class="alert alert-primary shadow-sm">

<h4>
Selamat Datang,
<?= $_SESSION['username']; ?> 👋
</h4>

<p class="mb-0">
Kelola seluruh data perpustakaan melalui dashboard ini.
</p>

</div>

<div class="row">

<div class="col-md-3 mb-3">

<div class="card stat-card text-bg-primary shadow card-hover">

<div class="card-body text-center">

<h5>Total Anggota</h5>

<h1><?= $jml_anggota ?></h1>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card stat-card text-bg-success shadow card-hover">

<div class="card-body text-center">

<h5>Total Buku</h5>

<h1><?= $jml_buku ?></h1>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card stat-card text-bg-warning shadow card-hover">

<div class="card-body text-center">

<h5>Total Peminjaman</h5>

<h1><?= $jml_pinjam ?></h1>

</div>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card stat-card text-bg-danger shadow card-hover">

<div class="card-body text-center">

<h5>Total Denda</h5>

<h4>
Rp <?= number_format($total_denda['total'] ?? 0) ?>
</h4>

</div>

</div>

</div>

</div>

<div class="card shadow border-0">

<div class="card-header bg-dark text-white">

<h5 class="mb-0">
Menu Utama
</h5>

</div>

<div class="card-body">

<div class="row g-3">

<div class="col-md-3">

<a href="anggota/index.php"
class="text-decoration-none text-dark">

<div class="card menu-card shadow-sm card-hover">

<div class="card-body text-center">

<i class="bi bi-people-fill text-primary icon-menu"></i>

<h5 class="mt-3">
Data Anggota
</h5>

</div>

</div>

</a>

</div>

<div class="col-md-3">

<a href="buku/index.php"
class="text-decoration-none text-dark">

<div class="card menu-card shadow-sm card-hover">

<div class="card-body text-center">

<i class="bi bi-book-fill text-success icon-menu"></i>

<h5 class="mt-3">
Data Buku
</h5>

</div>

</div>

</a>

</div>

<div class="col-md-3">

<a href="peminjaman/index.php"
class="text-decoration-none text-dark">

<div class="card menu-card shadow-sm card-hover">

<div class="card-body text-center">

<i class="bi bi-journal-check text-info icon-menu"></i>

<h5 class="mt-3">
Peminjaman
</h5>

</div>

</div>

</a>

</div>

<div class="col-md-3">

<a href="pengembalian/index.php"
class="text-decoration-none text-dark">

<div class="card menu-card shadow-sm card-hover">

<div class="card-body text-center">

<i class="bi bi-arrow-repeat text-warning icon-menu"></i>

<h5 class="mt-3">
Pengembalian
</h5>

</div>

</div>

</a>

</div>

<div class="col-md-4">

<a href="laporan/index.php"
class="text-decoration-none text-dark">

<div class="card menu-card shadow-sm card-hover">

<div class="card-body text-center">

<i class="bi bi-file-earmark-text text-secondary icon-menu"></i>

<h5 class="mt-3">
Laporan
</h5>

</div>

</div>

</a>

</div>

<div class="col-md-4">

<a href="dashboard_grafik.php"
class="text-decoration-none text-dark">

<div class="card menu-card shadow-sm card-hover">

<div class="card-body text-center">

<i class="bi bi-bar-chart-fill text-success icon-menu"></i>

<h5 class="mt-3">
Grafik
</h5>

</div>

</div>

</a>

</div>

<div class="col-md-4">

<a href="logout.php"
class="text-decoration-none text-dark">

<div class="card menu-card shadow-sm card-hover">

<div class="card-body text-center">

<i class="bi bi-box-arrow-right text-danger icon-menu"></i>

<h5 class="mt-3">
Logout
</h5>

</div>

</div>

</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>