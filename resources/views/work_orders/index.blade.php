<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Work Order - Sistem Produksi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f6fb;
            color: #333;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: #192957;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            overflow-y: auto;
        }

        .sidebar h2 {
            padding: 25px 20px;
            font-size: 21px;
        }

        .sidebar a {
            display: block;
            padding: 14px 25px;
            color: white;
            text-decoration: none;
            font-size: 15px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #304579;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 25px;
            color: #263654;
        }

        .content {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .content h2 {
            margin-bottom: 10px;
            font-size: 20px;
            color: #263654;
        }

        .total {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .btn-tambah {
            display: inline-block;
            background: #2563eb;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
        }

        .btn-tambah:hover {
            background: #1d4ed8;
        }

        .success, .error {
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .table-wrapper {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            min-width: 950px;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        th {
            background: #f8fafc;
            color: #263654;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fafc;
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
            background: #dcfce7;
            color: #166534;
        }

        .ditolak {
            background: #fee2e2;
            color: #991b1b;
        }

        .diproses {
            background: #dbeafe;
            color: #1e40af;
        }

        .btn {
            display: inline-block;
            padding: 7px 10px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            cursor: pointer;
            font-size: 12px;
            white-space: nowrap;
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

        .btn-setujui:hover {
            background: #15803d;
        }

        .btn-tolak:hover,
        .btn-hapus:hover {
            background: #b91c1c;
        }

        .btn-edit:hover {
            background: #d97706;
        }

        .aksi {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .aksi form {
            margin: 0;
        }

        .kosong {
            text-align: center;
            color: #64748b;
            padding: 25px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 190px;
            }

            .sidebar a {
                padding: 12px 18px;
                font-size: 14px;
            }

            .main {
                margin-left: 190px;
                padding: 15px;
            }

            .content {
                padding: 18px;
            }

            .header h1 {
                font-size: 21px;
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

        <div class="header">
            <h1>Data Perintah Kerja Produksi</h1>
        </div>

        <div class="content">

            <h2>Daftar Work Order</h2>

            <p class="total">
                Total Work Order: {{ $workOrders->count() }}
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
                    <ul style="margin-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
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
                                <td>{{ $wo->product->nama_produk ?? '-' }}</td>
                                <td>{{ number_format($wo->target_produksi, 2, ',', '.') }}</td>
                                <td>{{ $wo->tanggal_mulai }}</td>
                                <td>{{ $wo->tanggal_selesai ?? '-' }}</td>

                                <td>
                                    <span class="status {{ $wo->status }}">
                                        {{ ucfirst($wo->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="aksi">

                                        @if($wo->status === 'menunggu')

                                            <form action="{{ route('work-orders.approve', $wo->id) }}"
                                                  method="POST">
                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-setujui"
                                                        onclick="return confirm('Setujui Work Order ini?')">
                                                    Setujui
                                                </button>
                                            </form>

                                            <form action="{{ route('work-orders.reject', $wo->id) }}"
                                                  method="POST">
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
                                              method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-hapus"
                                                    onclick="return confirm('Yakin ingin menghapus Work Order ini?')">
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="kosong">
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
