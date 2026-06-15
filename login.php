<?php
session_start();
include "config/koneksi.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi,
    "SELECT * FROM user
     WHERE username='$username'
     AND password='$password'");

    $cek = mysqli_num_rows($query);

    if($cek > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['login'] = true;
        $_SESSION['username'] = $data['username'];

        header("Location: dashboard.php");
    }
    else{
        echo "<script>
        alert('Login Gagal');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background-image: url('https://img.freepik.com/foto-premium/ilustrasi-kartun-interior-perpustakaan-dengan-rak-buku-kayu-kursi-nyaman-jendela-dan-tanaman_1022970-50634.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    height: 100vh;
}

.card{
    max-width: 450px;
    margin: auto;
    margin-top: 100px;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 15px;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
}

.card-header{
    text-align:center;
    font-size:24px;
    font-weight:bold;
}

</style>

</head>
<body>

<div class="container mt-5">

<div class="card">

<div class="card-header">
Login Perpustakaan
</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text"
name="username"
class="form-control">
</div>

<div class="mb-3">
<label>Password</label>
<input type="password"
name="password"
class="form-control">
</div>

<button
type="submit"
name="login"
class="btn btn-primary">
Login
</button>

</form>

</div>
</div>

</div>

</body>
</html>