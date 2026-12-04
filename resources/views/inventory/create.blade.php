<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi Persediaan</title>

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
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
        }

        textarea {
            resize: vertical;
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
    </style>
</head>
<body>

<div class="container">

    <h2>Tambah Transaksi Persediaan</h2>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('inventory.store') }}" method="POST">
        @csrf

        <label>Jenis Barang</label>
        <select id="jenis_barang" onchange="pilihBarang()" required>
            <option value="">-- Pilih Jenis Barang --</option>
            <option value="bahan">Bahan Baku</option>
            <option value="produk">Produk Jadi</option>
        </select>

        <label>Bahan Baku</label>
        <select name="raw_material_id" id="raw_material_id">
            <option value="">-- Pilih Bahan Baku --</option>
            @foreach($rawMaterials as $material)
                <option value="{{ $material->id }}"
                    {{ old('raw_material_id') == $material->id ? 'selected' : '' }}>
                    {{ $material->kode_bahan }} - {{ $material->nama_bahan }}
                </option>
            @endforeach
        </select>

        <label>Produk Jadi</label>
        <select name="product_id" id="product_id">
            <option value="">-- Pilih Produk Jadi --</option>
            @foreach($products as $product)
                <option value="{{ $product->id }}"
                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                    {{ $product->kode_produk }} - {{ $product->nama_produk }}
                </option>
            @endforeach
        </select>

        <label>Jenis Transaksi</label>
        <select name="jenis_transaksi" required>
            <option value="">-- Pilih Transaksi --</option>
            <option value="masuk" {{ old('jenis_transaksi') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
            <option value="keluar" {{ old('jenis_transaksi') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
        </select>

        <label>Jumlah</label>
        <input type="number" name="jumlah" min="0.01" step="0.01"
            value="{{ old('jumlah') }}" required>

        <label>Tanggal Transaksi</label>
        <input type="date" name="tanggal_transaksi"
            value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>

        <label>Keterangan</label>
        <textarea name="keterangan" rows="3">{{ old('keterangan') }}</textarea>

        <button type="submit">Simpan Transaksi</button>
        <a href="{{ route('inventory.index') }}">Kembali</a>

    </form>
</div>

<script>
    function pilihBarang() {
        const jenis = document.getElementById('jenis_barang').value;

        const bahan = document.getElementById('raw_material_id');
        const produk = document.getElementById('product_id');

        bahan.value = '';
        produk.value = '';

        bahan.disabled = jenis !== 'bahan';
        produk.disabled = jenis !== 'produk';

        bahan.required = jenis === 'bahan';
        produk.required = jenis === 'produk';
    }

    document.addEventListener('DOMContentLoaded', function () {
        const bahan = document.getElementById('raw_material_id');
        const produk = document.getElementById('product_id');

        if (bahan.value) {
            document.getElementById('jenis_barang').value = 'bahan';
        } else if (produk.value) {
            document.getElementById('jenis_barang').value = 'produk';
        }

        pilihBarang();
    });
</script>

</body>
</html>
