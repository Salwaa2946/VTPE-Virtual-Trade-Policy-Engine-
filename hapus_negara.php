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

$cek = mysqli_query(
    $conn,
    "SELECT *
     FROM negara
     WHERE negara_id='$id'"
);

if(mysqli_num_rows($cek) == 0){
    header("Location: negara.php");
    exit;
}

mysqli_query(
    $conn,
    "DELETE FROM negara
     WHERE negara_id='$id'"
);

header("Location: negara.php");
exit;

?>