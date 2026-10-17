<?php
require 'koneksi.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('ID meja tidak valid.'); }
$stmt = mysqli_prepare($conn, 'SELECT * FROM meja WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$meja = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);
if (!$meja) { http_response_code(404); exit('Data meja tidak ditemukan.'); }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nomor_meja = trim($_POST['nomor_meja'] ?? '');
    $kapasitas = (int)($_POST['kapasitas'] ?? 0);
    $area = $_POST['area'] ?? '';
    $status = $_POST['status'] ?? '';
    if ($nomor_meja === '') $error = 'Nomor meja wajib diisi.';
    elseif (!in_array($kapasitas, [2, 4, 8], true)) $error = 'Kapasitas harus 2, 4, atau 8 kursi.';
    elseif (!in_array($area, ['Indoor', 'VIP'], true)) $error = 'Area yang dipilih tidak valid.';
    elseif (!in_array($status, ['Tersedia', 'Digunakan', 'Perawatan'], true)) $error = 'Status yang dipilih tidak valid.';
    else {
        $update = mysqli_prepare($conn, 'UPDATE meja SET nomor_meja = ?, kapasitas = ?, area = ?, status = ? WHERE id = ?');
        mysqli_stmt_bind_param($update, 'sissi', $nomor_meja, $kapasitas, $area, $status, $id);
        if (mysqli_stmt_execute($update)) { mysqli_stmt_close($update); header('Location: meja.php'); exit; }
        $error = mysqli_errno($conn) === 1062 ? 'Nomor meja tersebut sudah digunakan.' : 'Perubahan gagal disimpan.';
        mysqli_stmt_close($update);
    }
    $meja['nomor_meja'] = $nomor_meja; $meja['kapasitas'] = $kapasitas; $meja['area'] = $area; $meja['status'] = $status;
}
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Edit Meja - CafeKu</title><link rel="stylesheet" href="css/style.css"></head>
<body><nav><div class="logo">☕ CafeKu</div><div class="nav-menu"><a href="index.php">Menu</a><a href="meja.php">Master Meja & Area</a></div></nav>
<main><div class="form-container"><h1>Edit Meja</h1><p class="form-description">Perbarui informasi meja yang dipilih.</p>
<?php if ($error !== ''): ?><p class="error-message"><?= htmlspecialchars($error); ?></p><?php endif; ?>
<form method="POST">
<div class="form-group"><label for="nomor_meja">Nomor Meja</label><input type="text" id="nomor_meja" name="nomor_meja" maxlength="20" value="<?= htmlspecialchars($meja['nomor_meja']); ?>" required></div>
<div class="form-group"><label for="kapasitas">Kapasitas Kursi</label><select id="kapasitas" name="kapasitas" required><?php foreach ([2,4,8] as $jumlah): ?><option value="<?= $jumlah; ?>" <?= (int)$meja['kapasitas'] === $jumlah ? 'selected' : ''; ?>><?= $jumlah; ?> kursi</option><?php endforeach; ?></select></div>
<div class="form-group"><label for="area">Area</label><select id="area" name="area" required><?php foreach (['Indoor','VIP'] as $pilihan): ?><option value="<?= $pilihan; ?>" <?= $meja['area'] === $pilihan ? 'selected' : ''; ?>><?= $pilihan; ?></option><?php endforeach; ?></select></div>
<div class="form-group"><label for="status">Status Meja</label><select id="status" name="status" required><?php foreach (['Tersedia','Digunakan','Perawatan'] as $pilihan): ?><option value="<?= $pilihan; ?>" <?= $meja['status'] === $pilihan ? 'selected' : ''; ?>><?= $pilihan; ?></option><?php endforeach; ?></select></div>
<div class="form-actions"><a href="meja.php" class="btn-kembali">Kembali</a><button type="submit" class="btn-simpan">Simpan Perubahan</button></div>
</form></div></main></body></html>
