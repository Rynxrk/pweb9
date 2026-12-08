<?php
include("config.php");

if (!isset($_POST['simpan'])) {
    die("Akses dilarang...");
}

$id      = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$nama    = trim($_POST['nama'] ?? '');
$alamat  = trim($_POST['alamat'] ?? '');
$jk      = $_POST['jenis_kelamin'] ?? '';
$agama   = $_POST['agama'] ?? '';
$sekolah = trim($_POST['sekolah_asal'] ?? '');

if (!$id || $nama === '' || $alamat === '' || $sekolah === ''
    || !in_array($jk, $daftar_jk, true)
    || !in_array($agama, $daftar_agama, true)
    || mb_strlen($nama) > 64 || mb_strlen($alamat) > 255 || mb_strlen($sekolah) > 64) {
    die("Data tidak valid...");
}

$stmt = mysqli_prepare($db,
    "UPDATE students SET nama=?, alamat=?, jenis_kelamin=?, agama=?, sekolah_asal=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "sssssi", $nama, $alamat, $jk, $agama, $sekolah, $id);

if (mysqli_stmt_execute($stmt)) {
    header('Location: list-siswa.php');
    exit;
}
die("Gagal menyimpan perubahan...");