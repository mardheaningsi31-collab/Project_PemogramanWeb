<?php

$conn = mysqli_connect(
    "sql107.infinityfree.com",
    "if0_43660423",
    "DheaSalsaPW",
    "if0_43660423_edupractice"
);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>