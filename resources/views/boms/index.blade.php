<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data BOM - Sistem Admin Barang Produksi</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #192957;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 25px 15px;
            overflow-y: auto;
        }

        .sidebar h2 {
            font-size: 20px;
            text-align: center;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 13px 15px;
            margin-bottom: 5px;
            border-radius: 6px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #304579;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h1 {
            color: #192957;
            margin-top: 0;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .btn-tambah {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #192957;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9fafb;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
            padding: 7px 10px;
            text-decoration: none;
            border-radius: 5px;
            border: none;
        }

        .btn-hapus {
            background: #dc2626;
            color: white;
            padding: 7px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 15px;
            }

            .content {
                overflow-x: auto;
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
        <div class="content">

            <h1>Data Bill of Materials (BOM)</h1>

            @if(session('success'))
                <div class="success">
                    {{ session('success') }}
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
                            <td>{{ $bom->product->nama_produk }}</td>
                            <td>{{ $bom->rawMaterial->nama_bahan }}</td>
                            <td>{{ $bom->jumlah_kebutuhan }}</td>
                            <td>
                                <a href="{{ route('boms.edit', $bom->id) }}"
                                   class="btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('boms.destroy', $bom->id) }}"
                                      method="POST"
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn-hapus"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center;">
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
