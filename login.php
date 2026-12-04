<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query($conn,
        "SELECT * FROM user
        WHERE email = '$email'
        AND password = '$password'"
    );

    if(mysqli_num_rows($query) > 0){

        $data = mysqli_fetch_assoc($query);

        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        if($data['role'] == 'admin'){
            header("Location: dashboard_admin.php");
            exit;
        }else{
            header("Location: dashboard_mahasiswa.php");
            exit;
        }

    }else{
        echo "<script>alert('Email atau Password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>EduPractice</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#eef2f7;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.card{
    width:420px;
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,0.15);
}

h1{
    text-align:center;
    color:#1E3A5F;
    margin-bottom:10px;
}

.subtitle{
    text-align:center;
    color:#666;
    margin-bottom:25px;
}

label{
    display:block;
    margin-bottom:5px;
    color:#333;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:10px;
}

input:focus{
    outline:none;
    border-color:#1E3A5F;
}

button{
    width:100%;
    padding:12px;
    background:#1E3A5F;
    color:white;
    border:none;
    border-radius:10px;
    cursor:pointer;
    font-size:15px;
}

button:hover{
    background:#27476d;
}

.bawah{
    display:flex;
    justify-content:center;
    margin-top:18px;
}

.bawah a{
    text-decoration:none;
    color:#1E3A5F;
    font-size:14px;
    font-weight:bold;
}

</style>

</head>

<body>

<div class="card">

<h1>EduPractice</h1>

<p class="subtitle">
Portal Pengalaman Lapangan Kependidikan
</p>

<form method="POST">

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Password</label>
    <input type="password" name="password" required>

    <button type="submit" name="login">
        Login
    </button>

</form>

<div class="bawah">

    <a href="register_login_mahasiswa.php">
        Daftar Mahasiswa
    </a>

</div>

</div>

</body>
</html>