<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Work Order - Sistem Produksi</title>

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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 900px;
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
            text-decoration: none;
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

        .btn-edit {
            background: #f59e0b;
        }

        .btn-hapus {
            background: #991b1b;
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
        <a href="/work-orders" class="active">Work Order</a>
        <a href="/material-usages">Penggunaan Bahan</a>
        <a href="/production-results">Hasil Produksi</a>
        <a href="/inventory">Persediaan</a>
        <a href="/production-costs">Biaya Produksi</a>
        <a href="/production-reports">Laporan Produksi</a>
    </div>

    <div class="main">
        <div class="content">

            <h1>Data Perintah Kerja Produksi</h1>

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

            <a href="{{ route('work-orders.create') }}" class="btn-tambah">
                + Tambah Work Order
            </a>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor WO</th>
                            <th>Produk</th>
                            <th>Target Produksi</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($workOrders as $wo)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $wo->nomor_wo }}</td>
                                <td>{{ $wo->product->nama_produk }}</td>
                                <td>{{ $wo->target_produksi }}</td>
                                <td>{{ $wo->tanggal_mulai }}</td>
                                <td>{{ $wo->tanggal_selesai ?? '-' }}</td>

                                <td>
                                    <span class="status {{ $wo->status }}">
                                        {{ ucfirst($wo->status) }}
                                    </span>
                                </td>

                                <td>
                                    @if($wo->status === 'menunggu')

                                        <form action="{{ route('work-orders.approve', $wo->id) }}"
                                              method="POST"
                                              style="display:inline;">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-setujui"
                                                    onclick="return confirm('Setujui Work Order ini?')">
                                                Setujui
                                            </button>
                                        </form>

                                        <form action="{{ route('work-orders.reject', $wo->id) }}"
                                              method="POST"
                                              style="display:inline;">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-tolak"
                                                    onclick="return confirm('Tolak Work Order ini?')">
                                                Tolak
                                            </button>
                                        </form>

                                    @endif

                                    <a href="{{ route('work-orders.edit', $wo->id) }}"
                                       class="btn btn-edit">
                                        Edit
                                    </a>

                                    <form action="{{ route('work-orders.destroy', $wo->id) }}"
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
                                <td colspan="8" style="text-align:center;">
                                    Belum ada data Work Order.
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
