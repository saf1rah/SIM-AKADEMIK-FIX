<?php
include "../database.php";

// -----------------------
// BUILD FILTER DINAMIS
// -----------------------

$sql = "SELECT m.*, p.nama_prodi 
        FROM mahasiswa m 
        JOIN prodi p ON m.id_prodi = p.id_prodi
        WHERE 1";

$params = [];
$types = "";  // s = string, i = integer

// --- SEARCH (nama, nim, prodi, tahun, status) --- //
if (!empty($_GET['cari'])) {
    $sql .= " AND (m.nim LIKE ? OR m.nama LIKE ? OR p.nama_prodi LIKE ? OR m.tahun_masuk LIKE ? OR m.status LIKE ?)";
    $search = "%".$_GET['cari']."%";
    $params = array_merge($params, [$search, $search, $search, $search, $search]);
    $types .= "sssss";
}

// --- FILTER PRODI --- //
if (!empty($_GET['prodi'])) {
    $sql .= " AND m.id_prodi = ?";
    $params[] = $_GET['prodi'];
    $types .= "s";
}

// --- FILTER JENIS KELAMIN --- //
if (!empty($_GET['jk'])) {
    $sql .= " AND m.jenis_kelamin = ?";
    $params[] = $_GET['jk'];
    $types .= "s";
}

// --- FILTER STATUS --- //
if (!empty($_GET['status'])) {
    $sql .= " AND m.status = ?";
    $params[] = $_GET['status'];
    $types .= "s";
}

// --- FILTER TAHUN MASUK --- //
if (!empty($_GET['tahun_masuk'])) {
    $sql .= " AND m.tahun_masuk = ?";
    $params[] = $_GET['tahun_masuk'];
    $types .= "s";
}

// -----------------------
// EKSEKUSI QUERY
// -----------------------

$stmt = $conn->prepare($sql);

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <style>
        body { background-color: #f4f7fb; }
        .page-title { font-weight: bold; color: #0A2342; }
        .card-custom { border-radius: 10px; padding: 20px; }
        footer {
            background: #0A2342; color: #ddd; padding: 12px; margin-top: 40px; text-align: center;
        }
        .filter-button {
            cursor: pointer;
            font-size: 20px;
            padding: 6px 12px;
            border-radius: 8px;
        }
        .filter-button:hover { background-color: #edf3ff; }

        .avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #ddd;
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
        <li class="nav-item"><a class="nav-link" href="../prodi/index.php">Prodi</a></li>
        <li class="nav-item"><a class="nav-link active" href="index.php">Mahasiswa</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-4">

    <h2 class="page-title mb-4">🎓 Data Mahasiswa</h2>

    <div class="card shadow-sm card-custom">

        <!-- SEARCH + TOMBOL -->
        <div class="d-flex justify-content-between mb-3">

            <h5 class="m-0">Daftar Mahasiswa</h5>

            <!-- Search -->
            <form method="GET" class="d-flex me-2" role="search">
                <input type="text" name="cari" class="form-control me-2"
                       placeholder="Cari NIM / Nama / Prodi..."
                       value="<?= $_GET['cari'] ?? '' ?>">
                <button class="btn btn-outline-primary" type="submit">Cari</button>
            </form>

            <span class="filter-button" data-bs-toggle="collapse" data-bs-target="#filterPanel">⚙️</span>

            <a href="tambah.php" class="btn btn-success ms-2">+ Tambah</a>
        </div>

        <!-- COLLAPSIBLE FILTER -->
        <div class="collapse mb-3" id="filterPanel">
            <div class="card card-body border shadow-sm">

                <form method="GET" class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Prodi</label>
                        <select name="prodi" class="form-select">
                            <option value="">Semua Prodi</option>
                            <?php
                            $p = $conn->query("SELECT * FROM prodi");
                            while ($rowp = $p->fetch_assoc()):
                            ?>
                                <option value="<?= $rowp['id_prodi'] ?>" 
                                    <?= (($_GET['prodi'] ?? '') == $rowp['id_prodi'])?'selected':'' ?>>
                                    <?= $rowp['nama_prodi'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jk" class="form-select">
                            <option value="">Semua</option>
                            <option value="L" <?= (($_GET['jk'] ?? '')=='L')?'selected':'' ?>>Laki-laki</option>
                            <option value="P" <?= (($_GET['jk'] ?? '')=='P')?'selected':'' ?>>Perempuan</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua</option>
                            <option value="Aktif" <?= (($_GET['status'] ?? '')=='Aktif')?'selected':'' ?>>Aktif</option>
                            <option value="Cuti" <?= (($_GET['status'] ?? '')=='Cuti')?'selected':'' ?>>Cuti</option>
                            <option value="Lulus" <?= (($_GET['status'] ?? '')=='Lulus')?'selected':'' ?>>Lulus</option>
                            <option value="DO" <?= (($_GET['status'] ?? '')=='DO')?'selected':'' ?>>Drop Out</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Tahun Masuk</label>
                        <input type="number" name="tahun_masuk" class="form-control"
                               value="<?= $_GET['tahun_masuk'] ?? '' ?>">
                    </div>

                    <div class="col-md-12 mt-3 d-flex justify-content-end">
                        <button class="btn btn-primary me-2" type="submit">Terapkan Filter</button>
                        <a href="index.php" class="btn btn-secondary">Reset</a>
                    </div>

                </form>
            </div>
        </div>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Foto</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>JK</th>
                        <th>Tgl Lahir</th>
                        <th>Alamat</th>
                        <th>Prodi</th>
                        <th>Tahun</th>
                        <th>Status</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                if ($result->num_rows == 0):
                    echo "<tr><td colspan='10' class='text-muted'>Tidak ada data ditemukan.</td></tr>";
                endif;

                while ($row = $result->fetch_assoc()):
                    
                    $foto = "../uploads/mahasiswa/" . $row['foto'];
                    if ($row['foto'] == "" || !file_exists($foto)) {
                        $foto = "../uploads/mahasiswa/default.png";
                    }
                ?>
                    <tr>
                        <td><img src="<?= $foto ?>" class="avatar"></td>
                        <td><?= $row['nim'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['jenis_kelamin'] ?></td>
                        <td><?= $row['tanggal_lahir'] ?></td>
                        <td><?= $row['alamat'] ?></td>
                        <td><?= $row['nama_prodi'] ?></td>
                        <td><?= $row['tahun_masuk'] ?></td>
                        <td><?= $row['status'] ?></td>
                        <td>
                            <a href='edit.php?nim=<?= $row['nim'] ?>' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='hapus.php?nim=<?= $row['nim'] ?>'
                               class='btn btn-danger btn-sm'
                               onclick="return confirm('Yakin ingin menghapus data ini?');">
                                Hapus
                            </a>
                        </td>
                    </tr>

                <?php endwhile; ?>
                </tbody>

            </table>
        </div>

    </div>
</div>

<footer>
    © 2025 SIM Akademik — Data Mahasiswa
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
