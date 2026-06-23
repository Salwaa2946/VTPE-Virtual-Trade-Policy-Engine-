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
    header("Location: negara.php");
    exit;
}

$id = (int)$_GET['id'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM negara
     WHERE negara_id='$id'"
);

$negara = mysqli_fetch_assoc($query);

if(!$negara){
    header("Location: negara.php");
    exit;
}

if(isset($_POST['update'])){

    $nama_negara = mysqli_real_escape_string(
        $conn,
        $_POST['nama_negara']
    );

    $kode_negara = mysqli_real_escape_string(
        $conn,
        $_POST['kode_negara']
    );

    $kawasan = mysqli_real_escape_string(
        $conn,
        $_POST['kawasan']
    );

    $mata_uang = mysqli_real_escape_string(
        $conn,
        $_POST['mata_uang']
    );

    mysqli_query(
        $conn,
        "UPDATE negara
         SET
         nama_negara='$nama_negara',
         kode_negara='$kode_negara',
         kawasan='$kawasan',
         mata_uang='$mata_uang'
         WHERE negara_id='$id'"
    );

    header("Location: negara.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Edit Negara</title>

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

    width:600px;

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

input{

    width:100%;

    padding:10px;

    border:1px solid #ccc;

    border-radius:5px;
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

    <h2>Edit Negara</h2>

    <form method="POST">

        <label>Nama Negara</label>

        <input
            type="text"
            name="nama_negara"
            value="<?= $negara['nama_negara']; ?>"
            required
        >

        <label>Kode Negara</label>

        <input
            type="text"
            name="kode_negara"
            value="<?= $negara['kode_negara']; ?>"
            required
        >

        <label>Kawasan</label>

        <input
            type="text"
            name="kawasan"
            value="<?= $negara['kawasan']; ?>"
            required
        >

        <label>Mata Uang</label>

        <input
            type="text"
            name="mata_uang"
            value="<?= $negara['mata_uang']; ?>"
            required
        >

        <button
            type="submit"
            name="update"
        >
            Update Negara
        </button>

    </form>

    <a
        href="negara.php"
        class="kembali"
    >
        ← Kembali ke Daftar Negara
    </a>

</div>

</body>
</html>