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
"SELECT SUM(total_ekspor) total
FROM perdagangan"
));

$totalImpor = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(total_impor) total
FROM perdagangan"
));

$totalPertumbuhan = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT AVG(pertumbuhan) total
FROM perdagangan"
));

$dataLaporan = mysqli_query(
$conn,
"SELECT
n.nama_negara,
p.total_ekspor,
p.total_impor,
p.tahun
FROM perdagangan p
JOIN negara n
ON p.negara_id=n.negara_id
ORDER BY p.tahun DESC"
);

$grafik = mysqli_query(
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

while($g=mysqli_fetch_assoc($grafik)){
    $label[] = $g['tahun'];
    $ekspor[] = (float)$g['ekspor'];
    $impor[] = (float)$g['impor'];
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Laporan VTPE</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f3f4f6;
}

.sidebar{
width:170px;
height:100vh;
background:#2452a5;
position:fixed;
left:0;
top:0;
padding:20px;
}

.logo{
text-align:center;
color:white;
font-size:22px;
font-weight:bold;
margin-bottom:40px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:12px;
margin-bottom:10px;
border-radius:8px;
}

.sidebar a:hover{
background:rgba(255,255,255,.15);
}

.main{
margin-left:190px;
padding:25px;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:25px;
}

.top-right{
display:flex;
align-items:center;
gap:15px;
}

.search-box input{
padding:10px;
border:none;
border-radius:8px;
background:#e5e7eb;
}

.user-icon{
width:40px;
height:40px;
border-radius:50%;
background:#d1d5db;
display:flex;
justify-content:center;
align-items:center;
}

.box{
background:#d9d9d9;
padding:20px;
border-radius:12px;
margin-bottom:25px;
}

.cards{
display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-top:20px;
margin-bottom:20px;
}

.card{
background:white;
padding:25px;
border-radius:12px;
text-align:center;
box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.card h3{
margin-bottom:10px;
font-size:14px;
color:#666;
}

.card h1{
font-size:32px;
}

.chart-box{
background:white;
padding:15px;
border-radius:10px;
height:300px;
}

table{
width:100%;
background:white;
border-collapse:collapse;
margin-top:15px;
}

table th,
table td{
border:1px solid #ddd;
padding:12px;
text-align:center;
}

.btn{
background:#4d7df0;
color:white;
padding:12px 20px;
text-decoration:none;
border-radius:8px;
}

.filter{
display:flex;
gap:20px;
justify-content:space-between;
margin-bottom:20px;
}

.filter select{
padding:12px;
border:none;
border-radius:8px;
width:250px;
}

.note{
background:white;
padding:20px;
border-radius:10px;
margin-top:20px;
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">VTPE</div>

<a href="dashboard.php">Dashboard</a>
<a href="statistik.php">Statistik</a>
<a href="simulasi.php">Simulasi</a>
<a href="tren_global.php">Tren Global</a>
<a href="laporan.php">Laporan</a>
<a href="admin.php">Admin</a>

</div>

<div class="main">

<div class="header">

<h2>LAPORAN</h2>

<div class="top-right">

<div class="search-box">
<input type="text" placeholder="Search.....">
</div>

<div class="user-icon">
👤
</div>

</div>

</div>

<div class="box">

<div class="filter">

<select>
<option>Periode Bulanan</option>
<option>Periode Tahunan</option>
</select>

<select>

<option>Pilih Tahun</option>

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

<a
href="laporan_cetak.php"
target="_blank"
class="btn">
Export PDF
</a>
</a>

</div>

<h3>Ringkasan</h3>

<div class="cards">

<div class="card">
<h3>Total Ekspor</h3>
<h1><?= number_format($totalEkspor['total'] ?? 0); ?></h1>
</div>

<div class="card">
<h3>Total Impor</h3>
<h1><?= number_format($totalImpor['total'] ?? 0); ?></h1>
</div>

<div class="card">
<h3>Pertumbuhan</h3>
<h1><?= round($totalPertumbuhan['total'] ?? 0,2); ?>%</h1>
</div>

</div>

<h3>Grafik Perdagangan</h3>

<div class="chart-box">

<canvas id="laporanChart"></canvas>

</div>

<table>

<tr>
<th>Negara</th>
<th>Ekspor</th>
<th>Impor</th>
<th>Tahun</th>
</tr>

<?php while($d=mysqli_fetch_assoc($dataLaporan)){ ?>

<tr>

<td><?= $d['nama_negara']; ?></td>
<td><?= number_format($d['total_ekspor']); ?></td>
<td><?= number_format($d['total_impor']); ?></td>
<td><?= $d['tahun']; ?></td>

</tr>

<?php } ?>

</table>

<h3 style="margin-top:20px;">
Catatan
</h3>

<div class="note">

Terjadi peningkatan aktivitas perdagangan berdasarkan data yang tersimpan pada sistem VTPE.

</div>

</div>

</div>

<script>

new Chart(
document.getElementById('laporanChart'),
{
type:'bar',

data:{
labels:<?= json_encode($label); ?>,

datasets:[

{
label:'Ekspor',
data:<?= json_encode($ekspor); ?>
},

{
label:'Impor',
data:<?= json_encode($impor); ?>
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
