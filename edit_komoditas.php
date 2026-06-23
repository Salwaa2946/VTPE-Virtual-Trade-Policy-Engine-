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
    header("Location: komoditas.php");
    exit;
}

$id = (int)$_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT *
     FROM komoditas
     WHERE komoditas_id='$id'"
);

$komoditas = mysqli_fetch_assoc($query);

if(!$komoditas){
    header("Location: komoditas.php");
    exit;
}

if(isset($_POST['update'])){

    $nama_komoditas = mysqli_real_escape_string(
        $conn,
        $_POST['nama_komoditas']
    );

    $kategori = mysqli_real_escape_string(
        $conn,
        $_POST['kategori']
    );

    $deskripsi = mysqli_real_escape_string(
        $conn,
        $_POST['deskripsi']
    );

    mysqli_query(
        $conn,
        "UPDATE komoditas
         SET
         nama_komoditas='$nama_komoditas',
         kategori='$kategori',
         deskripsi='$deskripsi'
         WHERE komoditas_id='$id'"
    );

    header("Location: komoditas.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Edit Komoditas</title>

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

    width:700px;

    margin:40px auto;

    background:white;

    padding:25px;

    border-radius:10px;

    box-shadow:0 2px 8px rgba(0,0,0,0.1);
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
textarea{

    width:100%;

    padding:10px;

    border:1px solid #ccc;

    border-radius:5px;
}

textarea{
    resize:vertical;
    min-height:120px;
}

button{

    margin-top:20px;

    background:#1d4fa8;

    color:white;

    border:none;

    padding:12px 20px;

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

    <h2>Edit Komoditas</h2>

    <form method="POST">

        <label>Nama Komoditas</label>

        <input
            type="text"
            name="nama_komoditas"
            value="<?= $komoditas['nama_komoditas']; ?>"
            required
        >

        <label>Kategori</label>

        <input
            type="text"
            name="kategori"
            value="<?= $komoditas['kategori']; ?>"
            required
        >

        <label>Deskripsi</label>

        <textarea
            name="deskripsi"
            required
        ><?= $komoditas['deskripsi']; ?></textarea>

        <button
            type="submit"
            name="update"
        >
            Update Komoditas
        </button>

    </form>

    <a
        href="komoditas.php"
        class="kembali"
    >
        ← Kembali ke Daftar Komoditas
    </a>

</div>

</body>
</html>