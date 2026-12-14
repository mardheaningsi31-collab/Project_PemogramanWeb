
<?php
session_start();
include 'koneksi.php';

// Cek session login mahasiswa
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Mahasiswa EduPractice</title>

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
    width:270px;
    background:white;
    padding:25px;
    border-right:1px solid #DCE3ED;
    flex-shrink:0;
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
    padding:14px 16px;
    border-radius:12px;
    margin-bottom:12px;
    border:1px solid #DCE3ED;
    transition:.3s;
    font-weight:500;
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
    padding:30px;
    min-width:0;
}

/* WELCOME */

.welcome{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

.welcome h1{
    color:#23406A;
    margin-bottom:8px;
}

.welcome p{
    color:#646E80;
    line-height:1.6;
}

/* QUICK MENU */

.box{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

.box h2{
    color:#23406A;
    margin-bottom:20px;
}

.quick-menu{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:20px;
}

.quick-card{
    background:#EEF3FA;
    border:1px solid #DCE3ED;
    padding:25px 20px;
    border-radius:16px;
    text-decoration:none;
    color:#23406A;
    transition:.3s;
    display:block;
}

.quick-card:hover{
    background:#DCE7F5;
    transform:translateY(-4px);
}

.quick-card .icon{
    font-size:35px;
    margin-bottom:15px;
}

.quick-card h3{
    margin-bottom:8px;
    font-size:18px;
}

.quick-card p{
    color:#646E80;
    font-size:13px;
    line-height:1.5;
}

/* INFORMATION */

.info{
    background:#EEF3FA;
    border-left:5px solid #23406A;
    padding:18px;
    border-radius:10px;
    color:#42506A;
    line-height:1.6;
}

/* RESPONSIVE */

@media(max-width:850px){
    body{
        flex-direction:column;
    }

    .sidebar{
        width:100%;
        border-right:none;
        border-bottom:1px solid #DCE3ED;
    }

    .menu{
        display:grid;
        grid-template-columns:repeat(2,1fr);
        gap:8px;
    }

    .menu a{
        margin-bottom:0;
    }

    .content{
        padding:20px;
    }
}

</style>
</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        <h2>EduPractice</h2>
        <p>Portal PLK Sumatera Barat</p>
    </div>

    <div class="menu">

        <a href="dashboard_mahasiswa.php" class="active">
            🏠 Dashboard
        </a>

        <a href="informasi_mahasiswa.php">
            🏫 Penempatan Sekolah
        </a>

        <a href="panduan_mahasiswa.php">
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

<!-- CONTENT -->

<div class="content">

    <div class="welcome">

        <h1>Selamat Datang, <?= htmlspecialchars($nama); ?> 👋</h1>

        <p>
            Selamat datang di Dashboard Mahasiswa EduPractice.
            Melalui halaman ini, kamu dapat melihat informasi
            penempatan sekolah, mempelajari panduan PLK,
            mengisi logbook kegiatan, dan mengelola profil.
        </p>

    </div>

    <!-- MENU CEPAT -->

    <div class="box">

        <h2>Menu Utama Mahasiswa</h2>

        <div class="quick-menu">

            <a href="informasi_mahasiswa.php" class="quick-card">

                <div class="icon">🏫</div>

                <h3>Penempatan Sekolah</h3>

                <p>
                    Lihat informasi sekolah tempat pelaksanaan PLK.
                </p>

            </a>

            <a href="panduan_mahasiswa.php" class="quick-card">

                <div class="icon">📚</div>

                <h3>Panduan PLK</h3>

                <p>
                    Pelajari panduan dan ketentuan selama kegiatan PLK.
                </p>

            </a>

            <a href="dokumen_mahasiswa.php" class="quick-card">

                <div class="icon">📄</div>

                <h3>Logbook Kegiatan</h3>

                <p>
                    Catat dan kelola kegiatan selama pelaksanaan PLK.
                </p>

            </a>

            <a href="profile_mahasiswa.php" class="quick-card">

                <div class="icon">👤</div>

                <h3>Profil Saya</h3>

                <p>
                    Lihat dan kelola informasi profil mahasiswa.
                </p>

            </a>

        </div>

    </div>

    <!-- INFORMASI -->

    <div class="box">

        <h2>Informasi Mahasiswa</h2>

        <div class="info">

            <strong>📢 Selamat Mengikuti Program PLK!</strong>

            <p style="margin-top:10px;">
                Pastikan kamu selalu membaca panduan PLK,
                memperhatikan informasi penempatan sekolah,
                dan mengisi logbook kegiatan secara rutin.
                Semangat menjalankan kegiatan PLK!
            </p>

        </div>

    </div>

</div>

</body>
</html>
