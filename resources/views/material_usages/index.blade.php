<!DOCTYPE html>
<html>
<head>
    <title>Data Pemakaian Bahan Baku</title>
</head>
<body>

    <h2>Data Pemakaian Bahan Baku Produksi</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('material-usages.create') }}">
        Tambah Pemakaian Bahan
    </a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nomor WO</th>
                <th>Nama Bahan Baku</th>
                <th>Jumlah Digunakan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($materialUsages as $usage)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $usage->workOrder->nomor_wo }}</td>
                    <td>{{ $usage->rawMaterial->nama_bahan }}</td>
                    <td>{{ $usage->jumlah_digunakan }}</td>
                    <td>
                        <form action="{{ route('material-usages.destroy', $usage->id) }}"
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
                    <td colspan="5">Belum ada data pemakaian bahan baku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
