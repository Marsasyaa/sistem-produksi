<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Produksi - Sistem Produksi</title>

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

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h1, h2 {
            color: #192957;
            margin-top: 0;
        }

        h1 {
            margin-bottom: 8px;
        }

        h3 {
            color: #334155;
            margin-top: 0;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 20px;
        }

        .total {
            color: #6b7280;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .filter {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        select {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            background: white;
        }

        button, .btn {
            display: inline-block;
            padding: 9px 14px;
            border: none;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-filter {
            background: #2563eb;
        }

        .btn-filter:hover {
            background: #1d4ed8;
        }

        .btn-reset {
            background: #64748b;
        }

        .btn-pdf {
            background: #dc3545;
            margin-bottom: 15px;
        }

        .btn-pdf:hover {
            background: #b91c1c;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #e5e7eb;
            padding: 12px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background: #192957;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9fafb;
        }

        .status {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .menunggu {
            background: #fef3c7;
            color: #92400e;
        }

        .disetujui {
            background: #d1fae5;
            color: #065f46;
        }

        .ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            color: #6b7280;
            padding: 25px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .main {
                margin-left: 190px;
                padding: 15px;
            }

            .container {
                padding: 15px;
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
        <a href="/boms">Bill of Materials</a>
        <a href="/work-orders">Work Order</a>
        <a href="/material-usages">Penggunaan Bahan</a>
        <a href="/production-results">Hasil Produksi</a>
        <a href="/inventory">Persediaan</a>
        <a href="/production-costs">Biaya Produksi</a>
        <a href="/production-reports" class="active">Laporan Produksi</a>
    </div>

    <div class="main">

        <div class="container">
            <h1>Laporan Produksi</h1>
            <p class="subtitle">
                Laporan hasil produksi dan perhitungan biaya produksi.
            </p>

            <a href="{{ route('production-reports.pdf', request()->query()) }}"
               class="btn btn-pdf">
                Download PDF
            </a>

            <h3>Filter Laporan</h3>

            <form action="{{ route('production-reports.index') }}"
                  method="GET"
                  class="filter">

                <label for="status">Filter Status:</label>

                <select name="status" id="status">
                    <option value="">Semua Status</option>

                    <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>
                        Disetujui
                    </option>

                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>
                        Ditolak
                    </option>
                </select>

                <button type="submit" class="btn-filter">
                    Filter
                </button>

                <a href="{{ route('production-reports.index') }}"
                   class="btn btn-reset">
                    Reset
                </a>
            </form>
        </div>

        <div class="container">
            <h3>A. Laporan Hasil Produksi</h3>

            <p class="total">
                Total data hasil produksi:
                <strong>{{ $productionResults->count() }}</strong>
            </p>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor WO</th>
                            <th>Produk</th>
                            <th>Target Produksi</th>
                            <th>Jumlah Produksi</th>
                            <th>Jumlah Reject</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($productionResults as $result)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $result->workOrder->nomor_wo }}</td>
                                <td>{{ $result->workOrder->product->nama_produk }}</td>
                                <td>{{ number_format($result->workOrder->target_produksi, 2, ',', '.') }}</td>
                                <td>{{ number_format($result->jumlah_produksi, 2, ',', '.') }}</td>
                                <td>{{ number_format($result->jumlah_reject, 2, ',', '.') }}</td>
                                <td>
                                    <span class="status {{ $result->status }}">
                                        {{ ucfirst($result->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty">
                                    Belum ada laporan produksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="container">
            <h3>B. Laporan Biaya Produksi Aktif</h3>

            <p class="total">
                Total perhitungan biaya aktif:
                <strong>{{ $productionCosts->count() }}</strong>
            </p>

            <div class="table-wrapper">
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
                                <td><strong>Rp {{ number_format($cost->total_biaya, 0, ',', '.') }}</strong></td>
                                <td>Rp {{ number_format($cost->biaya_per_unit, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty">
                                    Belum ada perhitungan biaya produksi aktif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>
