<?php
include "../database.php";

// --- AMBIL DATA MAHASISWA DENGAN PREPARED STATEMENT --- //
$nim = $_GET['nim'];

$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE nim = ?");
$stmt->bind_param("s", $nim);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    die("Data mahasiswa tidak ditemukan.");
}

$error = "";

// -------------------- PROSES UPDATE -------------------- //
if (isset($_POST['submit'])) {

    $nama   = $_POST['nama'];
    $jk     = $_POST['jenis_kelamin'];
    $tgl    = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $prodi  = $_POST['id_prodi'];
    $tahun  = $_POST['tahun_masuk'];
    $status = $_POST['status'];

    // Validasi Nama
    if (!preg_match("/^[A-Za-z\s]+$/", $nama)) {
        $error = "Nama hanya boleh berisi huruf dan spasi!";
    }

    // ------------------- PROSES FOTO ------------------- //
    $fotoBaru = $data['foto']; // Default tetap foto lama

    if ($_FILES['foto']['name'] != "") {

        $allowed  = ["jpg", "jpeg", "png"];
        $filename = $_FILES['foto']['name'];
        $filesize = $_FILES['foto']['size'];
        $ext      = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $error = "Format foto harus JPG atau PNG!";
        } elseif ($filesize > 500000) {
            $error = "Ukuran foto maksimal 500 KB!";
        } else {

            // Hapus foto lama kalau bukan default
            if ($data['foto'] != "default.png") {
                $oldPath = "../uploads/mahasiswa/" . $data['foto'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Upload foto baru
            $fotoBaru = $nim . "_" . time() . "." . $ext;
            move_uploaded_file($_FILES['foto']['tmp_name'], "../uploads/mahasiswa/" . $fotoBaru);
        }
    }

    // Jika tidak ada error, lakukan UPDATE
    if ($error == "") {

        $stmt = $conn->prepare("
            UPDATE mahasiswa SET
                nama = ?,
                jenis_kelamin = ?,
                tanggal_lahir = ?,
                alamat = ?,
                id_prodi = ?,
                tahun_masuk = ?,
                status = ?,
                foto = ?
            WHERE nim = ?
        ");

        $stmt->bind_param(
            "sssssssss",
            $nama, $jk, $tgl, $alamat, $prodi, $tahun, $status, $fotoBaru, $nim
        );

        $stmt->execute();
        $stmt->close();

        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Edit Mahasiswa</h2>

<?php if ($error != ""): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <label>NIM:</label>
    <input type="text" class="form-control" value="<?= $data['nim'] ?>" disabled>

    <label>Nama:</label>
    <input type="text" name="nama" class="form-control" 
        value="<?= $data['nama'] ?>" required pattern="[A-Za-z\s]+">

    <label>Jenis Kelamin:</label>
    <select name="jenis_kelamin" class="form-control">
        <option value="L" <?= $data['jenis_kelamin']=='L'?'selected':'' ?>>Laki-laki</option>
        <option value="P" <?= $data['jenis_kelamin']=='P'?'selected':'' ?>>Perempuan</option>
    </select>

    <label>Tanggal Lahir:</label>
    <input type="date" name="tanggal_lahir" class="form-control" 
        value="<?= $data['tanggal_lahir'] ?>">

    <label>Alamat:</label>
    <textarea name="alamat" class="form-control"><?= $data['alamat'] ?></textarea>

    <label>Program Studi:</label>
    <select name="id_prodi" class="form-control">
        <?php
        $prodiQuery = $conn->query("SELECT * FROM prodi");
        while ($p = $prodiQuery->fetch_assoc()):
            $sel = ($p['id_prodi'] == $data['id_prodi']) ? "selected" : "";
        ?>
            <option value="<?= $p['id_prodi'] ?>" <?= $sel ?>><?= $p['nama_prodi'] ?></option>
        <?php endwhile; ?>
    </select>

    <label>Tahun Masuk:</label>
    <input type="number" name="tahun_masuk" class="form-control" 
        value="<?= $data['tahun_masuk'] ?>">

    <label>Status:</label>
    <select name="status" class="form-control">
        <option value="Aktif"   <?= $data['status']=='Aktif'?'selected':'' ?>>Aktif</option>
        <option value="Cuti"    <?= $data['status']=='Cuti'?'selected':'' ?>>Cuti</option>
        <option value="Lulus"   <?= $data['status']=='Lulus'?'selected':'' ?>>Lulus</option>
        <option value="DO"      <?= $data['status']=='DO'?'selected':'' ?>>Drop Out</option>
    </select>

    <label>Foto Saat Ini:</label><br>
    <img src="../uploads/mahasiswa/<?= $data['foto'] ?>" width="120" class="rounded mb-3">

    <label>Foto Baru (Opsional):</label>
    <input type="file" name="foto" class="form-control">

    <br>
    <button type="submit" name="submit" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

</body>
</html>
