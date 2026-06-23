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
    header("Location: user.php");
    exit;
}

$id = (int)$_GET['id'];

$data = mysqli_query(
    $conn,
    "SELECT *
     FROM pengguna
     WHERE user_id = '$id'"
);

$user = mysqli_fetch_assoc($data);

if(!$user){
    header("Location: user.php");
    exit;
}

if(isset($_POST['update'])){

    $nama = mysqli_real_escape_string(
        $conn,
        $_POST['nama_pengguna']
    );

    $email = mysqli_real_escape_string(
        $conn,
        $_POST['email']
    );

    $role = $_POST['role'];

    $status = $_POST['status'];

    mysqli_query(
        $conn,
        "UPDATE pengguna
         SET
         nama_pengguna='$nama',
         email='$email',
         role='$role',
         status='$status'
         WHERE user_id='$id'"
    );

    header("Location: user.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Edit User</title>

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

    <h2>Edit User</h2>

    <form method="POST">

        <label>Nama Pengguna</label>

        <input
            type="text"
            name="nama_pengguna"
            value="<?= $user['nama_pengguna']; ?>"
            required
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?= $user['email']; ?>"
            required
        >

        <label>Role</label>

        <select name="role">

            <option value="Analis"
            <?= ($user['role']=='Analis') ? 'selected' : ''; ?>>
                Analis
            </option>

            <option value="Pemerintah"
            <?= ($user['role']=='Pemerintah') ? 'selected' : ''; ?>>
                Pemerintah
            </option>

            <option value="Investor"
            <?= ($user['role']=='Investor') ? 'selected' : ''; ?>>
                Investor
            </option>

            <option value="Perusahaan"
            <?= ($user['role']=='Perusahaan') ? 'selected' : ''; ?>>
                Perusahaan
            </option>

        </select>

        <label>Status</label>

        <select name="status">

            <option value="Aktif"
            <?= ($user['status']=='Aktif') ? 'selected' : ''; ?>>
                Aktif
            </option>

            <option value="Nonaktif"
            <?= ($user['status']=='Nonaktif') ? 'selected' : ''; ?>>
                Nonaktif
            </option>

        </select>

        <button
            type="submit"
            name="update"
        >
            Update User
        </button>

    </form>

    <a
        href="user.php"
        class="kembali"
    >
        ← Kembali ke Daftar User
    </a>

</div>

</body>
</html>