<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pemakaian Bahan Baku</title>
</head>
<body>

    <h2>Tambah Pemakaian Bahan Baku</h2>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('material-usages.store') }}" method="POST">
        @csrf

        <label>Nomor Work Order</label>
        <br>
        <select name="work_order_id" required>
            <option value="">-- Pilih Work Order --</option>

            @foreach($workOrders as $wo)
                <option value="{{ $wo->id }}">
                    {{ $wo->nomor_wo }} - {{ $wo->product->nama_produk }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Nama Bahan Baku</label>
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

        <label>Jumlah Digunakan</label>
        <br>
        <input type="number"
               name="jumlah_digunakan"
               step="0.01"
               min="0.01"
               required>

        <br><br>

        <button type="submit">Simpan</button>

        <a href="{{ route('material-usages.index') }}">Kembali</a>
    </form>

</body>
</html>
