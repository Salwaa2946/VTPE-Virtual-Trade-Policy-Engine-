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

/* DATA TABEL */

$dataGlobal = mysqli_query(
$conn,
"SELECT
n.nama_negara,
SUM(p.total_ekspor) ekspor,
SUM(p.total_impor) impor,
AVG(p.pertumbuhan) pertumbuhan
FROM perdagangan p
JOIN negara n
ON p.negara_id=n.negara_id
GROUP BY n.nama_negara
ORDER BY ekspor DESC"
);

/* DATA PIE CHART */

$dataKomoditas = mysqli_query(
$conn,
"SELECT
k.nama_komoditas,
COUNT(*) total
FROM perdagangan p
JOIN komoditas k
ON p.komoditas_id=k.komoditas_id
GROUP BY k.nama_komoditas"
);

$labelKomoditas = [];
$nilaiKomoditas = [];

while($k=mysqli_fetch_assoc($dataKomoditas)){

    $labelKomoditas[] = $k['nama_komoditas'];
    $nilaiKomoditas[] = (int)$k['total'];

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Tren Global VTPE</title>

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
        TREN GLOBAL
    </h2>

<div class="top-right">

    <!-- TAHUN -->

    <select>

        <option>Semua Tahun</option>

        <?php

        $tahunList = mysqli_query(
        $conn,
        "SELECT DISTINCT tahun
         FROM perdagangan
         ORDER BY tahun DESC"
        );

        while($t=mysqli_fetch_assoc($tahunList)){

        ?>

        <option>
            <?= $t['tahun']; ?>
        </option>

        <?php } ?>

    </select>

    <!-- NEGARA -->

    <select>

        <option>Semua Negara</option>

        <?php

        $negaraList = mysqli_query(
        $conn,
        "SELECT *
         FROM negara
         ORDER BY nama_negara ASC"
        );

        while($n=mysqli_fetch_assoc($negaraList)){

        ?>

        <option>
            <?= $n['nama_negara']; ?>
        </option>

        <?php } ?>

    </select>

    <!-- KOMODITAS -->

    <select>

        <option>Semua Komoditas</option>

        <?php

        $komoditasList = mysqli_query(
        $conn,
        "SELECT *
         FROM komoditas
         ORDER BY nama_komoditas ASC"
        );

        while($k=mysqli_fetch_assoc($komoditasList)){

        ?>

        <option>
            <?= $k['nama_komoditas']; ?>
        </option>

        <?php } ?>

    </select>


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

<div class="box">

<table>

<tr>

<th>Negara</th>
<th>Ekspor</th>
<th>Impor</th>
<th>Pertumbuhan</th>

</tr>

<?php while($row=mysqli_fetch_assoc($dataGlobal)){ ?>

<tr>

<td>
<?= $row['nama_negara']; ?>
</td>

<td>
<?= number_format($row['ekspor']); ?>
</td>

<td>
<?= number_format($row['impor']); ?>
</td>

<td>
<?= round($row['pertumbuhan'],2); ?>%
</td>

</tr>

<?php } ?>

</table>

<br>

<h3>
Komoditas Utama
</h3>

<div
style="
background:white;
padding:20px;
border-radius:10px;
width:400px;
height:400px;
">

<canvas id="pieChart"></canvas>

</div>

</div>

</div>

<script>

new Chart(
document.getElementById('pieChart'),
{
type:'pie',

data:{

labels:
<?= json_encode($labelKomoditas); ?>,

datasets:[

{

data:
<?= json_encode($nilaiKomoditas); ?>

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
