<!DOCTYPE html>
<html>
<head>
    <title>Tambah BOM</title>
</head>
<body>

    <h2>Tambah Bill of Materials (BOM)</h2>

    <form action="{{ route('boms.store') }}" method="POST">
        @csrf

        <label>Produk Jadi</label>
        <br>
        <select name="product_id" required>
            <option value="">-- Pilih Produk --</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}">
                    {{ $product->nama_produk }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Bahan Baku</label>
        <br>
        <select name="raw_material_id" required>
            <option value="">-- Pilih Bahan Baku --</option>
            @foreach($rawMaterials as $material)
                <option value="{{ $material->id }}">
                    {{ $material->nama_bahan }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Jumlah Kebutuhan</label>
        <br>
        <input type="number" name="jumlah_kebutuhan"
               step="0.01" min="0.01" required>

        <br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('boms.index') }}">Kembali</a>
    </form>

</body>
</html>
