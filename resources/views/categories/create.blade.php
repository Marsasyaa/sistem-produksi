<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kategori</title>
</head>
<body>

    <h2>Tambah Kategori</h2>

    <form action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div>
            <label>Nama Kategori</label><br>
            <input type="text" name="nama_kategori"
                   value="{{ old('nama_kategori') }}" required>
            
            @error('nama_kategori')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Keterangan</label><br>
            <textarea name="keterangan">{{ old('keterangan') }}</textarea>
        </div>

        <br>

        <button type="submit">Simpan</button>
        <a href="{{ route('categories.index') }}">Kembali</a>
    </form>

</body>
</html>
