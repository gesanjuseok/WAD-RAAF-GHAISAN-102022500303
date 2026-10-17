<?php

include 'koneksi.php';

$query = "SELECT * FROM menu";
$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CafeKu - Daftar Menu</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <nav>
        <div class="logo">☕ CafeKu</div>

        <div class="nav-menu">
            <a href="index.php">Menu</a>
            <a href="tambah.php">Tambah Menu</a>
            <a href="meja.php">Meja & Area</a>
        </div>
    </nav>

    <main>

        <div class="header">
            <div>
                <h1>Daftar Menu</h1>
                <p>Kelola menu makanan dan minuman CafeKu</p>
            </div>

            <a href="tambah.php" class="btn-tambah">
                + Tambah Menu
            </a>
        </div>

        <div class="table-container">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    <?php 
                    $no = 1;

                    while ($menu = mysqli_fetch_assoc($result)) :
                    ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td>
                            <?= htmlspecialchars($menu['nama_menu']); ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($menu['kategori']); ?>
                        </td>

                        <td>
                            Rp <?= number_format($menu['harga'], 0, ',', '.'); ?>
                        </td>

                        <td>
                            <?= $menu['stok']; ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($menu['deskripsi']); ?>
                        </td>

                        <td>
                            <a href="edit.php?id=<?= $menu['id']; ?>" class="btn-edit">
                                Edit
                            </a>

                            <a href="hapus.php?id=<?= $menu['id']; ?>" 
                               class="btn-hapus"
                               onclick="return confirm('Yakin ingin menghapus menu ini?');">
                                Hapus
                            </a>
                        </td>

                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </main>

</body>
</html>