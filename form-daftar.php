<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h3>Formulir Pendaftaran Siswa Baru</h3></header>
    <nav><a href="index.php">Beranda</a></nav>

    <form action="proses-daftar.php" method="POST">
        <fieldset>
            <label class="block" for="nama">Nama</label>
            <input type="text" id="nama" name="nama" maxlength="64" placeholder="nama lengkap" required>

            <label class="block" for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" maxlength="255" required></textarea>

            <label class="block">Jenis Kelamin</label>
            <p>
                <?php foreach ($daftar_jk as $jk): ?>
                    <label><input type="radio" name="jenis_kelamin" value="<?= e($jk) ?>" required> <?= e($jk) ?></label>
                <?php endforeach; ?>
            </p>

            <label class="block" for="agama">Agama</label>
            <select id="agama" name="agama" required>
                <?php foreach ($daftar_agama as $a): ?>
                    <option value="<?= e($a) ?>"><?= e($a) ?></option>
                <?php endforeach; ?>
            </select>

            <label class="block" for="sekolah_asal">Sekolah Asal</label>
            <input type="text" id="sekolah_asal" name="sekolah_asal" maxlength="64" placeholder="nama sekolah" required>

            <input type="submit" name="daftar" value="Daftar">
        </fieldset>
    </form>
</body>
</html>