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

$negara = mysqli_query(
    $conn,
    "SELECT *
     FROM negara
     ORDER BY nama_negara ASC"
);

$komoditas = mysqli_query(
    $conn,
    "SELECT *
     FROM komoditas
     ORDER BY nama_komoditas ASC"
);

$hasil = null;

if(isset($_POST['simulasi'])){

    $negara_id = $_POST['negara_id'];
    $komoditas_id = $_POST['komoditas_id'];
    $tarif = $_POST['tarif'];
    $tahun = $_POST['tahun'];

    $query = mysqli_query(
        $conn,
        "SELECT *
         FROM perdagangan
         WHERE negara_id='$negara_id'
         AND komoditas_id='$komoditas_id'
         AND tahun='$tahun'
         LIMIT 1"
    );

    $data = mysqli_fetch_assoc($query);

    if($data){

        $eksporAwal = $data['total_ekspor'];
        $imporAwal = $data['total_impor'];

        $eksporBaru =
        $eksporAwal -
        ($eksporAwal * $tarif / 100);

        $imporBaru =
        $imporAwal +
        ($imporAwal * $tarif / 200);

        $dampak =
        ($eksporBaru > $imporBaru)
        ? "Positif"
        : "Negatif";

        $hasil = [
            'ekspor' => $eksporBaru,
            'impor' => $imporBaru,
            'dampak' => $dampak
        ];

    }

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Simulasi VTPE</title>

<link rel="stylesheet" href="assets/style.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

.form-group input,
.form-group select{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
}

.btn-simulasi{
    background:#2452a5;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:8px;
    cursor:pointer;
}

.hasil-box{
    background:white;
    border-radius:10px;
    padding:20px;
    margin-top:20px;
}

.kesimpulan{
    background:white;
    border-radius:10px;
    padding:15px;
    margin-top:20px;
}

</style>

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

    <h2>SIMULASI KEBIJAKAN</h2>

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

<div class="box">

<form method="POST">

<div class="form-group">

<label>Tarif (%)</label>

<input
type="number"
name="tarif"
required>

</div>

<div class="form-grid">

<div class="form-group">

<label>Negara</label>

<select
name="negara_id"
required>

<option value="">
Pilih Negara
</option>

<?php while($n=mysqli_fetch_assoc($negara)){ ?>

<option value="<?= $n['negara_id']; ?>">

<?= $n['nama_negara']; ?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group">

<label>Komoditas</label>

<select
name="komoditas_id"
required>

<option value="">
Pilih Komoditas
</option>

<?php while($k=mysqli_fetch_assoc($komoditas)){ ?>

<option value="<?= $k['komoditas_id']; ?>">

<?= $k['nama_komoditas']; ?>

</option>

<?php } ?>

</select>

</div>

</div>

<div class="form-group">

<label>Tahun</label>

<input
type="number"
name="tahun"
required>

</div>

<button
type="submit"
name="simulasi"
class="btn-simulasi">

Jalankan Simulasi

</button>

</form>

<?php if($hasil){ ?>

<div class="hasil-box">

<h3>Hasil Simulasi</h3>

<br>

<div
style="
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
align-items:center;
">

<div>

<canvas id="simulasiChart"></canvas>

</div>

<div>

<p>
<b>Ekspor :</b>
<?= number_format($hasil['ekspor']); ?>
</p>

<br>

<p>
<b>Impor :</b>
<?= number_format($hasil['impor']); ?>
</p>

<br>

<p>
<b>Dampak Ekonomi :</b>
<?= $hasil['dampak']; ?>
</p>

</div>

</div>

</div>

<div class="kesimpulan">

<b>Kesimpulan</b>

<br><br>

<?php

if($hasil['dampak']=="Positif"){

echo "Kebijakan tarif memberikan dampak positif terhadap perdagangan berdasarkan hasil simulasi.";

}else{

echo "Kebijakan tarif memberikan dampak negatif terhadap perdagangan berdasarkan hasil simulasi.";

}

?>

</div>

<script>

new Chart(
document.getElementById('simulasiChart'),
{
type:'line',

data:{

labels:[
'Data Awal',
'Setelah Simulasi'
],

datasets:[

{
label:'Ekspor',
data:[
<?= $eksporAwal; ?>,
<?= $hasil['ekspor']; ?>
],
borderWidth:2
},

{
label:'Impor',
data:[
<?= $imporAwal; ?>,
<?= $hasil['impor']; ?>
],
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

<?php } ?>

</div>

</div>

</body>
</html>

