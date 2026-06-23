<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include 'config/koneksi.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

$pengguna = mysqli_query(
    $conn,
    "SELECT *
     FROM pengguna
     ORDER BY nama_pengguna ASC"
);

if(isset($_POST['simpan'])){

    $user_id = !empty($_POST['user_id'])
        ? $_POST['user_id']
        : "NULL";

    $admin_id = $_SESSION['admin_id'];

    $judul_laporan = mysqli_real_escape_string(
        $conn,
        $_POST['judul_laporan']
    );

    $jenis_laporan = mysqli_real_escape_string(
        $conn,
        $_POST['jenis_laporan']
    );

    $isi_laporan = mysqli_real_escape_string(
        $conn,
        $_POST['isi_laporan']
    );

    mysqli_query(
        $conn,
        "INSERT INTO laporan
        (
            user_id,
            admin_id,
            judul_laporan,
            isi_laporan,
            jenis_laporan
        )
        VALUES
        (
            $user_id,
            '$admin_id',
            '$judul_laporan',
            '$isi_laporan',
            '$jenis_laporan'
        )"
    );

    header("Location: laporan.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Tambah Laporan</title>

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
width:800px;
margin:40px auto;
background:white;
padding:25px;
border-radius:10px;
box-shadow:0 2px 8px rgba(0,0,0,.1);
}

h2{
margin-bottom:20px;
}

label{
display:block;
margin-top:15px;
margin-bottom:5px;
}

input,
select,
textarea{

width:100%;
padding:10px;
border:1px solid #ccc;
border-radius:5px;

}

textarea{
min-height:200px;
resize:vertical;
}

button{

margin-top:20px;
padding:12px 20px;
background:#1d4fa8;
color:white;
border:none;
border-radius:5px;
cursor:pointer;

}

button:hover{
background:#163d82;
}

.kembali{

display:inline-block;
margin-top:20px;
text-decoration:none;
color:#1d4fa8;

}

</style>

</head>

<body>

<div class="container">

<h2>Tambah Laporan</h2>

<form method="POST">

<label>Pengguna (Opsional)</label>

<select name="user_id">

<option value="">
Tidak Ada
</option>

<?php while($p = mysqli_fetch_assoc($pengguna)){ ?>

<option value="<?= $p['user_id']; ?>">

<?= $p['nama_pengguna']; ?>

</option>

<?php } ?>

</select>

<label>Judul Laporan</label>

<input
type="text"
name="judul_laporan"
required
>

<label>Jenis Laporan</label>

<input
type="text"
name="jenis_laporan"
required
>

<label>Isi Laporan</label>

<textarea
name="isi_laporan"
required
></textarea>

<button
type="submit"
name="simpan"
>
Simpan Laporan
</button>

</form>

<a
href="laporan.php"
class="kembali"
>
← Kembali ke Daftar Laporan
</a>

</div>

</body>
</html>