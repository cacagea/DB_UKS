<?php

include "koneksi.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $koneksi,

        "SELECT * FROM users
        WHERE username='$username'
        AND password='$password'"
    );

    $cek = mysqli_num_rows($query);

    if($cek > 0){

        header("Location: simpan_pasien.php");
        exit;

    }else{

        echo "Login Gagal";

    }

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Login</title>

<style>

body{
    font-family:Arial;
    background:#dff7f8;

    display:flex;
    justify-content:center;
    align-items:center;

    height:100vh;
    margin:0;
}

.box{
    width:400px;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
}

input{
    width:100%;
    padding:12px;
    margin-top:10px;
}

button{
    width:250px;
    padding:12px;
    margin-top:20px;

    display:block;
    margin-left:auto;
    margin-right:auto;

    background:#4e73df;
    color:white;
    border:none;
    border-radius:5px;
}

</style>

</head>

<body>

<div class="box">

<h2>FORM LOGIN</h2>

<form method="POST">

<input type="text"
name="username"
placeholder="Username"
required>

<input type="password"
name="password"
placeholder="Password"
required>

<button type="submit"
name="login">

Login

</button>

</form>

</div>

</body>
</html>