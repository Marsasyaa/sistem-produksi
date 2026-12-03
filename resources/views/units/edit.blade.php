<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Satuan</title>
</head>
<body>

    <h2>Edit Satuan</h2>

    <form action="{{ route('units.update', $unit->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Satuan</label><br>
            <input type="text"
                   name="nama_satuan"
                   value="{{ old('nama_satuan', $unit->nama_satuan) }}"
                   required>

            @error('nama_satuan')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Simbol</label><br>
            <input type="text"
                   name="simbol"
                   value="{{ old('simbol', $unit->simbol) }}"
                   required>

            @error('simbol')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <button type="submit">Update</button>
        <a href="{{ route('units.index') }}">Kembali</a>
    </form>

</body>
</html>
