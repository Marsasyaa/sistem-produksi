<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Biaya Produksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 650px;
            margin: auto;
        }

        h2 {
            color: #1e293b;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
        }

        button, a {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        .error {
            color: red;
            font-size: 13px;
        }

        .info {
            background: #eff6ff;
            padding: 12px;
            border-radius: 5px;
            margin-top: 15px;
            color: #1e40af;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Biaya Produksi</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('production-costs.store') }}" method="POST">
        @csrf

        <label>Work Order</label>
        <select name="work_order_id" required>
            <option value="">-- Pilih Work Order --</option>

            @foreach($workOrders as $workOrder)
                <option value="{{ $workOrder->id }}"
                    {{ old('work_order_id') == $workOrder->id ? 'selected' : '' }}>
                    {{ $workOrder->nomor_wo }} - {{ $workOrder->product->nama_produk }}
                </option>
            @endforeach
        </select>

        <div class="info">
            <strong>Biaya Bahan Baku</strong><br>
            Biaya dihitung otomatis berdasarkan jumlah pemakaian bahan baku dan harga bahan.
        </div>

        <label>Biaya Tenaga Kerja (Rp)</label>
        <input type="number" name="biaya_tenaga_kerja"
            min="0" step="0.01"
            value="{{ old('biaya_tenaga_kerja') }}" required>

        <label>Biaya Overhead (Rp)</label>
        <input type="number" name="biaya_overhead"
            min="0" step="0.01"
            value="{{ old('biaya_overhead') }}" required>

        <button type="submit">Hitung Biaya Produksi</button>
        <a href="{{ route('production-costs.index') }}">Kembali</a>
    </form>
</div>

</body>
</html>
