<?php
include 'koneksi.php';

$nama     = $_POST['nama'];
$email    = $_POST['email'];
$password = $_POST['password'];
$role     = "mahasiswa";

/* cek email sudah ada atau belum */

$cek = mysqli_query($conn,
"SELECT * FROM user WHERE email='$email'");

if(mysqli_num_rows($cek) > 0){

    echo "
    <script>
        alert('Email sudah terdaftar!');
        window.location='register_mahasiswa.php';
    </script>
    ";

}else{

    mysqli_query($conn,"
        INSERT INTO user
        (
            nama,
            email,
            password,
            role
        )
        VALUES
        (
            '$nama',
            '$email',
            '$password',
            '$role'
        )
    ");

    echo "
    <script>
        alert('Registrasi berhasil!');
        window.location='login.php';
    </script>
    ";
}
?>