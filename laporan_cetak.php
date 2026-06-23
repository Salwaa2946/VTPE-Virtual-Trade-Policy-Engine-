
<?php

include 'config/koneksi.php';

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

$data = mysqli_query(
$conn,
"SELECT
n.nama_negara,
k.nama_komoditas,
p.total_ekspor,
p.total_impor,
p.pertumbuhan,
p.tahun
FROM perdagangan p
JOIN negara n
ON p.negara_id = n.negara_id
JOIN komoditas k
ON p.komoditas_id = k.komoditas_id
ORDER BY p.tahun DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Cetak Laporan VTPE</title>

<style>

body{
font-family:Arial,sans-serif;
padding:30px;
}

.judul{
text-align:center;
margin-bottom:30px;
}

.judul h1{
margin-bottom:10px;
}

.info{
display:grid;
grid-template-columns:1fr 1fr 1fr;
gap:20px;
margin-bottom:30px;
}

.card{
border:1px solid #ccc;
padding:15px;
text-align:center;
}

.card h3{
margin-bottom:10px;
}

table{
width:100%;
border-collapse:collapse;
margin-top:20px;
}

table th{
background:#2452a5;
color:white;
padding:10px;
border:1px solid #000;
}

table td{
padding:10px;
border:1px solid #000;
text-align:center;
}

.cetak{
margin-bottom:20px;
}

button{
padding:10px 20px;
background:#2452a5;
color:white;
border:none;
cursor:pointer;
}

@media print{

.cetak{
display:none;
}

body{
padding:0;
}

}

</style>

</head>

<body>

<div class="cetak">

<button onclick="window.print()">
Cetak / Simpan PDF
</button>

</div>

<div class="judul">

<h1>
LAPORAN PERDAGANGAN VTPE
</h1>

<p>
Tanggal Cetak :
<?= date('d-m-Y'); ?>
</p>

</div>

<div class="info">

<div class="card">

<h3>Total Ekspor</h3>

<h2>
<?= number_format($totalEkspor['total'] ?? 0); ?>
</h2>

</div>

<div class="card">

<h3>Total Impor</h3>

<h2>
<?= number_format($totalImpor['total'] ?? 0); ?>
</h2>

</div>

<div class="card">

<h3>Pertumbuhan</h3>

<h2>
<?= round($totalPertumbuhan['total'] ?? 0,2); ?>%
</h2>

</div>

</div>

<table>

<tr>

<th>Negara</th>
<th>Komoditas</th>
<th>Ekspor</th>
<th>Impor</th>
<th>Pertumbuhan</th>
<th>Tahun</th>

</tr>

<?php while($row = mysqli_fetch_assoc($data)){ ?>

<tr>

<td>
<?= $row['nama_negara']; ?>
</td>

<td>
<?= $row['nama_komoditas']; ?>
</td>

<td>
<?= number_format($row['total_ekspor']); ?>
</td>

<td>
<?= number_format($row['total_impor']); ?>
</td>

<td>
<?= $row['pertumbuhan']; ?>%
</td>

<td>
<?= $row['tahun']; ?>
</td>

</tr>

<?php } ?>

</table>

<br><br>

<p>
Laporan ini dihasilkan secara otomatis oleh sistem VTPE (Virtual Trade Policy Engine).
</p>

</body>
</html>

