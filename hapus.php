<?php
include("config.php");

if (!isset($_POST['hapus'])) {
    die("Akses dilarang...");
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    die("ID tidak valid...");
}

$stmt = mysqli_prepare($db, "DELETE FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header('Location: list-siswa.php');
    exit;
}
die("Gagal menghapus...");