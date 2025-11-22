<?php
include "../database.php";

$nim = $_GET['nim'];

// --- AMBIL FOTO MAHASISWA --- //
$stmt = $conn->prepare("SELECT foto FROM mahasiswa WHERE nim = ?");
$stmt->bind_param("s", $nim);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Jika foto bukan default → hapus foto di folder
if ($data && $data['foto'] != "default.png") {

    $path = "../uploads/mahasiswa/" . $data['foto'];

    if (file_exists($path)) {
        unlink($path);
    }
}

// --- HAPUS DATA MAHASISWA --- //
$stmt = $conn->prepare("DELETE FROM mahasiswa WHERE nim = ?");
$stmt->bind_param("s", $nim);
$stmt->execute();
$stmt->close();

// Redirect kembali ke index
header("Location: index.php");
exit();
?>
