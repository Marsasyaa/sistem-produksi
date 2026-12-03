<!DOCTYPE html>
<html>
<head>
    <title>Tambah Work Order</title>
</head>
<body>

    <h2>Tambah Perintah Kerja Produksi</h2>

    <form action="{{ route('work-orders.store') }}" method="POST">
        @csrf

        <label>Nomor WO</label>
        <br>
        <input type="text" name="nomor_wo"
               placeholder="Contoh: WO-001" required>

        <br><br>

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

        <label>Target Produksi</label>
        <br>
        <input type="number" name="target_produksi"
               step="0.01" min="1" required>

        <br><br>

        <label>Tanggal Mulai</label>
        <br>
        <input type="date" name="tanggal_mulai" required>

        <br><br>

        <label>Tanggal Selesai</label>
        <br>
        <input type="date" name="tanggal_selesai">

        <br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('work-orders.index') }}">Kembali</a>

    </form>

</body>
</html>
