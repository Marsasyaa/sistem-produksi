<!DOCTYPE html>
<html>
<head>
    <title>Tambah Hasil Produksi</title>
</head>
<body>

    <h2>Tambah Hasil Produksi</h2>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('production-results.store') }}" method="POST">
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

        <label>Jumlah Produksi</label>
        <br>
        <input type="number"
               name="jumlah_produksi"
               step="0.01"
               min="0"
               required>

        <br><br>

        <label>Jumlah Reject (Produk Rusak)</label>
        <br>
        <input type="number"
               name="jumlah_reject"
               step="0.01"
               min="0"
               required>

        <br><br>

        <label>Catatan</label>
        <br>
        <textarea name="catatan" rows="4" cols="40"></textarea>

        <br><br>

        <button type="submit">Simpan</button>

        <a href="{{ route('production-results.index') }}">Kembali</a>
    </form>

</body>
</html>
