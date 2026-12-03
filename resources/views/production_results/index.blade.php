<!DOCTYPE html>
<html>
<head>
    <title>Data Hasil Produksi</title>
</head>
<body>

    <h2>Data Hasil Produksi</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if(session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

    <a href="{{ route('production-results.create') }}">
        Tambah Hasil Produksi
    </a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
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
                    <td>{{ $result->jumlah_produksi }}</td>
                    <td>{{ $result->jumlah_reject }}</td>
                    <td>{{ $result->catatan ?? '-' }}</td>
                    <td>{{ ucfirst($result->status) }}</td>

                    <td>
                        @if($result->status === 'menunggu')
                            <form action="{{ route('production-results.approve', $result->id) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                <button type="submit">
                                    Setujui
                                </button>
                            </form>

                            <form action="{{ route('production-results.reject', $result->id) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                <button type="submit">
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
                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data hasil produksi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
