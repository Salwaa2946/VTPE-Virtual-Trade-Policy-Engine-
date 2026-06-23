<?php

error_reporting(E_ALL);
ini_set('display_errors',1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include 'config/koneksi.php';

$error = "";

if(isset($_POST['login'])){

    $username = mysqli_real_escape_string(
        $conn,
        $_POST['username']
    );

    $password = md5($_POST['password']);

    $query = mysqli_query(
        $conn,
        "SELECT * FROM admin
         WHERE username='$username'
         AND password='$password'"
    );

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['admin_id'] = $data['admin_id'];
        $_SESSION['nama_admin'] = $data['nama_admin'];
        $_SESSION['level_akses'] = $data['level_akses'];

        mysqli_query(
            $conn,
            "UPDATE admin
             SET last_login = NOW()
             WHERE admin_id='".$data['admin_id']."'"
        );

        header("Location: dashboard.php");
        exit;

    }else{

        $error = "Username atau Password salah!";

    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Login VTPE</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            background:#f5f7fb;
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .login-box{

            width:400px;

            background:white;

            padding:30px;

            border-radius:10px;

            box-shadow:0 0 15px rgba(0,0,0,0.1);

        }

        h2{
            text-align:center;
            margin-bottom:20px;
            color:#1d4fa8;
        }

        label{
            display:block;
            margin-bottom:5px;
            margin-top:15px;
        }

        input{

            width:100%;

            padding:10px;

            border:1px solid #ccc;

            border-radius:5px;

        }

        button{

            width:100%;

            padding:12px;

            border:none;

            background:#1d4fa8;

            color:white;

            margin-top:20px;

            border-radius:5px;

            cursor:pointer;

        }

        button:hover{
            background:#153d85;
        }

        .error{

            background:#ffdddd;

            color:red;

            padding:10px;

            margin-bottom:10px;

            border-radius:5px;

        }

    </style>

</head>

<body>

<div class="login-box">

    <h2>VTPE Login</h2>

    <?php if($error != ""){ ?>

        <div class="error">
            <?= $error ?>
        </div>

    <?php } ?>

    <form method="POST">

        <label>Username</label>

        <input
            type="text"
            name="username"
            required
        >

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <button
            type="submit"
            name="login"
        >
            Login
        </button>

    </form>

</div>

</body>
</html>