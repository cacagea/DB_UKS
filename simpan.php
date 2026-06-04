<?php

$koneksi = mysqli_connect("localhost", "root", "", "ppk");

if(isset($_POST['simpan'])){

    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $keluhan = $_POST['keluhan'];
    $nama_nakes = $_POST['nama_nakes'];
    $tanggal = $_POST['tanggal'];

    mysqli_query($koneksi, "INSERT INTO pasien
    VALUES(
    '',
    '$nama',
    '$kelas',
    '$keluhan',
    '$nama_nakes',
    '$tanggal',
    ''
    )");

    header("Location:index.php");
}

?>