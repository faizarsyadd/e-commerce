<?php
$host = "localhost";
$user = "root"; // Default user XAMPP
$pass = ""; // Kosongkan jika tidak ada password
$dbname = ""; // Ganti sesuai nama database Anda

// Membuat koneksi
$conn = new mysqli($host, $user, $pass, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
