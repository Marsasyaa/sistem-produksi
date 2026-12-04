<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data BOM - Sistem Produksi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #333;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #192957;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
        }

        .sidebar h2 {
            padding: 25px 20px;
            font-size: 21px;
        }

        .sidebar a {
            display: block;
            padding: 14px 25px;
            color: white;
            text-decoration: none;
            font-size: 15px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #304579;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 25px;
            color: #263654;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .content h2 {
            margin-bottom: 10px;
            font-size: 20px;
            color: #263654;
        }

        .total {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .btn-tambah {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            min-width: 700px;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f8fafc;
            color: #263654;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .btn-edit {
            display: inline-block;
            background: #f59e0b;
            color: white;
            padding: 7px 11px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
        }

        .btn-hapus {
            background: #dc2626;
            color: white;
            padding: 7px 11px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-edit:hover {
            background: #d97706;
        }

        .btn-hapus:hover {
            background: #b91c1c;
        }

        .aksi {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .aksi form {
            margin: 0;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .kosong {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .sidebar a {
                padding: 12px 18px;
                font-size: 14px;
            }

            .main {
                margin-left: 190px;
                padding: 15px;
            }

            .content {
                padding: 18px;
            }

            .header h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h2>Sistem Produksi</h2>

        <a href="/">Dashboard</a>
        <a href="/categories">Kategori</a>
        <a href="/units">Satuan</a>
        <a href="/raw-materials">Bahan Baku</a>
        <a href="/products">Produk</a>
        <a href="/boms" class="active">Bill of Materials</a>
        <a href="/work-orders">Work Order</a>
        <a href="/material-usages">Penggunaan Bahan</a>
        <a href="/production-results">Hasil Produksi</a>
        <a href="/inventory">Persediaan</a>
        <a href="/production-costs">Biaya Produksi</a>
        <a href="/production-reports">Laporan Produksi</a>
    </div>

    <div class="main">

        <div class="header">
            <h1>Data Bill of Materials (BOM)</h1>
        </div>

        <div class="content">

            <h2>Daftar Bill of Materials</h2>

            <p class="total">
                Total data BOM: {{ $boms->count() }}
            </p>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="error">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error">
                    <ul style="margin-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <a href="{{ route('boms.create') }}" class="btn-tambah">
                + Tambah BOM
            </a>

            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Bahan Baku</th>
                        <th>Jumlah Kebutuhan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($boms as $bom)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $bom->product->nama_produk ?? '-' }}</td>
                            <td>{{ $bom->rawMaterial->nama_bahan ?? '-' }}</td>
                            <td>{{ number_format($bom->jumlah_kebutuhan, 2, ',', '.') }}</td>
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('boms.edit', $bom->id) }}"
                                       class="btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('boms.destroy', $bom->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-hapus"
                                                onclick="return confirm('Yakin ingin menghapus data BOM ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="kosong">
                                Belum ada data BOM.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>

</body>
</html>
