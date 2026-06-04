<?php

include "koneksi.php";

if(isset($_POST['simpan'])){

    $nama_pasien = $_POST['nama_pasien'];
    $kelas = $_POST['kelas'];
    $keluhan = $_POST['keluhan'];
    $nama_nakes = $_POST['nama_nakes'];
    $tanggal = $_POST['tanggal'];

    mysqli_query(
        $koneksi,

        "INSERT INTO pasien_uks
        VALUES(
        '',
        '$nama_pasien',
        '$kelas',
        '$keluhan',
        '$nama_nakes',
        '$tanggal'
        )"
    );

    header("Location: tindakan.php");

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Simpan Pasien</title>

<style>

body{
    font-family:Arial;
    background:#dbeafe;
}

.box{
    width:450px;
    background:white;
    padding:30px;
    margin:50px auto;
    border-radius:15px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#2563eb;
}

input{
    width:100%;
    padding:12px;
    margin-top:12px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    margin-top:20px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:8px;
}

</style>

</head>

<body>

<div class="box">

<h2>FORM DATA PASIEN</h2>

<form method="POST">

<input type="text"
name="nama_pasien"
placeholder="Nama Pasien"
required>

<input type="text"
name="kelas"
placeholder="Kelas"
required>

<input type="text"
name="keluhan"
placeholder="Keluhan"
required>

<input type="text"
name="nama_nakes"
placeholder="Nama Nakes"
required>

<input type="date"
name="tanggal"
required>

<button type="submit"
name="simpan">

SIMPAN

</button>

</form>

</div>

</body>
</html>