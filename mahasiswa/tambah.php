<?php
include "../database.php";

$error = "";

if (isset($_POST['submit'])) {

    $nim    = $_POST['nim'];
    $nama   = $_POST['nama'];
    $jk     = $_POST['jenis_kelamin'];
    $tgl    = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $prodi  = $_POST['id_prodi'];
    $tahun  = $_POST['tahun_masuk'];
    $status = $_POST['status'];

    // === VALIDASI NIM === //
    if (!preg_match("/^[0-9]{10}$/", $nim)) {
        $error = "NIM harus angka dan tepat 10 digit!";
    }

    // === VALIDASI NAMA === //
    else if (!preg_match("/^[A-Za-z\s]+$/", $nama)) {
        $error = "Nama hanya boleh huruf dan spasi!";
    }

    // === VALIDASI FOTO === //
    $fotoName = "default.png"; // default
    $ext = ""; // nanti dipakai jika ada upload foto

    if (isset($_FILES['foto']) && $_FILES['foto']['name'] != "") {
        
        $allowed  = ["jpg","jpeg","png"];
        $filename = $_FILES['foto']['name'];
        $filesize = $_FILES['foto']['size'];

        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            $error = "Format foto harus JPG atau PNG!";
        } 
        else if ($filesize > 500000) {
            $error = "Ukuran foto maksimal 500 KB!";
        }
    }

    // === Jika tidak ada error === //
    if ($error == "") {

        // Proses upload foto bila ada
        if ($_FILES['foto']['name'] != "") {
            $fotoName = $nim . "_" . time() . "." . $ext;
            $target = "../uploads/mahasiswa/" . $fotoName;

            move_uploaded_file($_FILES['foto']['tmp_name'], $target);
        }

        // === INSERT menggunakan prepared statement === //

        $stmt = $conn->prepare("
            INSERT INTO mahasiswa 
            (nim, nama, jenis_kelamin, tanggal_lahir, alamat, id_prodi, tahun_masuk, status, foto)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        // s = string, i = integer
        $stmt->bind_param(
            "sssssssss", 
            $nim, $nama, $jk, $tgl, $alamat, $prodi, $tahun, $status, $fotoName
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
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Tambah Mahasiswa</h2>

<?php if ($error != ""): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

NIM:
<input type="text" name="nim" class="form-control" required minlength="10" maxlength="10" pattern="[0-9]{10}">

Nama:
<input type="text" name="nama" class="form-control" required pattern="[A-Za-z\s]+">

Jenis Kelamin:
<select name="jenis_kelamin" class="form-control">
    <option value="L">Laki-laki</option>
    <option value="P">Perempuan</option>
</select>

Tanggal Lahir:
<input type="date" name="tanggal_lahir" class="form-control">

Alamat:
<textarea name="alamat" class="form-control"></textarea>

Program Studi:
<select name="id_prodi" class="form-control">
    <?php
    $prodi = $conn->query("SELECT * FROM prodi");
    while ($p = $prodi->fetch_assoc()) {
        echo "<option value='{$p['id_prodi']}'>{$p['nama_prodi']}</option>";
    }
    ?>
</select>

Tahun Masuk:
<input type="number" name="tahun_masuk" class="form-control" required>

Status:
<select name="status" class="form-control">
    <option value="Aktif">Aktif</option>
    <option value="Cuti">Cuti</option>
    <option value="Lulus">Lulus</option>
    <option value="DO">Drop Out</option>
</select>

Foto:
<input type="file" name="foto" class="form-control">

<br>

<button type="submit" name="submit" class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

</body>
</html>
