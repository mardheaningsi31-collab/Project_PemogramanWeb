<?php
session_start();

if(!isset($_SESSION['nama'])){
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

$nama = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Mahasiswa - EduPractice</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #f4f7fc;
    display: flex;
    height: 100vh;
    overflow: hidden;
}

/* SIDEBAR KIRI */
.sidebar {
    width: 260px;
    background: #ffffff;
    border-right: 1px solid #e5e7eb;
    display: flex;
    flex-direction: column;
    padding: 20px;
}

.sidebar-brand {
    margin-bottom: 30px;
    padding-left: 10px;
}

.sidebar-brand h2 {
    color: #1E3A5F;
    font-size: 22px;
}

.sidebar-brand p {
    color: #6b7280;
    font-size: 11px;
    margin-top: 2px;
}

.menu-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 15px;
    text-decoration: none;
    color: #4b5563;
    font-size: 14px;
    font-weight: 500;
    border-radius: 10px;
    transition: all 0.2s;
}

.menu-item:hover, .menu-item.active {
    background: #1E3A5F;
    color: white;
}

.menu-item.logout {
    margin-top: auto;
    background: #fff5f5;
    color: #ef4444;
}

.menu-item.logout:hover {
    background: #ef4444;
    color: white;
}

/* KONTEN UTAMA DI KANAN */
.main-content {
    flex: 1;
    padding: 30px;
    overflow-y: auto;
}

/* BANNER SELAMAT DATANG */
.welcome-card {
    background: white;
    padding: 25px 30px;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    margin-bottom: 25px;
}

.welcome-card h1 {
    color: #1E3A5F;
    font-size: 24px;
    margin-bottom: 5px;
}

.welcome-card p {
    color: #6b7280;
    font-size: 14px;
}

/* GRID KARTU INFORMASI */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.stat-card {
    background: white;
    padding: 20px 25px;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.03);
}

.stat-card p {
    color: #6b7280;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

.stat-card h3 {
    color: #111827;
    font-size: 24px;
}

/* SECTION BAWAH */
.section-box {
    background: white;
    padding: 25px 30px;
    border-radius: 16px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    margin-bottom: 20px;
}

.section-box h3 {
    color: #1E3A5F;
    font-size: 18px;
    margin-bottom: 15px;
}

.info-item {
    background: #f8fafc;
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 10px;
    font-size: 14px;
    color: #374151;
    border-left: 4px solid #1E3A5F;
}
</style>
</head>
<body>

    <!-- SIDEBAR MENU KIRI -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <h2>EduPractice</h2>
            <p>Portal PLK Sumatera Barat</p>
        </div>
        
        <ul class="menu-list">
            <li><a href="dashboard_mahasiswa.php" class="menu-item active">🏠 Dashboard</a></li>
            <li><a href="#" class="menu-item">🏫 Penempatan Sekolah</a></li>
            <li><a href="#" class="menu-item">📚 Panduan PLK</a></li>
            <li><a href="#" class="menu-item">✍️ Logbook Kegiatan</a></li>
            <li><a href="#" class="menu-item">👤 Profil Saya</a></li>
            <li><a href="login_mahasiswa.php" class="menu-item logout">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- KONTEN UTAMA KANAN -->
    <div class="main-content">
        <!-- Banner Selamat Datang -->
        <div class="welcome-card">
            <h1>Selamat Datang, <?= $nama; ?> 👋</h1>
            <p>Pantau lokasi penempatan sekolah PPL, unduh panduan, dan kelola laporan kegiatan PLK melalui dashboard EduPractice.</p>
        </div>

        <!-- 3 Kotak Ringkasan -->
        <div class="stats-grid">
            <div class="stat-card">
                <p>🏫 Status Penempatan</p>
                <h3 style="font-size: 18px; color: #2563eb;">Belum Ditentukan</h3>
            </div>
            <div class="stat-card">
                <p>📚 Total Panduan</p>
                <h3>3 Dokumen</h3>
            </div>
            <div class="stat-card">
                <p>✍️ Logbook Terkirim</p>
                <h3>0 Laporan</h3>
            </div>
        </div>

        <!-- Kotak Informasi / Pengumuman -->
        <div class="section-box">
            <h3>Pengumuman & Informasi PLK</h3>
            <div class="info-item">
                📢 Pembukaan PLK Tahun 2027 telah diumumkan oleh koordinator program. Silakan cek penempatan secara berkala.
            </div>
            <div class="info-item">
                📌 Panduan penulisan laporan harian dan format logbook terbaru sudah dapat diunduh pada menu Panduan PLK.
            </div>
        </div>
    </div>

</body>
</html>