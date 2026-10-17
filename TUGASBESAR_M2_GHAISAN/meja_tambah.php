<?php
require 'koneksi.php';
$error = '';
$nomor_meja = '';
$kapasitas = '2';
$area = 'Indoor';
$status = 'Tersedia';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_meja = trim($_POST['nomor_meja'] ?? '');
    $kapasitas = (int)($_POST['kapasitas'] ?? 0);
    $area = $_POST['area'] ?? '';
    $status = $_POST['status'] ?? '';

    if ($nomor_meja === '') {
        $error = 'Nomor meja wajib diisi.';
    } elseif (!in_array($kapasitas, [2, 4, 8], true)) {
        $error = 'Kapasitas harus 2, 4, atau 8 kursi.';
    } elseif (!in_array($area, ['Indoor', 'VIP'], true)) {
        $error = 'Area yang dipilih tidak valid.';
    } elseif (!in_array($status, ['Tersedia', 'Digunakan', 'Perawatan'], true)) {
        $error = 'Status yang dipilih tidak valid.';
    } else {
        $stmt = mysqli_prepare($conn, 'INSERT INTO meja (nomor_meja, kapasitas, area, status) VALUES (?, ?, ?, ?)');
        mysqli_stmt_bind_param($stmt, 'siss', $nomor_meja, $kapasitas, $area, $status);
        if (mysqli_stmt_execute($stmt)) {
            header('Location: meja.php'); exit;
        }
        $error = mysqli_errno($conn) === 1062 ? 'Nomor meja tersebut sudah digunakan.' : 'Data gagal disimpan. Periksa struktur tabel database.';
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Tambah Meja - CafeKu</title><link rel="stylesheet" href="css/style.css"></head>
<body>
<nav><div class="logo">☕ CafeKu</div><div class="nav-menu"><a href="index.php">Menu</a><a href="meja.php">Meja & Area</a></div></nav>
<main><div class="form-container"><h1>Tambah Meja</h1><p class="form-description">Masukkan informasi meja restoran yang baru.</p>
<?php if ($error !== ''): ?><p class="error-message"><?= htmlspecialchars($error); ?></p><?php endif; ?>
<form method="POST">
<div class="form-group"><label for="nomor_meja">Nomor Meja</label><input type="text" id="nomor_meja" name="nomor_meja" maxlength="20" placeholder="Contoh: M01 atau VIP01" value="<?= htmlspecialchars($nomor_meja); ?>" required></div>
<div class="form-group"><label for="kapasitas">Kapasitas Kursi</label><select id="kapasitas" name="kapasitas" required><option value="2" <?= $kapasitas === 2 || $kapasitas === '2' ? 'selected' : ''; ?>>2 kursi</option><option value="4" <?= $kapasitas === 4 || $kapasitas === '4' ? 'selected' : ''; ?>>4 kursi</option><option value="8" <?= $kapasitas === 8 || $kapasitas === '8' ? 'selected' : ''; ?>>8 kursi</option></select></div>
<div class="form-group"><label for="area">Area</label><select id="area" name="area" required><option value="Indoor" <?= $area === 'Indoor' ? 'selected' : ''; ?>>Indoor</option><option value="VIP" <?= $area === 'VIP' ? 'selected' : ''; ?>>VIP</option></select></div>
<div class="form-group"><label for="status">Status Meja</label><select id="status" name="status" required><option value="Tersedia" <?= $status === 'Tersedia' ? 'selected' : ''; ?>>Tersedia</option><option value="Digunakan" <?= $status === 'Digunakan' ? 'selected' : ''; ?>>Digunakan</option><option value="Perawatan" <?= $status === 'Perawatan' ? 'selected' : ''; ?>>Perawatan</option></select></div>
<div class="form-actions"><a href="meja.php" class="btn-kembali">Kembali</a><button type="submit" class="btn-simpan">Simpan Meja</button></div>
</form></div></main></body></html>
