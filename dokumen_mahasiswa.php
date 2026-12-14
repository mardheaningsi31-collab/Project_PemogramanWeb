<?php

include 'koneksi.php';

$dataDokumen = mysqli_query($conn,
"SELECT * FROM dokumen ORDER BY nama_dokumen");

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Logbook Kegiatan</title>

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
    border-radius:12px;
    margin-bottom:10px;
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
    margin-bottom:25px;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

.header h1{
    color:#23406A;
    margin-bottom:5px;
}

.header p{
    color:#6D788C;
}

.table-box{
    background:white;
    border-radius:18px;
    padding:25px;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

.table-box h2{
    color:#23406A;
    margin-bottom:15px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#23406A;
    color:white;
    padding:14px;
    text-align:left;
}

td{
    padding:14px;
    border-bottom:1px solid #E4EAF2;
}

tr:hover{
    background:#F7F9FC;
}

.btn-download{
    background:#23406A;
    color:white;
    text-decoration:none;
    padding:8px 12px;
    border-radius:8px;
}

.btn-download:hover{
    background:#1C3152;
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

<a href="sekolah_mahasiswa.php">
🏫 Sekolah Mitra
</a>

<a href="panduan_mahasiswa.php">
📚 Panduan PLK
</a>

<a href="dokumen.php" class="active">
📄 Logbook Kegiatan
</a>

<a href="profile_mahasiswa.php">
👤 Profil Saya
</a>

<a href="logout.php">
🚪 Logout
</a>

</div>

</div>

<div class="content">

<div class="header">

<h1>Logbook Kegiatan</h1>

<p>
Silakan unduh dokumen yang diperlukan untuk kegiatan PLK.
</p>

</div>

<div class="table-box">

<h2>Daftar Dokumen</h2>

<table>

<tr>
<th>Nama Dokumen</th>
<th>File</th>
<th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($dataDokumen)){ ?>

<tr>

<td><?= $row['nama_dokumen']; ?></td>

<td><?= $row['file_dokumen']; ?></td>

<td>

<a
href="dokumen/<?= $row['file_dokumen']; ?>"
class="btn-download"
download>

Download PDF

</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>