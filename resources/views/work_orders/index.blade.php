<!DOCTYPE html>
<html>
<head>
    <title>Data Work Order</title>
</head>
<body>

    <h2>Data Perintah Kerja Produksi</h2>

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

    <a href="{{ route('work-orders.create') }}">Tambah Work Order</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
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
                    <td>{{ $wo->status }}</td>

                    <td>
                        @if($wo->status === 'menunggu')

                            <form action="{{ route('work-orders.approve', $wo->id) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                <button type="submit"
                                    onclick="return confirm('Setujui Work Order ini?')">
                                    Setujui
                                </button>
                            </form>

                            <form action="{{ route('work-orders.reject', $wo->id) }}"
                                  method="POST"
                                  style="display:inline;">
                                @csrf
                                <button type="submit"
                                    onclick="return confirm('Tolak Work Order ini?')">
                                    Tolak
                                </button>
                            </form>

                        @endif

                        <a href="{{ route('work-orders.edit', $wo->id) }}">Edit</a>

                        <form action="{{ route('work-orders.destroy', $wo->id) }}"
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
                    <td colspan="8">Belum ada data Work Order.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
