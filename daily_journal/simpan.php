<?php
include "auth.php";
include "koneksi.php";

$tanggal = $_POST['tanggal'] ?? '';
$judul = trim($_POST['judul'] ?? '');
$isi = trim($_POST['isi'] ?? '');

if ($tanggal == '' || $judul == '' || $isi == '') {
    http_response_code(400);
    exit("Data belum lengkap.");
}

// Foto bersifat opsional, hanya JPG/PNG
$gambar = '';
if (!empty($_FILES['gambar']['name'])) {
    $info = @getimagesize($_FILES['gambar']['tmp_name']);
    $jenis = ['image/jpeg' => 'jpg', 'image/png' => 'png'];
    if (!$info || !isset($jenis[$info['mime']])) {
        http_response_code(400);
        exit("Foto harus JPG atau PNG.");
    }
    $gambar = "uploads/" . uniqid() . "." . $jenis[$info['mime']];
    if (!move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . "/" . $gambar)) {
        http_response_code(500);
        exit("Foto gagal diunggah.");
    }
}

$stmt = $conn->prepare("INSERT INTO article (tanggal, judul, isi, gambar) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $tanggal, $judul, $isi, $gambar);

if ($stmt->execute()) {
    echo "Catatan tersimpan.";
} else {
    http_response_code(500);
    echo "Gagal menyimpan.";
}
?>
