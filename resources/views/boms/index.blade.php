<!DOCTYPE html>
<html>
<head>
    <title>Data BOM</title>
</head>
<body>

    <h2>Data Bill of Materials (BOM)</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('boms.create') }}">Tambah BOM</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Bahan Baku</th>
                <th>Jumlah Kebutuhan</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($boms as $bom)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $bom->product->nama_produk }}</td>
                    <td>{{ $bom->rawMaterial->nama_bahan }}</td>
                    <td>{{ $bom->jumlah_kebutuhan }}</td>
                    <td>
                        <a href="{{ route('boms.edit', $bom->id) }}">Edit</a>

                        <form action="{{ route('boms.destroy', $bom->id) }}"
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
                    <td colspan="5">Belum ada data BOM.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
