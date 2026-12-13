
<?php
session_start();
include 'koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

$nama = htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8');

// AMBIL DATA PANDUAN
$dataPanduan = mysqli_query($conn,
    "SELECT * FROM panduan ORDER BY id_panduan DESC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Panduan PLK - EduPractice</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:#F2F4F7;
    display:flex;
    min-height:100vh;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    min-width:260px;
    background:white;
    padding:25px;
    border-right:1px solid #DCE3ED;
}

.logo{
    text-align:center;
    margin-bottom:35px;
}

.logo h2{
    color:#23406A;
    font-size:30px;
}

.logo p{
    color:#7D869B;
    font-size:13px;
    margin-top:5px;
}

.menu a{
    display:block;
    text-decoration:none;
    color:#23406A;
    background:#EEF3FA;
    padding:14px 10px;
    border-radius:12px;
    margin-bottom:12px;
    border:1px solid #DCE3ED;
    transition:.3s;
    font-size:14px;
    font-weight:500;
    white-space:nowrap;
}

.menu a:hover{
    background:#DCE7F5;
}

.menu .active{
    background:#23406A;
    color:white;
}

/* CONTENT */

.content{
    flex:1;
    min-width:0;
    padding:25px;
}

/* HEADER */

.header{
    background:white;
    padding:22px 25px;
    border-radius:18px;
    margin-bottom:20px;
    box-shadow:0 3px 10px rgba(0,0,0,0.04);
}

.header h1{
    color:#23406A;
    font-size:30px;
    margin-bottom:7px;
}

.header p{
    color:#646E80;
    font-size:15px;
    line-height:1.6;
}

/* KOTAK PANDUAN */

.panduan-box{
    background:white;
    padding:22px 25px;
    border-radius:18px;
    box-shadow:0 3px 10px rgba(0,0,0,0.04);
}

.panduan-box h2{
    color:#23406A;
    font-size:23px;
    margin-bottom:18px;
}

/* KARTU PANDUAN */

.panduan-list{
    display:grid;
    grid-template-columns:1fr;
    gap:16px;
}

.panduan-card{
    background:#EEF3FA;
    border:1px solid #DCE3ED;
    border-radius:15px;
    padding:22px;
}

.panduan-card h3{
    color:#23406A;
    font-size:19px;
    margin-bottom:12px;
}

.panduan-card p{
    color:#646E80;
    font-size:15px;
    line-height:1.7;
    white-space:pre-line;
}

/* JIKA BELUM ADA PANDUAN */

.kosong{
    background:#EEF3FA;
    border:1px solid #DCE3ED;
    border-radius:15px;
    padding:25px;
    text-align:center;
    color:#646E80;
    font-size:15px;
}

/* RESPONSIVE */

@media(max-width:750px){

    body{
        flex-direction:column;
    }

    .sidebar{
        width:100%;
        min-width:0;
        padding:20px;
    }

    .menu{
        display:grid;
        grid-template-columns:repeat(2,1fr);
        gap:10px;
    }

    .menu a{
        margin:0;
        white-space:normal;
    }

    .content{
        padding:18px;
    }

    .header h1{
        font-size:25px;
    }

    .panduan-box{
        padding:20px;
    }
}

</style>
</head>

<body>

<!-- SIDEBAR KIRI -->

<div class="sidebar">

    <div class="logo">
        <h2>EduPractice</h2>
        <p>Portal PLK Sumatera Barat</p>
    </div>

    <div class="menu">

        <a href="dashboard_mahasiswa.php">
            🏠 Dashboard
        </a>

        <a href="informasi_mahasiswa.php">
            🏫 Penempatan Sekolah
        </a>

        <a href="panduan_mahasiswa.php" class="active">
            📚 Panduan PLK
        </a>

        <a href="dokumen_mahasiswa.php">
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

<!-- BAGIAN TENGAH -->

<div class="content">

    <div class="header">

        <h1>Panduan PLK</h1>

        <p>
            Selamat datang, <?= $nama; ?> 👋
            Halaman ini berisi panduan pelaksanaan
            Praktik Lapangan Kependidikan yang dapat
            dibaca sebagai pedoman selama kegiatan PLK.
        </p>

    </div>

    <div class="panduan-box">

        <h2>Daftar Panduan PLK</h2>

        <div class="panduan-list">

            <?php if(mysqli_num_rows($dataPanduan) > 0){ ?>

                <?php while($row = mysqli_fetch_assoc($dataPanduan)){ ?>

                    <div class="panduan-card">

                        <h3>
                            <?= htmlspecialchars($row['judul'], ENT_QUOTES, 'UTF-8'); ?>
                        </h3>

                        <p><?= htmlspecialchars($row['isi'], ENT_QUOTES, 'UTF-8'); ?></p>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="kosong">
                    Belum ada panduan PLK yang ditambahkan oleh admin.
                </div>

            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>
