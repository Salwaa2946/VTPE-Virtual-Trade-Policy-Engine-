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

$totalEkspor = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(total_ekspor) AS total
         FROM perdagangan"
    )
);

$totalImpor = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT SUM(total_impor) AS total
         FROM perdagangan"
    )
);

$totalNegara = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT COUNT(*) AS total
         FROM negara"
    )
);

$totalPertumbuhan = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT AVG(pertumbuhan) AS total
         FROM perdagangan"
    )
);

$grafik = mysqli_query(
    $conn,
    "SELECT
        tahun,
        SUM(total_ekspor) AS ekspor,
        SUM(total_impor) AS impor
     FROM perdagangan
     GROUP BY tahun
     ORDER BY tahun ASC"
);

$label = [];
$ekspor = [];
$impor = [];

while($g = mysqli_fetch_assoc($grafik)){

    $label[] = $g['tahun'];
    $ekspor[] = (float)$g['ekspor'];
    $impor[] = (float)$g['impor'];

}

$dataTerbaru = mysqli_query(
    $conn,
    "SELECT
        p.*,
        n.nama_negara
     FROM perdagangan p
     JOIN negara n
     ON p.negara_id = n.negara_id
     ORDER BY p.perdagangan_id DESC
     LIMIT 5"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Dashboard VTPE</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        <h2>Dashboard VTPE</h2>

        <div>
            Halo,
            <?= $_SESSION['nama_admin']; ?>
        </div>

    </div>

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

            <h3>Negara Mitra</h3>

            <h1>
                <?= $totalNegara['total'] ?? 0; ?>
            </h1>

        </div>

        <div class="card">

            <h3>Pertumbuhan</h3>

            <h1>
                <?= round($totalPertumbuhan['total'] ?? 0,2); ?>%
            </h1>

        </div>

    </div>

    <div class="box">

        <h3>Tren Perdagangan Global</h3>

        <br>

        <canvas id="tradeChart"></canvas>

    </div>

    <div class="box">

        <h3>Data Perdagangan Terbaru</h3>

        <br>

        <table>

            <tr>

                <th>Negara</th>
                <th>Ekspor</th>
                <th>Impor</th>
                <th>Pertumbuhan</th>
                <th>Tahun</th>

            </tr>

            <?php while($d = mysqli_fetch_assoc($dataTerbaru)){ ?>

            <tr>

                <td>
                    <?= $d['nama_negara']; ?>
                </td>

                <td>
                    <?= number_format($d['total_ekspor']); ?>
                </td>

                <td>
                    <?= number_format($d['total_impor']); ?>
                </td>

                <td>
                    <?= $d['pertumbuhan']; ?>%
                </td>

                <td>
                    <?= $d['tahun']; ?>
                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<script>

new Chart(
document.getElementById('tradeChart'),
{
    type:'line',

    data:{
        labels:
        <?= json_encode($label); ?>,

        datasets:[

            {
                label:'Ekspor',
                data:
                <?= json_encode($ekspor); ?>,
                borderWidth:2
            },

            {
                label:'Impor',
                data:
                <?= json_encode($impor); ?>,
                borderWidth:2
            }

        ]
    },

    options:{
        responsive:true
    }
}
);

</script>

</body>
</html>

