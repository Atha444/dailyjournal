CREATE DATABASE IF NOT EXISTS daily_journal;
USE daily_journal;

CREATE TABLE IF NOT EXISTS article (
  id INT AUTO_INCREMENT PRIMARY KEY,
  tanggal DATE NOT NULL,
  judul VARCHAR(150) NOT NULL,
  isi TEXT NOT NULL
);

ALTER TABLE article ADD COLUMN IF NOT EXISTS gambar VARCHAR(255) NOT NULL DEFAULT '';

INSERT INTO article (tanggal, judul, isi, gambar)
SELECT * FROM (
  SELECT '2026-12-27' AS tanggal, 'Pagi yang tenang' AS judul, 'Memulai hari dengan jalan santai dan secangkir teh.' AS isi, 'https://picsum.photos/seed/pagi/600/400' AS gambar
  UNION ALL SELECT '2026-12-28', 'Belajar jQuery AJAX', 'Mencoba memuat data tanpa reload halaman.', 'https://picsum.photos/seed/belajar/600/400'
  UNION ALL SELECT '2026-12-29', 'Catatan sore', 'Merapikan tugas dan menulis rencana untuk besok.', 'https://picsum.photos/seed/sore/600/400'
) AS contoh
WHERE NOT EXISTS (SELECT 1 FROM article);
