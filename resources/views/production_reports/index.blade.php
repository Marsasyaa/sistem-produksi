<!DOCTYPE html>
<html>
<head>
    <title>Laporan Produksi</title>
</head>
<body>

<a href="{{ route('production-reports.pdf', request()->query()) }}"
   style="display: inline-block; padding: 8px 12px; background: #dc3545; color: white; text-decoration: none; border-radius: 4px; margin-bottom: 15px;">
    Download PDF
</a>

    <h2>Laporan Produksi</h2>

    <a href="{{ url('/') }}">Kembali ke Dashboard</a>
    <br><br>

<form action="{{ route('production-reports.index') }}" method="GET">
    <label>Filter Status:</label>

    <select name="status">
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

    <button type="submit">Filter</button>

    <a href="{{ route('production-reports.index') }}">Reset</a>
</form>

<br>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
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
                    <td>{{ $result->workOrder->target_produksi }}</td>
                    <td>{{ $result->jumlah_produksi }}</td>
                    <td>{{ $result->jumlah_reject }}</td>
                    <td>{{ ucfirst($result->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada laporan produksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
