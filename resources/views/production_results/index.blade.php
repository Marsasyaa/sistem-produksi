<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Produksi - Sistem Produksi</title>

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
            margin-bottom: 8px;
        }

        .subtitle {
            color: #6b7280;
            margin-bottom: 20px;
        }

        .total {
            margin-bottom: 20px;
            color: #4b5563;
            font-size: 14px;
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
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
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
            min-width: 850px;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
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

        .btn {
            display: inline-block;
            padding: 7px 10px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            margin: 2px;
            font-size: 12px;
        }

        .btn-setujui {
            background: #16a34a;
        }

        .btn-tolak {
            background: #dc2626;
        }

        .btn-hapus {
            background: #991b1b;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .empty {
            text-align: center;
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

            .content {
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
        <a href="/production-results" class="active">Hasil Produksi</a>
        <a href="/inventory">Persediaan</a>
        <a href="/production-costs">Biaya Produksi</a>
        <a href="/production-reports">Laporan Produksi</a>
    </div>

    <div class="main">
        <div class="content">

            <h1>Data Hasil Produksi</h1>
            <p class="subtitle">Daftar hasil produksi dari setiap Work Order.</p>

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

            <p class="total">
                Total hasil produksi: <strong>{{ $productionResults->count() }}</strong>
            </p>

            <a href="{{ route('production-results.create') }}" class="btn-tambah">
                + Tambah Hasil Produksi
            </a>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor WO</th>
                            <th>Produk</th>
                            <th>Jumlah Produksi</th>
                            <th>Jumlah Reject</th>
                            <th>Catatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($productionResults as $result)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $result->workOrder->nomor_wo }}</td>
                                <td>{{ $result->workOrder->product->nama_produk }}</td>
                                <td>{{ number_format($result->jumlah_produksi, 2, ',', '.') }}</td>
                                <td>{{ number_format($result->jumlah_reject, 2, ',', '.') }}</td>
                                <td>{{ $result->catatan ?? '-' }}</td>

                                <td>
                                    <span class="status {{ $result->status }}">
                                        {{ ucfirst($result->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if($result->status === 'menunggu')
                                        <form action="{{ route('production-results.approve', $result->id) }}"
                                              method="POST"
                                              style="display:inline;">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-setujui"
                                                    onclick="return confirm('Setujui hasil produksi ini?')">
                                                Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('production-results.reject', $result->id) }}"
                                              method="POST"
                                              style="display:inline;">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-tolak"
                                                    onclick="return confirm('Tolak hasil produksi ini?')">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('production-results.destroy', $result->id) }}"
                                          method="POST"
                                          style="display:inline;">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-hapus"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="empty">
                                    Belum ada data hasil produksi.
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
