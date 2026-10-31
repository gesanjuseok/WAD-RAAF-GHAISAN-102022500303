
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Master Meja & Area - Resto & Cafe</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f5f1eb;
            color: #2b2118;
            padding: 35px 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        h1 {
            font-size: 25px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-add {
            background: #6b4226;
            color: white;
        }

        .btn-edit {
            background: #e6a23c;
            color: white;
        }

        .btn-delete {
            background: #c0392b;
            color: white;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }

        th {
            background: #2b2118;
            color: white;
        }

        tr:hover {
            background: #faf7f3;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .tersedia {
            background: #d4edda;
            color: #155724;
        }

        .digunakan {
            background: #f8d7da;
            color: #721c24;
        }

        .reserved {
            background: #fff3cd;
            color: #856404;
        }

        .actions {
            display: flex;
            gap: 7px;
        }

        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            background: #d4edda;
            color: #155724;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #888;
        }

        @media (max-width: 650px) {
            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Master Meja & Area</h1>
            <p class="subtitle">
                Kelola data meja dan area Resto & Cafe
            </p>
        </div>

        <a href="{{ route('meja.create') }}" class="btn btn-add">
            + Tambah Meja
        </a>
    </div>

    @if(session('success'))
        <div class="alert">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nomor Meja</th>
                    <th>Kapasitas</th>
                    <th>Area</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($mejas as $meja)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $meja->nomor_meja }}</td>
                        <td>{{ $meja->kapasitas }} Orang</td>
                        <td>{{ $meja->area }}</td>
                        <td>
                            <span class="badge {{ strtolower($meja->status) }}">
                                {{ $meja->status }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('meja.edit', $meja->id) }}"
                                   class="btn btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('meja.destroy', $meja->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus meja ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data meja.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
