<!DOCTYPE html>
<html>
<head>
    <title>Edit Work Order</title>
</head>
<body>

    <h2>Edit Perintah Kerja Produksi</h2>

    <form action="{{ route('work-orders.update', $workOrder->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nomor WO</label>
        <br>
        <input type="text" name="nomor_wo"
               value="{{ $workOrder->nomor_wo }}" required>

        <br><br>

        <label>Produk Jadi</label>
        <br>
        <select name="product_id" required>
            @foreach($products as $product)
                <option value="{{ $product->id }}"
                    {{ $workOrder->product_id == $product->id ? 'selected' : '' }}>
                    {{ $product->nama_produk }}
                </option>
            @endforeach
        </select>

        <br><br>

        <label>Target Produksi</label>
        <br>
        <input type="number" name="target_produksi"
               step="0.01" min="1"
               value="{{ $workOrder->target_produksi }}" required>

        <br><br>

        <label>Tanggal Mulai</label>
        <br>
        <input type="date" name="tanggal_mulai"
               value="{{ $workOrder->tanggal_mulai }}" required>

        <br><br>

        <label>Tanggal Selesai</label>
        <br>
        <input type="date" name="tanggal_selesai"
               value="{{ $workOrder->tanggal_selesai }}">

        <br><br>

        <button type="submit">Update</button>
        <a href="{{ route('work-orders.index') }}">Kembali</a>

    </form>

</body>
</html>
