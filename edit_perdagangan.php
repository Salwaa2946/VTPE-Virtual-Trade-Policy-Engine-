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
    header("Location: perdagangan.php");
    exit;
}

$id = (int)$_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT *
     FROM perdagangan
     WHERE perdagangan_id='$id'"
);

$perdagangan = mysqli_fetch_assoc($data);

if(!$perdagangan){
    header("Location: perdagangan.php");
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

if(isset($_POST['update'])){

    $negara_id = $_POST['negara_id'];
    $komoditas_id = $_POST['komoditas_id'];

    $total_ekspor = $_POST['total_ekspor'];
    $total_impor = $_POST['total_impor'];

    $pertumbuhan = $_POST['pertumbuhan'];

    $tahun = $_POST['tahun'];

    mysqli_query(
        $conn,
        "UPDATE perdagangan
         SET

         negara_id='$negara_id',
         komoditas_id='$komoditas_id',

         total_ekspor='$total_ekspor',
         total_impor='$total_impor',

         pertumbuhan='$pertumbuhan',

         tahun='$tahun'

         WHERE perdagangan_id='$id'"
    );

    header("Location: perdagangan.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Edit Perdagangan</title>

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
select{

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

    <h2>Edit Data Perdagangan</h2>

    <form method="POST">

        <label>Negara</label>

        <select
            name="negara_id"
            required
        >

            <?php while($n = mysqli_fetch_assoc($negara)){ ?>

            <option
                value="<?= $n['negara_id']; ?>"
                <?= ($perdagangan['negara_id'] == $n['negara_id']) ? 'selected' : ''; ?>
            >
                <?= $n['nama_negara']; ?>
            </option>

            <?php } ?>

        </select>

        <label>Komoditas</label>

        <select
            name="komoditas_id"
            required
        >

            <?php while($k = mysqli_fetch_assoc($komoditas)){ ?>

            <option
                value="<?= $k['komoditas_id']; ?>"
                <?= ($perdagangan['komoditas_id'] == $k['komoditas_id']) ? 'selected' : ''; ?>
            >
                <?= $k['nama_komoditas']; ?>
            </option>

            <?php } ?>

        </select>

        <label>Total Ekspor</label>

        <input
            type="number"
            name="total_ekspor"
            value="<?= $perdagangan['total_ekspor']; ?>"
            required
        >

        <label>Total Impor</label>

        <input
            type="number"
            name="total_impor"
            value="<?= $perdagangan['total_impor']; ?>"
            required
        >

        <label>Pertumbuhan (%)</label>

        <input
            type="number"
            step="0.01"
            name="pertumbuhan"
            value="<?= $perdagangan['pertumbuhan']; ?>"
            required
        >

        <label>Tahun</label>

        <input
            type="number"
            name="tahun"
            value="<?= $perdagangan['tahun']; ?>"
            required
        >

        <button
            type="submit"
            name="update"
        >
            Update Data
        </button>

    </form>

    <a
        href="perdagangan.php"
        class="kembali"
    >
        ← Kembali ke Data Perdagangan
    </a>

</div>

</body>
</html>