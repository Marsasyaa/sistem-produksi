<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>

    <h1>Edit Produk Jadi</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label>Kode Produk</label><br>
            <input type="text" name="kode_produk"
                value="{{ old('kode_produk', $product->kode_produk) }}">
            @error('kode_produk')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Nama Produk</label><br>
            <input type="text" name="nama_produk"
                value="{{ old('nama_produk', $product->nama_produk) }}">
            @error('nama_produk')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Satuan</label><br>
            <select name="unit_id">
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}"
                        {{ old('unit_id', $product->unit_id) == $unit->id ? 'selected' : '' }}>
                        {{ $unit->nama_satuan }} ({{ $unit->simbol }})
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi">{{ old('deskripsi', $product->deskripsi) }}</textarea>
        </p>

        <button type="submit">Update</button>
        <a href="{{ route('products.index') }}">Kembali</a>

    </form>

</body>
</html>
