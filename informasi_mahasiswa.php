
<?php
session_start();
include 'koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

$nama = htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Informasi Mahasiswa - EduPractice</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    display: flex;
    background: #F2F4F7;
    color: #23406A;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    min-width: 260px;
    min-height: 100vh;
    background: white;
    padding: 25px;
    border-right: 1px solid #DCE3ED;
}

.sidebar h2 {
    font-size: 30px;
    margin-bottom: 5px;
}

.sidebar p {
    font-size: 13px;
    color: #777;
    margin-bottom: 35px;
}

.menu a {
    display: block;
    text-decoration: none;
    color: #23406A;
    background: #EEF3FA;
    padding: 14px 10px;
    border-radius: 12px;
    margin-bottom: 12px;
    border: 1px solid #DCE3ED;
    transition: .3s;
    font-size: 14px;
    font-weight: 500;
    white-space: nowrap;
}

.menu a:hover,
.menu a.active {
    background: #23406A;
    color: white;
}

/* KONTEN UTAMA */
.main {
    flex: 1;
    padding: 35px;
}

.header {
    background: white;
    padding: 35px;
    border-radius: 20px;
    margin-bottom: 30px;
    border: 1px solid #DCE3ED;
}

.header h1 {
    font-size: 28px;
    margin-bottom: 10px;
}

.header p {
    color: #777;
    font-size: 15px;
}

/* CONTAINER */
.container {
    background: white;
    padding: 35px;
    border-radius: 20px;
    border: 1px solid #DCE3ED;
}

.container h2 {
    margin-bottom: 30px;
    font-size: 23px;
}

/* KARTU INFORMASI */
.card-menu {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 25px;
}

.card {
    display: block;
    text-decoration: none;
    color: #23406A;
    background: #EEF3FA;
    padding: 30px 25px;
    border-radius: 20px;
    border: 1px solid #DCE3ED;
    transition: .3s;
}

.card:hover {
    transform: translateY(-5px);
    background: #E1EAF7;
}

.icon {
    font-size: 42px;
    margin-bottom: 20px;
}

.card h3 {
    margin-bottom: 12px;
    font-size: 19px;
}

.card p {
    color: #666;
    font-size: 14px;
    line-height: 1.7;
}

/* RESPONSIVE */
@media (max-width: 950px) {
    .card-menu {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 750px) {
    body {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        min-width: 100%;
        min-height: auto;
    }

    .menu {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .menu a {
        margin: 0;
        white-space: normal;
    }

    .main {
        padding: 20px;
    }

    .card-menu {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>EduPractice</h2>
    <p>Portal Mahasiswa PLK</p>

    <div class="menu">
        <a href="dashboard_mahasiswa.php">🏠 Dashboard</a>

        <a href="informasi_mahasiswa.php" class="active">
            🏫 Penempatan Sekolah
        </a>

        <a href="panduan_mahasiswa.php">📚 Panduan PLK</a>

        <a href="dokumen_mahasiswa.php">📄 Logbook Kegiatan</a>

        <a href="profile_mahasiswa.php">👤 Profil Saya</a>

        <a href="logout.php">🚪 Logout</a>
    </div>
</div>

<!-- KONTEN UTAMA -->
<div class="main">

    <div class="header">
        <h1>Informasi Mahasiswa</h1>
        <p>Selamat datang, <?= $nama; ?></p>
    </div>

    <div class="container">

        <h2>Menu Informasi Mahasiswa</h2>

        <div class="card-menu">

            <!-- SEKOLAH MITRA -->
            <a href="sekolah_mahasiswa.php" class="card">
                <div class="icon">🏫</div>
                <h3>Sekolah Mitra</h3>
                <p>
                    Lihat informasi sekolah mitra tempat
                    pelaksanaan PLK.
                </p>
            </a>

            <!-- INFORMASI PLK -->
            <a href="panduan_mahasiswa.php" class="card">
                <div class="icon">📢</div>
                <h3>Informasi PLK</h3>
                <p>
                    Lihat informasi dan panduan
                    pelaksanaan PLK.
                </p>
            </a>

            <!-- DOKUMEN PLK -->
            <a href="dokumen_mahasiswa.php" class="card">
                <div class="icon">📄</div>
                <h3>Dokumen PLK</h3>
                <p>
                    Lihat dokumen yang berkaitan
                    dengan kegiatan PLK.
                </p>
            </a>

        </div>

    </div>

</div>

</body>
</html>
