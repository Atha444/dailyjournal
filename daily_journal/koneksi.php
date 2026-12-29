<?php
// Pengaturan bawaan XAMPP: user root, tanpa password
$conn = new mysqli("localhost", "root", "", "daily_journal");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
