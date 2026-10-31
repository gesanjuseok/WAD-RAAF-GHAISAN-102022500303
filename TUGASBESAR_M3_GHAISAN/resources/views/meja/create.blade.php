
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Meja - Resto & Cafe</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f1eb;
            color: #2b2118;
            margin: 0;
            padding: 40px 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        h2 {
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button, .back {
            display: inline-block;
            margin-top: 25px;
            padding: 11px 18px;
            border: none;
            border-radius: 6px;
            background: #2b2118;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .back {
            background: #777;
            margin-left: 8px;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Tambah Data Meja</h2>
        <p>Masukkan informasi meja baru.</p>

        <form action="{{ route('meja.store') }}" method="POST">
            @csrf

            <label>Nomor Meja</label>
            <input type="text" name="nomor_meja"
                   value="{{ old('nomor_meja') }}"
                   placeholder="Contoh: M01" required>
            @error('nomor_meja')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Kapasitas</label>
            <select name="kapasitas" required>
                <option value="">Pilih kapasitas</option>
                <option value="2" {{ old('kapasitas') == '2' ? 'selected' : '' }}>2 Orang</option>
                <option value="4" {{ old('kapasitas') == '4' ? 'selected' : '' }}>4 Orang</option>
                <option value="8" {{ old('kapasitas') == '8' ? 'selected' : '' }}>8 Orang</option>
            </select>
            @error('kapasitas')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Area</label>
            <select name="area" required>
                <option value="">Pilih area</option>
                <option value="Indoor" {{ old('area') == 'Indoor' ? 'selected' : '' }}>Indoor</option>
                <option value="VIP" {{ old('area') == 'VIP' ? 'selected' : '' }}>VIP</option>
            </select>
            @error('area')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Status</label>
            <select name="status" required>
                <option value="">Pilih status</option>
                <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="Digunakan" {{ old('status') == 'Digunakan' ? 'selected' : '' }}>Digunakan</option>
                <option value="Reserved" {{ old('status') == 'Reserved' ? 'selected' : '' }}>Reserved</option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror

            <button type="submit">Simpan Meja</button>
            <a href="{{ route('meja.index') }}" class="back">Kembali</a>
        </form>
    </div>
</body>
</html>
