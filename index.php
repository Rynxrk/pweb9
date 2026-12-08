<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Siswa Baru</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h3>Pendaftaran Siswa Baru</h3>
        <h1>SMK Coding</h1>
    </header>

    <nav>
        <a href="form-daftar.php">Daftar Baru</a>
        <a href="list-siswa.php">Daftar Pendaftar</a>
    </nav>

    <?php if (isset($_GET['status'])): ?>
        <?php
        $pesan = [
            'sukses'  => ['ok',  'Pendaftaran siswa baru berhasil!'],
            'gagal'   => ['err', 'Pendaftaran gagal, silakan coba lagi.'],
            'invalid' => ['err', 'Data tidak valid. Pastikan semua kolom terisi.'],
        ];
        $s = $_GET['status'];
        if (isset($pesan[$s])):
        ?>
            <div class="msg <?= $pesan[$s][0] ?>"><?= e($pesan[$s][1]) ?></div>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>