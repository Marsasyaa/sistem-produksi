<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Satuan</title>
</head>
<body>

    <h2>Data Satuan</h2>

    @if(session('success'))
        <p style="color:green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('units.create') }}">+ Tambah Satuan</a>

    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Satuan</th>
                <th>Simbol</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($units as $unit)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $unit->nama_satuan }}</td>
                    <td>{{ $unit->simbol }}</td>
                    <td>
                        <a href="{{ route('units.edit', $unit->id) }}">Edit</a>

                        <form action="{{ route('units.destroy', $unit->id) }}"
                              method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus satuan ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Belum ada data satuan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
