<!DOCTYPE html>
<html>
<head>
    <title>Tambah Bahan Baku</title>
</head>
<body>

    <h1>Tambah Bahan Baku</h1>

    <form action="{{ route('raw-materials.store') }}" method="POST">
        @csrf

        <p>
            <label>Kode Bahan</label><br>
            <input type="text" name="kode_bahan" value="{{ old('kode_bahan') }}">
            @error('kode_bahan')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Nama Bahan</label><br>
            <input type="text" name="nama_bahan" value="{{ old('nama_bahan') }}">
            @error('nama_bahan')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="category_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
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
            <label>Harga</label><br>
            <input type="number" name="harga" min="0" step="0.01" value="{{ old('harga') }}">
            @error('harga')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Stok Minimum</label><br>
            <input type="number" name="stok_minimum" min="0" step="0.01" value="{{ old('stok_minimum') }}">
            @error('stok_minimum')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('raw-materials.index') }}">Kembali</a>
    </form>

</body>
</html>
