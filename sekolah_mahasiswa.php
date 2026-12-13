
<?php
session_start();
include 'koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

$nama = htmlspecialchars($_SESSION['nama'], ENT_QUOTES, 'UTF-8');

// AMBIL DATA SEKOLAH
$dataSekolah = mysqli_query($conn,
    "SELECT * FROM sekolah ORDER BY nama_sekolah ASC"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sekolah Mitra - EduPractice</title>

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

/* KOTAK SEKOLAH */

.sekolah-box{
    background:white;
    padding:22px 25px;
    border-radius:18px;
    box-shadow:0 3px 10px rgba(0,0,0,0.04);
}

.sekolah-box h2{
    color:#23406A;
    font-size:23px;
    margin-bottom:18px;
}

/* DAFTAR SEKOLAH */

.sekolah-list{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:18px;
}

.sekolah-card{
    background:#EEF3FA;
    border:1px solid #DCE3ED;
    border-radius:15px;
    padding:22px;
    transition:.3s;
}

.sekolah-card:hover{
    background:#E5EDF8;
    transform:translateY(-3px);
    box-shadow:0 4px 12px rgba(35,64,106,0.08);
}

.sekolah-icon{
    font-size:32px;
    margin-bottom:12px;
}

.sekolah-card h3{
    color:#23406A;
    font-size:19px;
    margin-bottom:12px;
}

.info{
    margin-bottom:10px;
    color:#646E80;
    font-size:14px;
    line-height:1.6;
}

.info strong{
    color:#23406A;
}

.deskripsi{
    margin-top:14px;
    padding-top:12px;
    border-top:1px solid #D5DFED;
}

.deskripsi p{
    color:#646E80;
    font-size:14px;
    line-height:1.7;
    white-space:pre-line;
}

.label{
    color:#23406A;
    font-weight:600;
    margin-bottom:5px;
}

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

@media(max-width:1050px){
    .sekolah-list{
        grid-template-columns:1fr;
    }
}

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

    .sekolah-box{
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

        <a href="informasi_mahasiswa.php" class="active">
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

<!-- BAGIAN TENGAH -->

<div class="content">

    <div class="header">

        <h1>Sekolah Mitra</h1>

        <p>
            Selamat datang, <?= $nama; ?> 👋
            Berikut merupakan daftar sekolah mitra yang
            tersedia untuk pelaksanaan Praktik Lapangan
            Kependidikan.
        </p>

    </div>

    <div class="sekolah-box">

        <h2>Daftar Sekolah Mitra</h2>

        <div class="sekolah-list">

            <?php if(mysqli_num_rows($dataSekolah) > 0){ ?>

                <?php while($row = mysqli_fetch_assoc($dataSekolah)){ ?>

                    <div class="sekolah-card">

                        <div class="sekolah-icon">
                            🏫
                        </div>

                        <h3>
                            <?= htmlspecialchars($row['nama_sekolah'], ENT_QUOTES, 'UTF-8'); ?>
                        </h3>

                        <div class="info">
                            <strong>Alamat:</strong><br>
                            <?= nl2br(htmlspecialchars($row['alamat'], ENT_QUOTES, 'UTF-8')); ?>
                        </div>

                        <div class="info">
                            <strong>Jenjang:</strong>
                            <?= htmlspecialchars($row['jenjang'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>

                        <div class="info">
                            <strong>Kuota:</strong>
                            <?= htmlspecialchars($row['kuota'], ENT_QUOTES, 'UTF-8'); ?> mahasiswa
                        </div>

                        <div class="info">
                            <strong>Kontak:</strong>
                            <?= htmlspecialchars($row['kontak'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>

                        <div class="deskripsi">

                            <div class="label">
                                Deskripsi Sekolah
                            </div>

                            <p>
                                <?= htmlspecialchars($row['deskripsi'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                        </div>

                        <div class="deskripsi">

                            <div class="label">
                                Fasilitas Sekolah
                            </div>

                            <p>
                                <?= htmlspecialchars($row['fasilitas'], ENT_QUOTES, 'UTF-8'); ?>
                            </p>

                        </div>

                    </div>

                <?php } ?>

            <?php } else { ?>

                <div class="kosong">
                    Belum ada data sekolah mitra yang ditambahkan oleh admin.
                </div>

            <?php } ?>

        </div>

    </div>

</div>

</body>
</html>
