<?php
require 'koneksi.php';

$result = mysqli_query($conn, "SELECT * FROM meja ORDER BY nomor_meja ASC");
if (!$result) {
    die('Gagal mengambil data meja. Pastikan tabel meja sudah dibuat melalui database.sql.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meja & Area - CafeKu</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<nav>
    <div class="logo">☕ CafeKu</div>
    <div class="nav-menu">
        <a href="index.php">Menu</a>
        <a href="meja.php">Master Meja & Area</a>
    </div>
</nav>
<main>
    <div class="header">
        <div>
            <h1>Meja & Area</h1>
            <p>Kelola nomor meja, kapasitas kursi, area, dan status meja restoran.</p>
        </div>
        <a href="meja_tambah.php" class="btn-tambah">+ Tambah Meja</a>
    </div>
    <div class="table-container">
        <table>
            <thead><tr><th>No.</th><th>Nomor Meja</th><th>Kapasitas</th><th>Area</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (mysqli_num_rows($result) === 0): ?>
                <tr><td colspan="6" style="text-align:center;">Belum ada data meja. Klik “Tambah Meja” untuk mulai.</td></tr>
            <?php else: $no = 1; while ($meja = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= htmlspecialchars($meja['nomor_meja']); ?></td>
                    <td><?= (int)$meja['kapasitas']; ?> kursi</td>
                    <td><?= htmlspecialchars($meja['area']); ?></td>
                    <td><?= htmlspecialchars($meja['status']); ?></td>
                    <td class="actions">
                        <a class="btn-edit" href="meja_edit.php?id=<?= (int)$meja['id']; ?>">Edit</a>
                        <form action="meja_hapus.php" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus data meja ini?');">
                            <input type="hidden" name="id" value="<?= (int)$meja['id']; ?>">
                            <button type="submit" class="btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
