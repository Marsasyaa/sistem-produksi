<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Persediaan Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        h2 {
            color: #1e293b;
            margin-bottom: 20px;
        }

        h3 {
            color: #334155;
            margin-bottom: 15px;
        }

        a {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background: #1e293b;
            color: white;
        }

        .success {
            color: green;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Persediaan Barang</h2>

        <a href="{{ route('inventory.create') }}">Tambah Transaksi</a>
        <a href="{{ url('/') }}">Kembali ke Dashboard</a>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <h3>Stok Bahan Baku</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Bahan</th>
                    <th>Nama Bahan</th>
                    <th>Stok Tersedia</th>
                    <th>Satuan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($rawMaterials as $material)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $material->kode_bahan }}</td>
                        <td>{{ $material->nama_bahan }}</td>
                        <td>{{ number_format($material->stok_tersedia, 2, ',', '.') }}</td>
                        <td>{{ $material->unit->simbol ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada data bahan baku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="container">
        <h3>Stok Produk Jadi</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Produk</th>
                    <th>Nama Produk</th>
                    <th>Stok Tersedia</th>
                    <th>Satuan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $product->kode_produk }}</td>
                        <td>{{ $product->nama_produk }}</td>
                        <td>{{ number_format($product->stok_tersedia, 2, ',', '.') }}</td>
                        <td>{{ $product->unit->simbol ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada data produk jadi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="container">
        <h3>Riwayat Transaksi Persediaan</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jenis Transaksi</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $transaction)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $transaction->tanggal_transaksi }}</td>
                        <td>
                            {{ $transaction->rawMaterial->nama_bahan ?? $transaction->product->nama_produk ?? '-' }}
                        </td>
                        <td>{{ ucfirst($transaction->jenis_transaksi) }}</td>
                        <td>{{ number_format($transaction->jumlah, 2, ',', '.') }}</td>
                        <td>{{ $transaction->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Belum ada transaksi persediaan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>
