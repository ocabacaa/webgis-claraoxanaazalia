<?php

include '../koneksi.php';

$id = $_POST['id'];

mysqli_query(

$conn,

"DELETE FROM objek_peta

WHERE id='$id'"

);