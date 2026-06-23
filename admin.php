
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

$totalUser = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM pengguna"
));

$totalPerdagangan = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM perdagangan"
));

$totalNegara = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT COUNT(*) total
FROM negara"
));

/* DATA USER */

$dataUser = mysqli_query(
$conn,
"SELECT *
FROM pengguna
ORDER BY user_id DESC"
);

/* DATA PERDAGANGAN */

$dataPerdagangan = mysqli_query( $conn, "SELECT p.perdagangan_id, n.nama_negara, k.nama_komoditas, p.total_ekspor, p.total_impor, p.tahun FROM perdagangan p JOIN negara n ON p.negara_id=n.negara_id JOIN komoditas k ON p.komoditas_id=k.komoditas_id ORDER BY p.perdagangan_id DESC" );

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Admin VTPE</title>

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
font-size:25px;
font-weight:bold;
margin-bottom:50px;
}

.sidebar a{
display:block;
color:white;
text-decoration:none;
padding:14px;
margin-bottom:10px;
border-radius:8px;
font-weight:bold;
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
width:180px;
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

.container-box{
background:#d9d9d9;
padding:20px;
border-radius:12px;
}

.cards{
display:grid;
grid-template-columns:repeat(4,1fr);
gap:15px;
margin-bottom:20px;
}

.card{
background:white;
padding:20px;
border-radius:12px;
box-shadow:0 2px 10px rgba(0,0,0,.1);
}

.card h4{
font-size:13px;
color:#666;
margin-bottom:10px;
}

.card h2{
font-size:32px;
}

.section-title{
font-size:24px;
font-weight:bold;
margin-bottom:15px;
}

.btn{
background:#4d7df0;
color:white;
padding:8px 15px;
text-decoration:none;
border-radius:8px;
font-size:14px;
}

.btn-danger{
background:#ef4444;
}

table{
width:100%;
background:white;
border-collapse:collapse;
margin-top:10px;
margin-bottom:20px;
}

table th{
background:#f3f4f6;
padding:12px;
border:1px solid #ddd;
}

table td{
padding:12px;
border:1px solid #ddd;
text-align:center;
}

.activity{
background:white;
padding:20px;
border-radius:12px;
width:500px;
}

.activity-item{
margin-bottom:15px;
}

.activity-item b{
display:block;
margin-bottom:5px;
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

<h2>ADMIN</h2>

<div class="top-right">

<div class="search-box">
<input type="text" placeholder="Search.....">
</div>

<div class="user-icon">
👤
</div>

</div>

</div>

<div class="container-box">

<div class="cards">

<div class="card">
<h4>Total User</h4>
<h2><?= $totalUser['total']; ?></h2>
</div>

<div class="card">
<h4>Total Data Perdagangan</h4>
<h2><?= $totalPerdagangan['total']; ?></h2>
</div>

<div class="card">
<h4>Negara Terdaftar</h4>
<h2><?= $totalNegara['total']; ?></h2>
</div>

<div class="card">
<h4>Aktivitas Hari Ini</h4>
<h2>+12</h2>
</div>

</div>

<h3 style="margin-bottom:10px;">
Manajemen User
</h3>
<div style="text-align:right;margin-bottom:10px;"> <a href="tambah_user.php" class="btn"> + Tambah User </a> </div> <table> <tr> <th>Nama</th> <th>Email</th> <th>Role</th> <th>Status</th> <th>Aksi</th> </tr> <?php while($u=mysqli_fetch_assoc($dataUser)){ ?> <tr> <td><?= $u['nama_pengguna']; ?></td> <td><?= $u['email']; ?></td> <td><?= $u['role']; ?></td> <td><?= $u['status']; ?></td> <td> <a href="edit_user.php?id=<?= $u['user_id']; ?>" class="btn"> Edit </a> <a href="hapus_user.php?id=<?= $u['user_id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus user ini?')"> Hapus </a> </td> </tr> <?php } ?> </table>

<h3 style="margin-bottom:10px;">
Manajemen Data Perdagangan
</h3>

<div style="text-align:right;margin-bottom:10px;"> <a href="tambah_perdagangan.php" class="btn"> + Tambah Data </a> </div> <table> <tr> <th>Negara</th> <th>Komoditas</th> <th>Ekspor</th> <th>Impor</th> <th>Tahun</th> <th>Aksi</th> </tr> <?php while($p=mysqli_fetch_assoc($dataPerdagangan)){ ?> <tr> <td><?= $p['nama_negara']; ?></td> <td><?= $p['nama_komoditas']; ?></td> <td><?= number_format($p['total_ekspor']); ?></td> <td><?= number_format($p['total_impor']); ?></td> <td><?= $p['tahun']; ?></td> <td> <a href="edit_perdagangan.php?id=<?= $p['perdagangan_id']; ?>" class="btn"> Edit </a> <a href="hapus_perdagangan.php?id=<?= $p['perdagangan_id']; ?>" class="btn btn-danger" onclick="return confirm('Yakin hapus data perdagangan ini?')"> Hapus </a> </td> </tr> <?php } ?> </table>
<h3 style="margin-bottom:15px;">
Aktivitas Terbaru
</h3>

<div class="activity">

<div class="activity-item">
<b>Admin menambahkan negara baru</b>
1 jam yang lalu
</div>

<div class="activity-item">
<b>User mengupdate laporan</b>
2 jam yang lalu
</div>

<div class="activity-item">
<b>Admin menambahkan data perdagangan</b>
3 jam yang lalu
</div>

</div>

</div>

</div>

</body>
</html>
```
