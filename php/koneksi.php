<?php

$host     = "localhost";
$user     = "root";
$password = "";
$database = "sekolah_dasar_pas"; 

$koneksi = mysqli_connect($host, $user, $password, $database);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
} else {
    // echo "Koneksi berhasil"; // bisa diaktifkan untuk testing
}
?>
