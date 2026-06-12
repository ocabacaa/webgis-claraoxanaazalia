<?php

include '../koneksi.php';

$query =
mysqli_query(
$conn,
"SELECT * FROM objek_peta"
);

$data = [];

while(
$row =
mysqli_fetch_assoc($query)
){

$data[] = $row;

}

echo json_encode($data);