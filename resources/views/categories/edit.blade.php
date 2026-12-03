<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori</title>
</head>
<body>

    <h2>Edit Kategori</h2>

    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nama Kategori</label><br>
            <input type="text"
                   name="nama_kategori"
                   value="{{ old('nama_kategori', $category->nama_kategori) }}"
                   required>

            @error('nama_kategori')
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>

        <br>

        <div>
            <label>Keterangan</label><br>
            <textarea name="keterangan">{{ old('keterangan', $category->keterangan) }}</textarea>
        </div>

        <br>

        <button type="submit">Update</button>
        <a href="{{ route('categories.index') }}">Kembali</a>
    </form>

</body>
</html>
