<?php

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

include 'config/koneksi.php';

if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit;
}

$dataUser = mysqli_query(
    $conn,
    "SELECT *
     FROM pengguna
     ORDER BY user_id DESC"
);

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Kelola User</title>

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

        <h2>Kelola User</h2>

        <a
            href="tambah_user.php"
            class="btn"
        >
            + Tambah User
        </a>

    </div>

    <div class="table-box">

        <table>

            <tr>

                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Tanggal Daftar</th>
                <th>Aksi</th>

            </tr>

            <?php while($user = mysqli_fetch_assoc($dataUser)){ ?>

            <tr>

                <td>
                    <?= $user['user_id']; ?>
                </td>

                <td>
                    <?= $user['nama_pengguna']; ?>
                </td>

                <td>
                    <?= $user['email']; ?>
                </td>

                <td>
                    <?= $user['role']; ?>
                </td>

                <td>
                    <?= $user['status']; ?>
                </td>

                <td>
                    <?= $user['tanggal_daftar']; ?>
                </td>

                <td>

                    <a
                        href="edit_user.php?id=<?= $user['user_id']; ?>"
                        class="edit"
                    >
                        Edit
                    </a>

                    <a
                        href="hapus_user.php?id=<?= $user['user_id']; ?>"
                        class="hapus"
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