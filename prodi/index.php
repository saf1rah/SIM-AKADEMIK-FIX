<?php
include "../database.php";

// --- Ambil semua prodi menggunakan mysqli_stmt --- //
$stmt = $conn->prepare("SELECT id_prodi, nama_prodi FROM prodi ORDER BY nama_prodi ASC");
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Program Studi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body { background-color: #f4f6fa; }
        .page-title { font-weight: bold; color: #0A2342; }
        .prodi-card {
            border-radius: 12px;
            padding: 20px;
            transition: 0.2s;
            border: 2px solid #e3e8ef;
            background: #ffffff;
        }
        .prodi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0px 6px 15px rgba(0,0,0,0.1);
            border-color: #0A2342;
        }
        .prodi-icon {
            font-size: 40px;
            color: #0A2342;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color:#0A2342;">
  <div class="container">
    <a class="navbar-brand fw-bold" href="../index.php">SIM Akademik</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="index.php">Prodi</a></li>
        <li class="nav-item"><a class="nav-link" href="../mahasiswa/index.php">Mahasiswa</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">

    <h2 class="page-title mb-4">🏫 Daftar Program Studi</h2>

    <div class="row g-4">
        <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-4">
            <div class="prodi-card shadow-sm h-100">

                <div class="d-flex align-items-center">
                    <div class="prodi-icon me-3">🎓</div>

                    <div>
                        <h5 class="mb-1"><?= $row['nama_prodi'] ?></h5>
                        <small class="text-muted">ID: <?= $row['id_prodi'] ?></small>
                    </div>
                </div>

            </div>
        </div>
        <?php endwhile; ?>
    </div>

</div>

<footer class="mt-5 text-center text-white py-3" style="background-color:#0A2342;">
    © 2025 SIM Akademik — Program Studi
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
