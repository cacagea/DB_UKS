<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM tindakan");

if(!$query){
    die("Query Error : " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tindakan Pasien</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, sans-serif;
        }

        body{
            background:linear-gradient(135deg,#bfdbfe,#dbeafe);
            padding:40px;
        }

        .container{
            width:95%;
            margin:auto;
            background:white;
            border-radius:20px;
            padding:30px;
            box-shadow:0 5px 15px rgba(0,0,0,0.2);
        }

        h1{
            text-align:center;
            color:#2563eb;
            margin-bottom:25px;
        }

        .btn{
            display:inline-block;
            padding:12px 20px;
            background:#2563eb;
            color:white;
            text-decoration:none;
            border-radius:10px;
            margin-bottom:20px;
            transition:0.3s;
        }

        .btn:hover{
            background:#1d4ed8;
        }

        table{
            width:100%;
            border-collapse:collapse;
            overflow:hidden;
            border-radius:15px;
        }

        th{
            background:#2563eb;
            color:white;
            padding:15px;
        }

        td{
            padding:12px;
            text-align:center;
            border-bottom:1px solid #ddd;
        }

        tr:hover{
            background:#f1f5f9;
        }

        .edit{
            background:#22c55e;
            padding:8px 12px;
            border-radius:8px;
            color:white;
            text-decoration:none;
        }

        .hapus{
            background:#ef4444;
            padding:8px 12px;
            border-radius:8px;
            color:white;
            text-decoration:none;
        }

    </style>

</head>
<body>

<div class="container">

    <h1>DATA TINDAKAN PASIEN</h1>

    <a href="tambah.php" class="btn">+ Tambah Data</a>

    <table>

        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Keluhan</th>
            <th>Nakes</th>
            <th>Tanggal</th>
            <th>Opsi</th>
            <th>Hapus</th>
        </tr>

        <?php
        $no = 1;

        while($data = mysqli_fetch_assoc($query)){
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= $data['nama']; ?></td>
            <td><?= $data['kelas']; ?></td>
            <td><?= $data['keluhan']; ?></td>
            <td><?= $data['nakes']; ?></td>
            <td><?= $data['tanggal']; ?></td>
            
               <td>

<select style="
padding:8px;
border-radius:8px;
border:1px solid #ccc;
">

    <option>-- Pilih --</option>

    <option>Pulang Kerumah</option>

    <option>Kembali Ke Kelas</option>

    <option>Mendapat Rujukan</option>

</select>

</td>

<td>

    <a href="hapus.php?id=<?= $data['id']; ?>" class="hapus">
        Hapus
    </a>
</td>
        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>