<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biaya Produksi - Sistem Produksi</title>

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
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        h1 {
            color: #192957;
            margin-top: 0;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 20px;
        }

        .success, .error {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .success {
            background: #d1fae5;
            color: #065f46;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .btn-tambah {
            display: inline-block;
            padding: 10px 15px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 1150px;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #e5e7eb;
            padding: 12px;
            text-align: center;
            font-size: 13px;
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

        .aktif {
            background: #d1fae5;
            color: #065f46;
        }

        .riwayat {
            background: #e5e7eb;
            color: #374151;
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
        <a href="/production-costs" class="active">Biaya Produksi</a>
        <a href="/production-reports">Laporan Produksi</a>
    </div>

    <div class="main">
        <div class="container">

            <h1>Data Perhitungan Biaya Produksi</h1>
            <p class="subtitle">
                Daftar perhitungan biaya produksi berdasarkan Work Order.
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
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <p>
                Total perhitungan:
                <strong>{{ $productionCosts->count() }}</strong>
            </p>

            <a href="{{ route('production-costs.create') }}" class="btn-tambah">
                + Tambah Biaya Produksi
            </a>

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
                            <th>Status Perhitungan</th>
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

                                <td>
                                    @if($cost->is_active)
                                        <span class="status aktif">Aktif / Terbaru</span>
                                    @else
                                        <span class="status riwayat">Riwayat</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty">
                                    Belum ada data biaya produksi.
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
