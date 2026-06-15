<?php
include "config/koneksi.php";

$query = mysqli_query($koneksi,"
SELECT
b.judul_buku,
COUNT(p.id_pinjam) as total
FROM buku b
LEFT JOIN peminjaman p
ON b.id_buku = p.id_buku
GROUP BY b.id_buku
ORDER BY total DESC
");

$judul = [];
$total = [];

while($row = mysqli_fetch_assoc($query)){
    $judul[] = $row['judul_buku'];
    $total[] = $row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Grafik Peminjaman Buku</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">
                Grafik Buku Terbanyak Dipinjam
            </h4>
        </div>

        <div class="card-body text-center">

            <div style="width:600px;height:400px;margin:auto;">
                <canvas id="grafik"></canvas>
            </div>

        </div>

        <div class="card-footer">

            <a href="dashboard.php"
                class="btn btn-secondary">
                🏠 Kembali ke Dashboard
            </a>

        </div>

    </div>

</div>

<script>

const ctx = document.getElementById('grafik');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: <?= json_encode($judul); ?>,

        datasets: [{

            label: 'Jumlah Peminjaman',

            data: <?= json_encode($total); ?>,

            backgroundColor: [
                '#0d6efd',
                '#198754',
                '#ffc107',
                '#dc3545',
                '#6f42c1',
                '#20c997',
                '#fd7e14'
            ]

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {

            y: {

                beginAtZero: true,

                ticks: {

                    stepSize: 1,

                    precision: 0

                }

            }

        },

        plugins: {

            legend: {

                position: 'bottom'

            }

        }

    }

});

</script>

</body>
</html>