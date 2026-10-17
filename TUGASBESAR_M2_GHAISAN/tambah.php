<?php

include 'koneksi.php';

if (isset($_POST['simpan'])) {

    $nama_menu = $_POST['nama_menu'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $query = "INSERT INTO menu 
              (nama_menu, kategori, harga, stok, deskripsi)
              VALUES 
              ('$nama_menu', '$kategori', '$harga', '$stok', '$deskripsi')";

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

    <title>Tambah Menu - CafeKu</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <nav>

        <div class="logo">
            ☕ CafeKu
        </div>

        <div class="nav-menu">
            <a href="index.php">Menu</a>
            <a href="tambah.php">Tambah Menu</a>
        </div>

    </nav>


    <main>

        <div class="form-container">

            <h1>Tambah Menu</h1>

            <p class="form-description">
                Tambahkan makanan atau minuman baru ke CafeKu.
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
                        placeholder="Contoh: Nasi Goreng"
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

                        <option value="">
                            -- Pilih Kategori --
                        </option>

                        <option value="Makanan">
                            Makanan
                        </option>

                        <option value="Minuman">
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
                        placeholder="Contoh: 15000"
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
                        placeholder="Contoh: 10"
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
                        placeholder="Masukkan deskripsi menu..."
                    ></textarea>

                </div>


                <div class="form-actions">

                    <a href="index.php" class="btn-kembali">
                        Kembali
                    </a>

                    <button
                        type="submit"
                        name="simpan"
                        class="btn-simpan"
                    >
                        Simpan Menu
                    </button>

                </div>

            </form>

        </div>

    </main>

</body>

</html>