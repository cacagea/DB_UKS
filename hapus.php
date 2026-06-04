<?php

include "koneksi.php";

// mengambil id dari URL
$id = $_GET['id'];

// query hapus data
mysqli_query(
    $koneksi,
    "DELETE FROM tindakan WHERE id='$id'"
);

// kembali ke halaman utama
header("Location: tindakan.php");

?>