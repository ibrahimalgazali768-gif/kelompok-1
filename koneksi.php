<?php
$host = "localhost";
$user = "root"; // Default XAMPP biasanya "root"
$pass = "";
$db_name = "apkikasi_mobil";

// Membuat koneksi
$con = new mysqli($host, $user, $pass, $db_name);

// Memeriksa koneksi
if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}


?>