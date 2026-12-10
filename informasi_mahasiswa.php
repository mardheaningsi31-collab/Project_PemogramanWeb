<?php

include 'koneksi.php';

$dataInformasi = mysqli_query($conn,
"SELECT * FROM informasi
ORDER BY tanggal DESC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Informasi PLK</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#F2F5F9;
    display:flex;
    min-height:100vh;
}

.sidebar{
    width:260px;
    background:white;
    border-right:1px solid #DDE4EE;
    padding:25px;
}

.logo{
    text-align:center;
    margin-bottom:35px;
}

.logo h2{
    color:#23406A;
}

.logo p{
    color:#7D879B;
    font-size:13px;
}

.menu a{
    display:block;
    text-decoration:none;
    background:#EEF3FA;
    color:#23406A;
    padding:14px;
    margin-bottom:10px;
    border-radius:12px;
    border:1px solid #DDE4EE;
}

.menu a:hover{
    background:#DDE8F5;
}

.active{
    background:#23406A !important;
    color:white !important;
}

.content{
    flex:1;
    padding:30px;
}

.header{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
    margin-bottom:25px;
}

.header h1{
    color:#23406A;
}

.header p{
    color:#6D788C;
    margin-top:5px;
}

.info-card{
    background:white;
    padding:25px;
    border-radius:18px;
    margin-bottom:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

.info-card h3{
    color:#23406A;
    margin-bottom:10px;
}

.tanggal{
    color:#7D879B;
    font-size:13px;
    margin-bottom:12px;
}

.isi{
    color:#4B5563;
    line-height:1.6;
}

</style>

</head>

<body>

<div class="sidebar">

<div class="logo">
<h2>EduPractice</h2>
<p>Portal PLK Mahasiswa</p>
</div>

<div class="menu">

<a href="dashboard_mahasiswa.php">
🏠 Dashboard
</a>

<a href="sekolah.php">
🏫 Sekolah Mitra
</a>

<a href="panduan.php">
📚 Panduan PLK
</a>

<a href="dokumen.php">
📄 Dokumen PLK
</a>

<a href="informasi.php" class="active">
📣 Informasi PLK
</a>

<a href="profil.php">
👤 Profil Saya
</a>

<a href="logout.php">
🚪 Logout
</a>

</div>

</div>

<div class="content">

<div class="header">

<h1>Informasi PLK</h1>

<p>
Berisi pengumuman dan informasi