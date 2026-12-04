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
            color: #172554;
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

        .stock-chart-item {
            margin-bottom: 20px;
        }

        .stock-chart-label {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .stock-chart-label strong {
            color: #172554;
        }

        .stock-value {
            font-weight: bold;
            white-space: nowrap;
        }

        .stock-material {
            background: #2563eb;
        }

        .stock-product {
            background: #16a34a;
        }

        .status-menunggu {
            color: #d97706 !important;
        }

        .status-disetujui {
            color: #16a34a !important;
        }

        .status-ditolak {
            color: #dc2626 !important;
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

            <div class="card">
                <h3>Total Produk Baik</h3>
                <p>{{ number_format($totalProdukBaik, 2, ',', '.') }}</p>
            </div>

        </div>

        <!-- Ringkasan Status Work Order -->
        <div class="cards">

            <div class="card">
                <h3>Work Order Menunggu</h3>
                <p class="status-menunggu">
                    {{ $totalWorkOrderMenunggu }}
                </p>
            </div>

            <div class="card">
                <h3>Work Order Disetujui</h3>
                <p class="status-disetujui">
                    {{ $totalWorkOrderDisetujui }}
                </p>
            </div>

            <div class="card">
                <h3>Work Order Ditolak</h3>
                <p class="status-ditolak">
                    {{ $totalWorkOrderDitolak }}
                </p>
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

        <!-- Grafik Stok Bahan Baku -->
        <div class="section">
            <h2>Grafik Persediaan Bahan Baku</h2>

            @php
                $maksStokBahan = $stokBahanBaku->max('stok_tersedia') ?? 0;
            @endphp

            @if ($stokBahanBaku->count() > 0)

                @foreach ($stokBahanBaku as $material)

                    @php
                        $persenStok = $maksStokBahan > 0
                            ? ($material->stok_tersedia / $maksStokBahan) * 100
                            : 0;
                    @endphp

                    <div class="stock-chart-item">

                        <div class="stock-chart-label">
                            <strong>{{ $material->nama_bahan }}</strong>

                            <span class="stock-value">
                                {{ number_format($material->stok_tersedia, 2, ',', '.') }}
                                {{ $material->unit->simbol ?? '' }}
                            </span>
                        </div>

                        <div class="chart-track">
                            <div class="chart-bar stock-material"
                                 style="width: {{ $persenStok }}%;">
                            </div>
                        </div>

                    </div>

                @endforeach

            @else

                <p class="empty">Belum ada data bahan baku.</p>

            @endif
        </div>

        <!-- Grafik Stok Produk Jadi -->
        <div class="section">
            <h2>Grafik Persediaan Produk Jadi</h2>

            @php
                $maksStokProduk = $stokProdukJadi->max('stok_tersedia') ?? 0;
            @endphp

            @if ($stokProdukJadi->count() > 0)

                @foreach ($stokProdukJadi as $product)

                    @php
                        $persenStok = $maksStokProduk > 0
                            ? ($product->stok_tersedia / $maksStokProduk) * 100
                            : 0;
                    @endphp

                    <div class="stock-chart-item">

                        <div class="stock-chart-label">
                            <strong>{{ $product->nama_produk }}</strong>

                            <span class="stock-value">
                                {{ number_format($product->stok_tersedia, 2, ',', '.') }}
                            </span>
                        </div>

                        <div class="chart-track">
                            <div class="chart-bar stock-product"
                                 style="width: {{ $persenStok }}%;">
                            </div>
                        </div>

                    </div>

                @endforeach

            @else

                <p class="empty">Belum ada data produk jadi.</p>

            @endif
        </div>

        <!-- Grafik Hasil Produksi -->
        <div class="section">
            <h2>Grafik Hasil Produksi</h2>

            @php
                $persenProdukBaik = $totalProduksiDisetujui > 0
                    ? ($totalProdukBaik / $totalProduksiDisetujui) * 100
                    : 0;

                $persenReject = $totalProduksiDisetujui > 0
                    ? ($totalRejectDisetujui / $totalProduksiDisetujui) * 100
                    : 0;
            @endphp

            <div style="display: flex; gap: 30px; flex-wrap: wrap;">

                <div class="chart-item">
                    <p style="margin-bottom: 10px;">
                        <strong>Produk Baik</strong>
                    </p>

                    <div class="chart-track">
                        <div class="chart-bar"
                             style="background: #16a34a; width: {{ $persenProdukBaik }}%;">
                        </div>
                    </div>

                    <p style="margin-top: 10px;">
                        {{ number_format($totalProdukBaik, 2, ',', '.') }} unit
                        ({{ number_format($persenProdukBaik, 1, ',', '.') }}%)
                    </p>
                </div>

                <div class="chart-item">
                    <p style="margin-bottom: 10px;">
                        <strong>Barang Reject</strong>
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

            @if ($totalProduksiDisetujui == 0)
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
