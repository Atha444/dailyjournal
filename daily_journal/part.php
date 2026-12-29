<?php
include "auth.php";
include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';
$cari = "%" . $keyword . "%";

$stmt = $conn->prepare("SELECT tanggal, judul, isi, gambar FROM article
                        WHERE judul LIKE ? OR isi LIKE ?
                        ORDER BY tanggal DESC, id DESC");
$stmt->bind_param("ss", $cari, $cari);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<p>Belum ada catatan yang cocok.</p>";
}

while ($row = $result->fetch_assoc()) {
    echo '<div class="col"><div class="card h-100">';
    if ($row['gambar'] != '') {
        echo '<img class="card-img-top" alt="" src="' . htmlspecialchars($row['gambar']) . '">';
    }
    echo '<div class="card-body">';
    echo '<h5 class="card-title">' . htmlspecialchars($row['judul']) . '</h5>';
    echo '<p class="card-text">' . nl2br(htmlspecialchars($row['isi'])) . '</p>';
    echo '</div><div class="card-footer small">' . date("d-m-Y", strtotime($row['tanggal'])) . '</div>';
    echo '</div></div>';
}
?>
