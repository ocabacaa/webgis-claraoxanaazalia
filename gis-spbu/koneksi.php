<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "gis_spbu"
);

if(!$conn){
    die(mysqli_connect_error());
}