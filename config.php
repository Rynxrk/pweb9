<?php
$server   = "localhost";
$user     = "root";
$password = "";   // XAMPP bawaan: kosong
$database = "student_registration";

$db = mysqli_connect($server, $user, $password, $database);
if (!$db) {
    die("Gagal terhubung dengan database: " . mysqli_connect_error());
}
mysqli_set_charset($db, "utf8mb4");

// helper untuk menampilkan teks dengan aman (anti XSS)
function e($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// daftar nilai yang diizinkan
$daftar_jk = ['Laki-laki', 'Perempuan'];
$daftar_agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];