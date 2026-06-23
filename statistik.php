```php
<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include 'config/koneksi.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

/* CARD */

$totalEkspor = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(total_ekspor) total FROM perdagangan"
    )
);

$totalImpor = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(total_impor) total FROM perdagangan"
    )
);

$totalPertumbuhan = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT AVG(pertumbuhan) total FROM perdagangan"
    )
);

/* LINE CHART */

$lineData = mysqli_query(
    $conn,
    "SELECT
        tahun,
        SUM(total_ekspor) ekspor,
        SUM(total_impor) impor
     FROM perdagangan
     GROUP BY tahun
     ORDER BY tahun"
);

$label = [];
$ekspor = [];
$impor = [];

while($d = mysqli_fetch_assoc($lineData)){

    $label[] = $d['tahun'];
    $ekspor[] = (float)$d['ekspor'];
    $impor[] = (float)$d['impor'];

}

/* BAR EKSPOR */

$dataEkspor = mysqli_query(
    $conn,
    "SELECT
        n.nama_negara,
        SUM(p.total_ekspor) ekspor
     FROM perdagangan p
     JOIN negara n
     ON p.negara_id = n.negara_id
     GROUP BY n.nama_negara"
);

$negaraEkspor = [];
$nilaiEkspor = [];

while($e = mysqli_fetch_assoc($dataEkspor)){

    $negaraEkspor[] = $e['nama_negara'];
    $nilaiEkspor[] = (float)$e['ekspor'];

}

/* BAR IMPOR */

$dataImpor = mysqli_query(
    $conn,
    "SELECT
        n.nama_negara,
        SUM(p.total_impor) impor
     FROM perdagangan p
     JOIN negara n
     ON p.negara_id = n.negara_id
     GROUP BY n.nama_negara"
);

$negaraImpor = [];
$nilaiImpor = [];

while($i = mysqli_fetch_assoc($dataImpor)){

    $negaraImpor[] = $i['nama_negara'];
    $nilaiImpor[] = (float)$i['impor'];

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Statistik VTPE</title>

<link rel="stylesheet" href="assets/style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="sidebar">

    <div class="logo">
        VTPE
    </div>

    <a href="dashboard.php">Dashboard</a>
    <a href="statistik.php">Statistik</a>
    <a href="simulasi.php">Simulasi</a>
    <a href="tren_global.php">Tren Global</a>
    <a href="laporan.php">Laporan</a>
    <a href="admin.php">Admin</a>

</div>

<div class="main">

    <div class="header">

        <h2>
            STATISTIK PERDAGANGAN
        </h2>

        <div class="top-right">

            <div class="search-box">
                <input
                type="text"
                placeholder="Search.....">
            </div>

            <div class="user-icon">
                👤
            </div>

        </div>

    </div>

    <!-- CARD -->

    <div class="cards">

        <div class="card">

            <h3>Total Ekspor</h3>

            <h1>
                <?= number_format($totalEkspor['total'] ?? 0); ?>
            </h1>

        </div>

        <div class="card">

            <h3>Total Impor</h3>

            <h1>
                <?= number_format($totalImpor['total'] ?? 0); ?>
            </h1>

        </div>

        <div class="card">

            <h3>Pertumbuhan</h3>

            <h1>
                <?= round($totalPertumbuhan['total'] ?? 0,2); ?>%
            </h1>

        </div>

    </div>

    <!-- GRAFIK UTAMA -->

    <div class="box">

        <h3>
            Statistik Ekspor dan Impor
        </h3>

        <div class="chart-container">

            <canvas id="lineChart"></canvas>

        </div>

    </div>

    

    <!-- BAR CHART -->

    <div
    style="
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
    ">

        <div class="box">

            <h3>Ekspor per Negara</h3>

            <div class="chart-container">

                <canvas id="eksporChart"></canvas>

            </div>

        </div>

        <div class="box">

            <h3>Impor per Negara</h3>

            <div class="chart-container">

                <canvas id="imporChart"></canvas>

            </div>

        </div>

    </div>

    <!-- FILTER -->

<div
style="
display:flex;
justify-content:flex-end;
gap:10px;
">

<select
style="
padding:8px 12px;
border:none;
border-radius:5px;
">

<option>Tahun: Semua</option>

<?php

$tahunQuery = mysqli_query(
$conn,
"SELECT DISTINCT tahun
FROM perdagangan
ORDER BY tahun DESC"
);

while($t=mysqli_fetch_assoc($tahunQuery)){

?>

<option>
<?= $t['tahun']; ?>
</option>

<?php } ?>

</select>

<select
style="
padding:8px 12px;
border:none;
border-radius:5px;
">

<option>Negara: Semua</option>

<?php

$negaraQuery = mysqli_query(
$conn,
"SELECT *
FROM negara
ORDER BY nama_negara"
);

while($n=mysqli_fetch_assoc($negaraQuery)){

?>

<option>
<?= $n['nama_negara']; ?>
</option>

<?php } ?>

</select>

</div>
</div>

<script>

new Chart(
document.getElementById('lineChart'),
{
    type:'line',

    data:{
        labels: <?= json_encode($label); ?>,

        datasets:[

            {
                label:'Ekspor',
                data: <?= json_encode($ekspor); ?>,
                borderWidth:2
            },

            {
                label:'Impor',
                data: <?= json_encode($impor); ?>,
                borderWidth:2
            }

        ]
    },

    options:{
        responsive:true,
        maintainAspectRatio:false
    }

}
);

new Chart(
document.getElementById('eksporChart'),
{
    type:'bar',

    data:{
        labels: <?= json_encode($negaraEkspor); ?>,

        datasets:[

            {
                label:'Ekspor',
                data: <?= json_encode($nilaiEkspor); ?>,
                borderWidth:1
            }

        ]
    },

    options:{
        responsive:true,
        maintainAspectRatio:false
    }

}
);

new Chart(
document.getElementById('imporChart'),
{
    type:'bar',

    data:{
        labels: <?= json_encode($negaraImpor); ?>,

        datasets:[

            {
                label:'Impor',
                data: <?= json_encode($nilaiImpor); ?>,
                borderWidth:1
            }

        ]
    },

    options:{
        responsive:true,
        maintainAspectRatio:false
    }

}
);

</script>

</body>
</html>
```
