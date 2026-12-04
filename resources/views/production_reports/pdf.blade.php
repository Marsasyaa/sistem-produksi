<!DOCTYPE html>
<html>
<head>
    <title>Laporan Produksi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 11px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        h3 {
            margin-top: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 7px;
            text-align: center;
        }

        th {
            background-color: #eeeeee;
        }
    </style>
</head>
<body>

    <h2>LAPORAN PRODUKSI</h2>

    <h3>A. LAPORAN HASIL PRODUKSI</h3>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor WO</th>
                <th>Produk</th>
                <th>Target</th>
                <th>Jumlah Produksi</th>
                <th>Reject</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($productionResults as $result)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $result->workOrder->nomor_wo }}</td>
                    <td>{{ $result->workOrder->product->nama_produk }}</td>
                    <td>{{ $result->workOrder->target_produksi }}</td>
                    <td>{{ $result->jumlah_produksi }}</td>
                    <td>{{ $result->jumlah_reject }}</td>
                    <td>{{ ucfirst($result->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data hasil produksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>B. LAPORAN BIAYA PRODUKSI AKTIF</h3>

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
            @forelse ($productionCosts as $cost)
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
                    <td colspan="8">Belum ada biaya produksi aktif.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
