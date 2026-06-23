<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include 'config/koneksi.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

$dataPerdagangan = mysqli_query(
    $conn,
    "SELECT

        p.perdagangan_id,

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

    ORDER BY p.perdagangan_id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Kelola Perdagangan</title>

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

.sidebar{
    width:230px;
    height:100vh;
    background:#1d4fa8;
    position:fixed;
    color:white;
    padding:20px;
}

.logo{
    text-align:center;
    font-size:28px;
    font-weight:bold;
    margin-bottom:50px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px;
    margin-bottom:10px;
    border-radius:5px;
}

.sidebar a:hover{
    background:#163d82;
}

.main{
    margin-left:230px;
    padding:25px;
}

.top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.btn{
    background:#1d4fa8;
    color:white;
    text-decoration:none;
    padding:10px 15px;
    border-radius:5px;
}

.btn:hover{
    background:#163d82;
}

.table-box{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#1d4fa8;
    color:white;
    padding:10px;
}

table td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

.edit{
    background:orange;
    color:white;
    padding:5px 10px;
    text-decoration:none;
    border-radius:5px;
}

.hapus{
    background:red;
    color:white;
    padding:5px 10px;
    text-decoration:none;
    border-radius:5px;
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

    <div class="top">

        <h2>Kelola Perdagangan</h2>

        <a
            href="tambah_perdagangan.php"
            class="btn"
        >
            + Tambah Perdagangan
        </a>

    </div>

    <div class="table-box">

        <table>

            <tr>

                <th>ID</th>
                <th>Negara</th>
                <th>Komoditas</th>
                <th>Total Ekspor</th>
                <th>Total Impor</th>
                <th>Pertumbuhan (%)</th>
                <th>Tahun</th>
                <th>Aksi</th>

            </tr>

            <?php while($data = mysqli_fetch_assoc($dataPerdagangan)){ ?>

            <tr>

                <td>
                    <?= $data['perdagangan_id']; ?>
                </td>

                <td>
                    <?= $data['nama_negara']; ?>
                </td>

                <td>
                    <?= $data['nama_komoditas']; ?>
                </td>

                <td>
                    <?= number_format($data['total_ekspor'],0,',','.'); ?>
                </td>

                <td>
                    <?= number_format($data['total_impor'],0,',','.'); ?>
                </td>

                <td>
                    <?= $data['pertumbuhan']; ?>
                </td>

                <td>
                    <?= $data['tahun']; ?>
                </td>

                <td>

                    <a
                        href="edit_perdagangan.php?id=<?= $data['perdagangan_id']; ?>"
                        class="edit"
                    >
                        Edit
                    </a>

                    <a
                        href="hapus_perdagangan.php?id=<?= $data['perdagangan_id']; ?>"
                        class="hapus"
                        onclick="return confirm('Yakin ingin menghapus data perdagangan ini?')"
                    >
                        Hapus
                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>