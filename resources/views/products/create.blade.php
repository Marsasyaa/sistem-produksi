<!DOCTYPE html>
<html>
<head>
    <title>Tambah Produk</title>
</head>
<body>

    <h1>Tambah Produk Jadi</h1>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <p>
            <label>Kode Produk</label><br>
            <input type="text" name="kode_produk" value="{{ old('kode_produk') }}">
            @error('kode_produk')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Nama Produk</label><br>
            <input type="text" name="nama_produk" value="{{ old('nama_produk') }}">
            @error('nama_produk')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Satuan</label><br>
            <select name="unit_id">
                <option value="">-- Pilih Satuan --</option>
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}"
                        {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                        {{ $unit->nama_satuan }} ({{ $unit->simbol }})
                    </option>
                @endforeach
            </select>
            @error('unit_id')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Deskripsi</label><br>
            <textarea name="deskripsi">{{ old('deskripsi') }}</textarea>
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('products.index') }}">Kembali</a>

    </form>

</body>
</html>
