<?php include("config.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Siswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header><h3>Siswa yang Sudah Mendaftar</h3></header>
    <nav>
        <a href="index.php">Beranda</a>
        <a href="form-daftar.php">[+] Tambah Baru</a>
    </nav>

    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Alamat</th><th>Jenis Kelamin</th>
                <th>Agama</th><th>Sekolah Asal</th><th>Tindakan</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $query = mysqli_query($db, "SELECT * FROM students ORDER BY id ASC");
        $no = 1;
        while ($s = mysqli_fetch_assoc($query)):
        ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= e($s['nama']) ?></td>
                <td><?= e($s['alamat']) ?></td>
                <td><?= e($s['jenis_kelamin']) ?></td>
                <td><?= e($s['agama']) ?></td>
                <td><?= e($s['sekolah_asal']) ?></td>
                <td>
                    <a href="form-edit.php?id=<?= (int)$s['id'] ?>">Edit</a> |
                    <form class="inline" action="hapus.php" method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                        <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                        <button class="link-btn" type="submit" name="hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <p>Total: <?= mysqli_num_rows($query) ?></p>
</body>
</html>