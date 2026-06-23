<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include 'config/koneksi.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location: laporan.php");
    exit;
}

$id = (int)$_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT
        l.*,
        p.nama_pengguna,
        a.nama_admin
     FROM laporan l

     LEFT JOIN pengguna p
     ON l.user_id = p.user_id

     LEFT JOIN admin a
     ON l.admin_id = a.admin_id

     WHERE l.laporan_id='$id'"
);

$laporan = mysqli_fetch_assoc($query);

if(!$laporan){
    header("Location: laporan.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Detail Laporan</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f4f4f4;
}

.container{

width:900px;

margin:40px auto;

background:white;

padding:25px;

border-radius:10px;

box-shadow:0 2px 8px rgba(0,0,0,.1);

}

h2{
margin-bottom:20px;
color:#1d4fa8;
}

.info{

margin-bottom:20px;

padding:15px;

background:#f7f7f7;

border-radius:8px;

}

.info p{
margin-bottom:10px;
}

.isi{

padding:20px;

background:#fafafa;

border-radius:8px;

line-height:1.8;

text-align:justify;

}

.kembali{

display:inline-block;

margin-top:20px;

padding:10px 15px;

background:#1d4fa8;

color:white;

text-decoration:none;

border-radius:5px;

}

.kembali:hover{
background:#163d82;
}

</style>

</head>

<body>

<div class="container">

<h2>
<?= $laporan['judul_laporan']; ?>
</h2>

<div class="info">

<p>
<b>Jenis Laporan :</b>
<?= $laporan['jenis_laporan']; ?>
</p>

<p>
<b>Tanggal :</b>
<?= $laporan['tanggal_laporan']; ?>
</p>

<p>
<b>Pengguna :</b>
<?= $laporan['nama_pengguna'] ?? '-'; ?>
</p>

<p>
<b>Admin :</b>
<?= $laporan['nama_admin'] ?? '-'; ?>
</p>

</div>

<div class="isi">

<?= nl2br($laporan['isi_laporan']); ?>

</div>

<a
href="laporan.php"
class="kembali"
>
Kembali ke Daftar Laporan
</a>

</div>

</body>
</html>