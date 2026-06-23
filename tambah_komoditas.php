<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include 'config/koneksi.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['simpan'])){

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
        "INSERT INTO komoditas
        (
            nama_komoditas,
            kategori,
            deskripsi
        )
        VALUES
        (
            '$nama_komoditas',
            '$kategori',
            '$deskripsi'
        )"
    );

    header("Location: komoditas.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Tambah Komoditas</title>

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

    <h2>Tambah Komoditas</h2>

    <form method="POST">

        <label>Nama Komoditas</label>

        <input
            type="text"
            name="nama_komoditas"
            required
        >

        <label>Kategori</label>

        <input
            type="text"
            name="kategori"
            required
        >

        <label>Deskripsi</label>

        <textarea
            name="deskripsi"
            required
        ></textarea>

        <button
            type="submit"
            name="simpan"
        >
            Simpan Komoditas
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