<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Sistem Produksi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #333;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #172554;
            color: white;
            position: fixed;
            padding: 25px 15px;
            overflow-y: auto;
        }

        .sidebar h2 {
            font-size: 21px;
            margin-bottom: 30px;
            text-align: center;
        }

        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 12px 15px;
            margin-bottom: 5px;
            border-radius: 6px;
        }

        .sidebar a:hover {
            background: #1e40af;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .main h1 {
            margin-bottom: 25px;
            color: #172554;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .card h3 {
            font-size: 15px;
            color: #666;
            margin-bottom: 12px;
        }

        .card p {
            font-size: 25px;
            font-weight: bold;
            color: #172554;
        }

        .section {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        .section h2 {
            margin-bottom: 18px;
            font-size: 19px;
        }

        .warning-message {
            background: #fff3cd;
            color: #856404;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .empty {
            color: #666;
            padding: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f8fafc;
            color: #172554;
        }

        .status {
            padding: 5px 10px;
            border-radius: 5px;
            background: #dbeafe;
            color: #1e40af;
            font-size: 12px;
        }

        .chart-item {
            flex: 1;
            min-width: 200px;
        }

        .chart-track {
            background: #e5e7eb;
            height: 25px;
            border-radius: 5px;
            overflow: hidden;
        }

        .chart-bar {
            height: 25px;
            transition: width 0.5s ease;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .section {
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
        <a href="/boms">Bill of Materials</a>
        <a href="/work-orders">Work Order</a>
        <a href="/material-usages">Penggunaan Bahan</a>
        <a href="/production-results">Hasil Produksi</a>
        <a href="/inventory">Persediaan</a>
        <a href="/production-costs">Biaya Produksi</a>
        <a href="/production-reports">Laporan Produksi</a>
    </div>

    <div class="main">

        <h1>Dashboard</h1>

        <!-- Kartu Ringkasan -->
        <div class="cards">

            <div class="card">
                <h3>Total Bahan Baku</h3>
                <p>{{ $totalBahanBaku }}</p>
            </div>

            <div class="card">
                <h3>Total Produk Jadi</h3>
                <p>{{ $totalProduk }}</p>
            </div>

            <div class="card">
                <h3>Total Work Order</h3>
                <p>{{ $totalWorkOrder }}</p>
            </div>

            <div class="card">
                <h3>Total Hasil Produksi</h3>
                <p>{{ $totalHasilProduksi }}</p>
            </div>

            <div class="card">
                <h3>Total Stok Bahan Baku</h3>
                <p>{{ number_format($totalStokBahanBaku, 2, ',', '.') }}</p>
            </div>

            <div class="card">
                <h3>Total Stok Produk Jadi</h3>
                <p>{{ number_format($totalStokProduk, 2, ',', '.') }}</p>
            </div>

        </div>

        <!-- Peringatan Stok -->
        <div class="section">
            <h2>Peringatan Stok Bahan Baku</h2>

            @if ($bahanBakuMenipis->count() > 0)

                <div class="warning-message">
                    Ada {{ $bahanBakuMenipis->count() }} bahan baku yang stoknya mencapai atau di bawah batas minimum.
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Bahan</th>
                            <th>Nama Bahan</th>
                            <th>Stok Tersedia</th>
                            <th>Stok Minimum</th>
                            <th>Satuan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($bahanBakuMenipis as $material)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $material->kode_bahan }}</td>
                                <td>{{ $material->nama_bahan }}</td>
                                <td>{{ number_format($material->stok_tersedia, 2, ',', '.') }}</td>
                                <td>{{ number_format($material->stok_minimum, 2, ',', '.') }}</td>
                                <td>{{ $material->unit->simbol ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @else

                <p class="empty">
                    Tidak ada bahan baku yang mencapai batas stok minimum.
                </p>

            @endif
        </div>

        <!-- Grafik Hasil Produksi -->
        <div class="section">
            <h2>Grafik Hasil Produksi</h2>

            @php
                $totalGrafik = $totalProduksiDisetujui + $totalRejectDisetujui;

                $persenProduksi = $totalGrafik > 0
                    ? ($totalProduksiDisetujui / $totalGrafik) * 100
                    : 0;

                $persenReject = $totalGrafik > 0
                    ? ($totalRejectDisetujui / $totalGrafik) * 100
                    : 0;
            @endphp

            <div style="display: flex; gap: 30px; flex-wrap: wrap;">

                <div class="chart-item">
                    <p style="margin-bottom: 10px;">
                        <strong>Total Produksi Disetujui</strong>
                    </p>

                    <div class="chart-track">
                        <div class="chart-bar"
                             style="background: #2563eb; width: {{ $persenProduksi }}%;">
                        </div>
                    </div>

                    <p style="margin-top: 10px;">
                        {{ number_format($totalProduksiDisetujui, 2, ',', '.') }} unit
                        ({{ number_format($persenProduksi, 1, ',', '.') }}%)
                    </p>
                </div>

                <div class="chart-item">
                    <p style="margin-bottom: 10px;">
                        <strong>Total Barang Reject</strong>
                    </p>

                    <div class="chart-track">
                        <div class="chart-bar"
                             style="background: #dc2626; width: {{ $persenReject }}%;">
                        </div>
                    </div>

                    <p style="margin-top: 10px;">
                        {{ number_format($totalRejectDisetujui, 2, ',', '.') }} unit
                        ({{ number_format($persenReject, 1, ',', '.') }}%)
                    </p>
                </div>

            </div>

            @if ($totalGrafik == 0)
                <p class="empty" style="margin-top: 15px;">
                    Belum ada hasil produksi yang disetujui.
                </p>
            @endif
        </div>

        <!-- Work Order Terbaru -->
        <div class="section">
            <h2>Work Order Terbaru</h2>

            @if ($workOrders->count() > 0)

                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor WO</th>
                            <th>Produk</th>
                            <th>Target Produksi</th>
                            <th>Tanggal Mulai</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($workOrders as $workOrder)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $workOrder->nomor_wo }}</td>
                                <td>{{ $workOrder->product->nama_produk ?? '-' }}</td>
                                <td>{{ number_format($workOrder->target_produksi, 2, ',', '.') }}</td>
                                <td>{{ $workOrder->tanggal_mulai }}</td>
                                <td>
                                    <span class="status">
                                        {{ ucfirst($workOrder->status) }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @else

                <p class="empty">Belum ada data Work Order.</p>

            @endif
        </div>

    </div>

</body>

</html>
