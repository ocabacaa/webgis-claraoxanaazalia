<?php

session_start();

if(!isset($_SESSION['role'])){

    header("Location: ../index.php");
    exit;
}

if($_SESSION['role'] != 'admin'){

    header("Location: ../index.php");
    exit;
}

include '../config/koneksi.php';

$id = intval($_GET['id']);

mysqli_query($conn,
"DELETE FROM laporan
WHERE id='$id'");

header("Location: validasi.php");

?>