<?php
session_start();
include 'koneksi.php';

// Ambil data dari form login
$username = $_POST['username'];
$password = $_POST['password'];

// Cek apakah username dan password cocok di database
$query = "SELECT * FROM admin WHERE username = '$username' AND password = '$password'";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) > 0) {
    // Jika ditemukan, login berhasil
    $data = mysqli_fetch_assoc($result);

    // Simpan session login
    $_SESSION['login'] = true;
    $_SESSION['username'] = $data['username'];

    // Arahkan ke dashboard
    header("Location: ../dashboard.php");
    exit;
} else {
    // Jika login gagal
    echo "
        <script>
            alert('Login gagal! Username atau password salah.');
            window.location.href = '../login.php';
        </script>
    ";
}
?>
