<?php include "auth.php"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daily Journal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .hero { background: #f8d7da; color: #212529; }
    .hero img { width: 100%; max-width: 450px; aspect-ratio: 2 / 3; object-fit: cover; object-position: center; }
    .card img { height: 200px; object-fit: cover; }
  </style>
</head>
<body>
  <nav class="navbar bg-body-tertiary sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">My Daily Journal</a>
      <div>
        <a class="nav-link d-inline me-3" href="#article">Article</a>
        <a class="nav-link d-inline me-3" href="#tulis">Tulis</a>
        <a class="nav-link d-inline me-3" href="#schedule">Schedule</a>
        <a class="nav-link d-inline me-3" href="logout.php">Logout</a>
        <button class="btn btn-dark btn-sm" data-tema="dark">Gelap</button><button class="btn btn-danger btn-sm" data-tema="light">Terang</button>
      </div>
    </div>
  </nav>

  <header class="hero py-5">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-md-8 order-2 order-md-1">
          <h1 class="display-4 fw-bold">Create Memories, Save Memories, Everyday</h1>
          <p class="display-6">Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali</p>
          <h6 id="waktu"></h6>
        </div>
        <div class="col-md-4 order-1 order-md-2 text-center">
          <img src="img/foto.jpg" alt="Foto saya">
        </div>
      </div>
    </div>
  </header>

  <main class="container py-5">
    <section id="article">
      <h2 class="text-center fw-bold mb-3">Article</h2>
      <div class="input-group mb-4">
        <input type="text" class="form-control" id="search" placeholder="Cari judul atau isi...">
        <button class="btn btn-danger" id="tombol">Cari</button>
      </div>
      <div id="hasil" class="row row-cols-1 row-cols-md-3 g-4"></div>
    </section>

    <section id="tulis" class="mt-5">
      <h2 class="fw-bold">Tulis catatan</h2>
      <form id="form" class="vstack gap-2">
        <input type="date" class="form-control" name="tanggal" required>
        <input type="text" class="form-control" name="judul" placeholder="Judul" maxlength="150" required>
        <textarea class="form-control" name="isi" rows="4" placeholder="Apa yang terjadi hari ini?" required></textarea>
        <input type="file" class="form-control" name="gambar" accept="image/jpeg,image/png">
        <button type="submit" class="btn btn-danger">Simpan</button>
        <span id="pesan"></span>
      </form>
    </section>

    <section id="schedule" class="mt-5 text-center">
      <h2 class="display-4 fw-bold mb-4">schedule</h2>
      <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 justify-content-center">
        <div class="col"><div class="card h-100">
          <div class="card-header bg-danger text-white py-3">SENIN</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Logika Informatika<br>07.00-09.30 | H.3.10</li>
            <li class="list-group-item">Sistem Operasi<br>09.30-12.00 | H.5.11</li>
            <li class="list-group-item">Keterampilan Interpersonal<br>12.30-14.10 | H.4.8</li>
            <li class="list-group-item">Pendidikan Kewarganegaraan<br>18.30-20.10 | Kulino</li>
          </ul>
        </div></div>
        <div class="col"><div class="card h-100">
          <div class="card-header bg-danger text-white py-3">SELASA</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Basis Data<br>07.00-08.40 | D.3.M</li>
            <li class="list-group-item">Pemrograman Berbasis Web<br>14.10-15.50 | D.2.K</li>
          </ul>
        </div></div>
        <div class="col"><div class="card h-100">
          <div class="card-header bg-danger text-white py-3">RABU</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Probabilitas dan Statistik<br>07.00-09.30 | H.5.11</li>
          </ul>
        </div></div>
        <div class="col"><div class="card h-100">
          <div class="card-header bg-danger text-white py-3">KAMIS</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">Rekayasa Perangkat Lunak<br>07.00-09.30 | H.3.1</li>
          </ul>
        </div></div>
        <div class="col align-self-start"><div class="card">
          <div class="card-header bg-danger text-white py-3">JUMAT</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">FREE</li>
          </ul>
        </div></div>
        <div class="col align-self-start"><div class="card">
          <div class="card-header bg-danger text-white py-3">SABTU</div>
          <ul class="list-group list-group-flush">
            <li class="list-group-item">FREE</li>
          </ul>
        </div></div>
      </div>
    </section>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>
    // Ambil data dari part.php (request POST) tanpa reload
    function tampilkan(keyword) {
      $.ajax({
        url: "part.php",
        type: "POST",
        data: { keyword: keyword },
        success: function (data) {
          $("#hasil").html(data);
        },
      });
    }

    tampilkan("");

    // Jam berjalan di bagian atas
    function jam() {
      const d = new Date();
      $("#waktu").text(d.getDate() + "/" + (d.getMonth() + 1) + "/" + d.getFullYear() + " " +
        d.getHours() + ":" + d.getMinutes() + ":" + d.getSeconds());
    }
    jam();
    setInterval(jam, 1000);

    // Tombol tema
    $("[data-tema]").on("click", function () {
      $("html").attr("data-bs-theme", $(this).data("tema"));
    });

    // Event klik tombol cari
    $("#tombol").on("click", function () {
      tampilkan($("#search").val());
    });

    // Form submit dengan AJAX
    $("#form").on("submit", function (e) {
      e.preventDefault();
      $.ajax({
        url: "simpan.php",
        type: "POST",
        data: new FormData(this),
        processData: false,
        contentType: false,
        success: function (pesan) {
          $("#pesan").text(pesan);
          $("#form")[0].reset();
          $("#search").val("");
          tampilkan("");
        },
        error: function (xhr) {
          $("#pesan").text(xhr.responseText || "Gagal menyimpan.");
        },
      });
    });
  </script>
</body>
</html>
