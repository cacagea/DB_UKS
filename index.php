<?php

include "koneksi.php";

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM pasien_uks"
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Tindakan Pasien</title>

<style>

body{
    font-family:Arial;
    background:#dbeafe;
    padding:30px;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#2563eb;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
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

.opsi{
    display:flex;
    gap:20px;
    margin-top:30px;
}

.box{
    flex:1;
    background:#eff6ff;
    padding:20px;
    border-radius:10px;
    text-align:center;
}

.icon{
    font-size:40px;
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

<div class="card">

<h2>DATA TINDAKAN PASIEN</h2>

<table>

<tr>

<th>No</th>
<th>Nama</th>
<th>Kelas</th>
<th>Keluhan</th>
<th>Nakes</th>
<th>Tanggal</th>

</tr>

<?php
$no = 1;
$query = mysqli_query($koneksi,"SELECT * FROM pelayanan ORDER BY tanggal DESC") ;

while($d = mysqli_fetch_assoc($query)){

?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_pasien']; ?></td>

<td><?= $d['kelas']; ?></td>

<td><?= $d['keluhan']; ?></td>

<td><?= $d['nama_nakes']; ?></td>

<td><?= $d['tanggal']; ?></td>

<td>
    <td>
        
    <a href="hapus.php?id=<?=$data['id'];?>" onclick="return confirm('Yakin ingin hapus data?')">Hapus</a>
</td>

</tr>

<?php } ?>

</table>

<form action="index.php">

<div class="opsi">

<div class="box">

<div class="icon">🏠</div>

<h3>Pulang Ke Rumah</h3>

<input type="radio" name="tindakan">

</div>

<div class="box">

<div class="icon">📚</div>

<h3>Kembali Ke Kelas</h3>

<input type="radio" name="tindakan">

</div>

<div class="box">

<div class="icon">🏥</div>

<h3>Mendapat Rujukan</h3>

<input type="radio" name="tindakan">

</div>

</div>

<button type="submit">

💾 SIMPAN TINDAKAN

</button>

</form>

</div>

</body>
</html>