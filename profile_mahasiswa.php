
<?php
session_start();
include 'koneksi.php';

// CEK LOGIN
if (!isset($_SESSION['nama'])) {
    header("Location: login.php");
    exit;
}

$namaSession = $_SESSION['nama'];
$pesan = "";

// AMBIL DATA MAHASISWA
$stmt = mysqli_prepare($conn,
    "SELECT * FROM user WHERE nama = ? AND role = 'mahasiswa' LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "s", $namaSession);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

// CEK DATA
if (!$data) {
    die("Data mahasiswa tidak ditemukan. Silakan login kembali.");
}

// PROSES UPDATE PROFIL
if (isset($_POST['update'])) {

    $id = $data['id_user'];
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if ($nama == "" || $email == "") {
        $pesan = "Nama dan email tidak boleh kosong.";
    } else {

        // JIKA PASSWORD DIISI, PASSWORD IKUT DIUBAH
        if ($password != "") {

            $update = mysqli_prepare($conn,
                "UPDATE user SET nama=?, email=?, password=? WHERE id_user=? AND role='mahasiswa'"
            );

            mysqli_stmt_bind_param(
                $update, "sssi",
                $nama, $email, $password, $id
            );

        } else {

            $update = mysqli_prepare($conn,
                "UPDATE user SET nama=?, email=? WHERE id_user=? AND role='mahasiswa'"
            );

            mysqli_stmt_bind_param(
                $update, "ssi",
                $nama, $email, $id
            );
        }

        if (mysqli_stmt_execute($update)) {

            $_SESSION['nama'] = $nama;

            header("Location: profil_mahasiswa.php?berhasil=1");
            exit;

        } else {
            $pesan = "Profil gagal diperbarui.";
        }
    }
}

if (isset($_GET['berhasil'])) {
    $pesan = "Profil berhasil diperbarui!";
}

// AMBIL ULANG DATA TERBARU
$stmt = mysqli_prepare($conn,
    "SELECT * FROM user WHERE id_user = ? AND role = 'mahasiswa' LIMIT 1"
);

mysqli_stmt_bind_param($stmt, "i", $data['id_user']);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

$namaTampil = htmlspecialchars($data['nama'], ENT_QUOTES, 'UTF-8');
$emailTampil = htmlspecialchars($data['email'], ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Profil Mahasiswa - EduPractice</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: #F2F4F7;
    display: flex;
    min-height: 100vh;
}

/* SIDEBAR */
.sidebar {
    width: 260px;
    min-width: 260px;
    background: white;
    border-right: 1px solid #DCE3ED;
    padding: 25px;
}

.logo {
    color: #23406A;
    font-size: 30px;
    font-weight: bold;
    margin-bottom: 5px;
}

.subtitle {
    color: #777;
    font-size: 13px;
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
    font-size: 14px;
    font-weight: 500;
    white-space: nowrap;
    transition: .3s;
}

.menu a:hover,
.menu a.active {
    background: #23406A;
    color: white;
}

/* KONTEN */
.main {
    flex: 1;
    padding: 35px;
}

.card {
    background: white;
    padding: 30px;
    border-radius: 18px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.05);
}

.card h1 {
    color: #23406A;
    margin-bottom: 10px;
}

.card > p {
    color: #6D788C;
    margin-bottom: 25px;
}

/* INFORMASI PROFIL */
.profile-info {
    background: #EEF3FA;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 25px;
}

.profile-info p {
    color: #526078;
    margin: 10px 0;
    line-height: 1.5;
}

/* FORM */
form {
    display: grid;
    gap: 12px;
}

form label {
    color: #23406A;
    font-weight: 600;
    font-size: 14px;
}

input {
    width: 100%;
    padding: 13px;
    border: 1px solid #DCE3ED;
    border-radius: 10px;
    outline: none;
    font-size: 14px;
}

input:focus {
    border-color: #23406A;
}

button {
    background: #23406A;
    color: white;
    border: none;
    padding: 14px;
    border-radius: 10px;
    cursor: pointer;
    font-size: 15px;
    margin-top: 8px;
}

button:hover {
    background: #1C3152;
}

.pesan {
    background: #EEF3FA;
    color: #23406A;
    padding: 13px;
    border-radius: 10px;
    margin-bottom: 20px;
}

/* RESPONSIVE */
@media (max-width: 750px) {
    body {
        flex-direction: column;
    }

    .sidebar {
        width: 100%;
        min-width: 100%;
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
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">

    <div class="logo">EduPractice</div>
    <div class="subtitle">Portal Mahasiswa PLK</div>

    <div class="menu">
        <a href="dashboard_mahasiswa.php">🏠 Dashboard</a>

        <a href="informasi_mahasiswa.php">🏫 Penempatan Sekolah</a>

        <a href="panduan_mahasiswa.php">📘 Panduan PLK</a>

        <a href="dokumen_mahasiswa.php">📂 Logbook Kegiatan</a>

        <a href="profile_mahasiswa.php" class="active">👤 Profil Saya</a>

        <a href="logout.php">🚪 Logout</a>
    </div>

</div>

<!-- KONTEN UTAMA -->
<div class="main">

    <div class="card">

        <h1>Profil Mahasiswa</h1>

        <p>Informasi akun mahasiswa EduPractice.</p>

        <?php if ($pesan != ""): ?>
            <div class="pesan">
                <?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        <?php endif; ?>

        <div class="profile-info">

            <p>
                <strong>Nama:</strong>
                <?= $namaTampil; ?>
            </p>

            <p>
                <strong>Email:</strong>
                <?= $emailTampil; ?>
            </p>

            <p>
                <strong>Role:</strong>
                MAHASISWA
            </p>

        </div>

        <h3 style="color:#23406A; margin-bottom:18px;">
            Edit Profil
        </h3>

        <form method="POST">

            <label>Nama Lengkap</label>

            <input
                type="text"
                name="nama"
                value="<?= $namaTampil; ?>"
                required
            >

            <label>Email</label>

            <input
                type="email"
                name="email"
                value="<?= $emailTampil; ?>"
                required
            >

            <label>Password Baru</label>

            <input
                type="password"
                name="password"
                placeholder="Kosongkan jika tidak ingin mengubah password"
            >

            <button type="submit" name="update">
                Simpan Perubahan
            </button>

        </form>

    </div>

</div>

</body>
</html>
