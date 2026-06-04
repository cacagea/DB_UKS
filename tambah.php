<?php
include 'koneksi.php';

if(isset($_POST['submit'])){

    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $keluhan = $_POST['keluhan'];
    $nakes = $_POST['nakes'];
    $tanggal = $_POST['tanggal'];

    mysqli_query($koneksi,
    "INSERT INTO tindakan (
    `nama`,`kelas`,`keluhan`,`nakes`,`tanggal`
    )

    VALUES(
    '$nama',
    '$kelas',
    '$keluhan',
    '$nakes',
    '$tanggal'
    )");

    echo "
    <script>
        alert('Data berhasil ditambah');
        window.location='tindakan.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>

    <style>

        body{
            background:#dbeafe;
            font-family:Arial;
        }

        .form{
            width:400px;
            background:white;
            margin:50px auto;
            padding:30px;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,0.2);
        }

        h2{
            text-align:center;
            color:#2563eb;
            margin-bottom:20px;
        }

        input{
            width:100%;
            padding:12px;
            margin-bottom:15px;
            border-radius:10px;
            border:1px solid #ccc;
        }

        button{
            width:100%;
            padding:12px;
            border:none;
            border-radius:10px;
            background:#2563eb;
            color:white;
            cursor:pointer;
        }

    </style>

</head>
<body>

<div class="form">

    <h2>Tambah Data Pasien</h2>

    <form method="POST">

        <input type="text" name="nama" placeholder="Nama" required>

        <input type="text" name="kelas" placeholder="Kelas" required>

        <input type="text" name="keluhan" placeholder="Keluhan" required>

        <input type="text" name="nakes" placeholder="Nama Nakes" required>

        <input type="date" name="tanggal" required>

        <button type="submit" name="submit">
            Simpan
        </button>

    </form>

</div>

</body>
</html>