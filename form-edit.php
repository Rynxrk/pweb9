<?php
include("config.php");

$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: list-siswa.php');
    exit;
}

$stmt = mysqli_prepare($db, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$siswa = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$siswa) {
    die("Data tidak ditemukan...");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h3>Formulir Edit Siswa</h3></header>
    <nav><a href="list-siswa.php">Kembali</a></nav>

    <form action="proses-edit.php" method="POST">
        <fieldset>
            <input type="hidden" name="id" value="<?= (int)$siswa['id'] ?>">

            <label class="block" for="nama">Nama</label>
            <input type="text" id="nama" name="nama" maxlength="64" value="<?= e($siswa['nama']) ?>" required>

            <label class="block" for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" maxlength="255" required><?= e($siswa['alamat']) ?></textarea>

            <label class="block">Jenis Kelamin</label>
            <p>
                <?php foreach ($daftar_jk as $jk): ?>
                    <label><input type="radio" name="jenis_kelamin" value="<?= e($jk) ?>"
                        <?= $siswa['jenis_kelamin'] === $jk ? 'checked' : '' ?> required> <?= e($jk) ?></label>
                <?php endforeach; ?>
            </p>

            <label class="block" for="agama">Agama</label>
            <select id="agama" name="agama" required>
                <?php foreach ($daftar_agama as $a): ?>
                    <option value="<?= e($a) ?>" <?= $siswa['agama'] === $a ? 'selected' : '' ?>><?= e($a) ?></option>
                <?php endforeach; ?>
            </select>

            <label class="block" for="sekolah_asal">Sekolah Asal</label>
            <input type="text" id="sekolah_asal" name="sekolah_asal" maxlength="64" value="<?= e($siswa['sekolah_asal']) ?>" required>

            <input type="submit" name="simpan" value="Simpan">
        </fieldset>
    </form>
</body>
</html>