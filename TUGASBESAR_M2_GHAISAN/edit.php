<?php

include 'koneksi.php';

$id = $_GET['id'];

$query = "SELECT * FROM menu WHERE id = $id";
$result = mysqli_query($conn, $query);

$menu = mysqli_fetch_assoc($result);

if (!$menu) {
    echo "Data menu tidak ditemukan.";
    exit;
}


if (isset($_POST['update'])) {

    $nama_menu = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $query = "UPDATE menu SET
                nama_menu = '$nama_menu',
                kategori = '$kategori',
                harga = '$harga',
                stok = '$stok',
                deskripsi = '$deskripsi'
              WHERE id = $id";

    mysqli_query($conn, $query);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Menu - CafeKu</title>

    <link rel="stylesheet" href="css/style.css">

</head>


<body>


    <nav>

        <div class="logo">
            ☕ CafeKu
        </div>

        <div class="nav-menu">

            <a href="index.php">
                Menu
            </a>

            <a href="tambah.php">
                Tambah Menu
            </a>

            <a href="meja.php">
                Master Meja &amp; Area
            </a>

        </div>

    </nav>



    <main>

        <div class="form-container">

            <h1>Edit Menu</h1>

            <p class="form-description">
                Ubah informasi menu CafeKu.
            </p>


            <form method="POST">



                <div class="form-group">

                    <label for="nama_menu">
                        Nama Menu
                    </label>

                    <input
                        type="text"
                        id="nama_menu"
                        name="nama_menu"
                        value="<?= htmlspecialchars($menu['nama_menu']); ?>"
                        required
                    >

                </div>



                <div class="form-group">

                    <label for="kategori">
                        Kategori
                    </label>

                    <select
                        id="kategori"
                        name="kategori"
                        required
                    >

                        <option value="Makanan"
                            <?= $menu['kategori'] == 'Makanan' ? 'selected' : ''; ?>>
                            Makanan
                        </option>

                        <option value="Minuman"
                            <?= $menu['kategori'] == 'Minuman' ? 'selected' : ''; ?>>
                            Minuman
                        </option>

                    </select>

                </div>



                <div class="form-group">

                    <label for="harga">
                        Harga
                    </label>

                    <input
                        type="number"
                        id="harga"
                        name="harga"
                        value="<?= $menu['harga']; ?>"
                        min="0"
                        required
                    >

                </div>



                <div class="form-group">

                    <label for="stok">
                        Stok
                    </label>

                    <input
                        type="number"
                        id="stok"
                        name="stok"
                        value="<?= $menu['stok']; ?>"
                        min="0"
                        required
                    >

                </div>



                <div class="form-group">

                    <label for="deskripsi">
                        Deskripsi
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="4"
                    ><?= htmlspecialchars($menu['deskripsi']); ?></textarea>

                </div>



                <div class="form-actions">

                    <a
                        href="index.php"
                        class="btn-kembali"
                    >
                        Kembali
                    </a>

                    <button
                        type="submit"
                        name="update"
                        class="btn-simpan"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>

</html>