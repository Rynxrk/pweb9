<?php
include("config.php");

if (!isset($_POST['daftar'])) {
    die("Akses dilarang...");
}

$nama    = trim($_POST['nama'] ?? '');
$alamat  = trim($_POST['alamat'] ?? '');
$jk      = $_POST['jenis_kelamin'] ?? '';
$agama   = $_POST['agama'] ?? '';
$sekolah = trim($_POST['sekolah_asal'] ?? '');

// validasi
if ($nama === '' || $alamat === '' || $sekolah === ''
    || !in_array($jk, $daftar_jk, true)
    || !in_array($agama, $daftar_agama, true)
    || mb_strlen($nama) > 64 || mb_strlen($alamat) > 255 || mb_strlen($sekolah) > 64) {
    header('Location: index.php?status=invalid');
    exit;
}

$stmt = mysqli_prepare($db,
    "INSERT INTO students (nama, alamat, jenis_kelamin, agama, sekolah_asal) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $nama, $alamat, $jk, $agama, $sekolah);

if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php?status=sukses');
} else {
    header('Location: index.php?status=gagal');
}
exit;