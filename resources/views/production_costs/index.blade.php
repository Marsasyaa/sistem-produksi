<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Biaya Produksi</title>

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
        }

        h2 {
            color: #1e293b;
        }

        a, button {
            display: inline-block;
            padding: 9px 14px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 5px;
            margin-bottom: 15px;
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

    <h2>Data Perhitungan Biaya Produksi</h2>

    <a href="{{ route('production-costs.create') }}">
        Tambah Biaya Produksi
    </a>

    <a href="{{ url('/') }}">
        Kembali ke Dashboard
    </a>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor WO</th>
                <th>Produk</th>
                <th>Biaya Bahan Baku</th>
                <th>Biaya Tenaga Kerja</th>
                <th>Biaya Overhead</th>
                <th>Total Biaya</th>
                <th>Biaya Per Unit</th>
            </tr>
        </thead>

        <tbody>
            @forelse($productionCosts as $cost)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $cost->workOrder->nomor_wo }}</td>
                    <td>{{ $cost->workOrder->product->nama_produk }}</td>
                    <td>Rp {{ number_format($cost->biaya_bahan_baku, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($cost->biaya_tenaga_kerja, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($cost->biaya_overhead, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($cost->total_biaya, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($cost->biaya_per_unit, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data biaya produksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
