<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard SIM Akademik</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f4f7fb;
        }
        .hero {
            background: linear-gradient(to right, #0A2342, #154c79);
            color: white;
            padding: 60px 20px;
            border-radius: 10px;
            margin-bottom: 40px;
        }
        .card-hover:hover {
            transform: translateY(-6px);
            transition: 0.3s ease;
            box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        }
        footer {
            background: #0A2342;
            color: #ddd;
            padding: 12px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#0A2342;">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">SIM Akademik</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
            aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="prodi/index.php">Prodi</a></li>
        <li class="nav-item"><a class="nav-link" href="mahasiswa/index.php">Mahasiswa</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO SECTION -->
<div class="container mt-4">
    <div class="hero text-center shadow">
        <h1 class="fw-bold">Sistem Informasi Akademik</h1>
        <p class="lead mt-2">Pengelolaan data akademik kampus dengan mudah, cepat, dan profesional.</p>
    </div>

    <!-- DASHBOARD CARDS -->
    <div class="row justify-content-center">
        
        <!-- Card Prodi -->
        <div class="col-md-5 mb-4">
            <div class="card p-3 shadow-sm card-hover">
                <h4>📘 Program Studi</h4>
                <p class="text-muted">Kelola data program studi seperti tambah, ubah, dan hapus.</p>
                <a href="prodi/index.php" class="btn btn-primary w-100">Kelola Prodi</a>
            </div>
        </div>

        <!-- Card Mahasiswa -->
        <div class="col-md-5 mb-4">
            <div class="card p-3 shadow-sm card-hover">
                <h4>🎓 Mahasiswa</h4>
                <p class="text-muted">Kelola data mahasiswa lengkap beserta prodi dan status akademik.</p>
                <a href="mahasiswa/index.php" class="btn btn-success w-100">Kelola Mahasiswa</a>
            </div>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer class="text-center">
    © 2025 SIM Akademik — Dibuat untuk Tugas Pemrograman Web
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
