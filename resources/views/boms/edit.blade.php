<!DOCTYPE html>
<html>
<head>
    <title>Edit BOM</title>
</head>
<body>

    <h2>Edit Bill of Materials (BOM)</h2>

    <form action="{{ route('boms.update', $bom->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Produk Jadi</label>
        <br>
        <select name="product_id" required>
            @foreach($products as $product)
                <option value="{{ $product->id }}"
                    {{ $bom->product_id == $product->id ? 'selected' : '' }}>
                    {{ $product->nama_produk }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Bahan Baku</label>
        <br>
        <select name="raw_material_id" required>
            @foreach($rawMaterials as $material)
                <option value="{{ $material->id }}"
                    {{ $bom->raw_material_id == $material->id ? 'selected' : '' }}>
                    {{ $material->nama_bahan }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Jumlah Kebutuhan</label>
        <br>
        <input type="number" name="jumlah_kebutuhan"
               step="0.01" min="0.01"
               value="{{ $bom->jumlah_kebutuhan }}" required>

        <br><br>

        <button type="submit">Update</button>
        <a href="{{ route('boms.index') }}">Kembali</a>
    </form>

</body>
</html>
