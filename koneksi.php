<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_uks"
);

if(!$koneksi){
    die("Koneksi gagal");
}

?>