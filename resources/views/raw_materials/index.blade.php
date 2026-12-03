<!DOCTYPE html>
<html>
<head>
    <title>Data Bahan Baku</title>
</head>
<body>

    <h1>Data Bahan Baku</h1>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('raw-materials.create') }}">Tambah Bahan Baku</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Bahan</th>
                <th>Nama Bahan</th>
                <th>Kategori</th>
                <th>Satuan</th>
                <th>Harga</th>
                <th>Stok Minimum</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($rawMaterials as $index => $material)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $material->kode_bahan }}</td>
                    <td>{{ $material->nama_bahan }}</td>
                    <td>{{ $material->category->nama_kategori }}</td>
                    <td>{{ $material->unit->simbol }}</td>
                    <td>Rp {{ number_format($material->harga, 0, ',', '.') }}</td>
                    <td>{{ $material->stok_minimum }}</td>
                    <td>
                        <a href="{{ route('raw-materials.edit', $material->id) }}">Edit</a>

                        <form action="{{ route('raw-materials.destroy', $material->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus bahan baku ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">Belum ada data bahan baku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <br>

    <a href="/">Kembali ke Dashboard</a>

</body>
</html>
