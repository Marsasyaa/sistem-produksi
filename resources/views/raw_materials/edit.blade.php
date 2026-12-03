<!DOCTYPE html>
<html>
<head>
    <title>Edit Bahan Baku</title>
</head>
<body>

    <h1>Edit Bahan Baku</h1>

    <form action="{{ route('raw-materials.update', $rawMaterial->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label>Kode Bahan</label><br>
            <input type="text" name="kode_bahan" value="{{ old('kode_bahan', $rawMaterial->kode_bahan) }}">
            @error('kode_bahan')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Nama Bahan</label><br>
            <input type="text" name="nama_bahan" value="{{ old('nama_bahan', $rawMaterial->nama_bahan) }}">
            @error('nama_bahan')
                <br><span style="color:red">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label>Kategori</label><br>
            <select name="category_id">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $rawMaterial->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Satuan</label><br>
            <select name="unit_id">
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}"
                        {{ old('unit_id', $rawMaterial->unit_id) == $unit->id ? 'selected' : '' }}>
                        {{ $unit->nama_satuan }} ({{ $unit->simbol }})
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Harga</label><br>
            <input type="number" name="harga" min="0" step="0.01" value="{{ old('harga', $rawMaterial->harga) }}">
        </p>

        <p>
            <label>Stok Minimum</label><br>
            <input type="number" name="stok_minimum" min="0" step="0.01" value="{{ old('stok_minimum', $rawMaterial->stok_minimum) }}">
        </p>

        <button type="submit">Update</button>
        <a href="{{ route('raw-materials.index') }}">Kembali</a>

    </form>

</body>
</html>
