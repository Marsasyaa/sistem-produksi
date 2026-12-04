<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use App\Models\RawMaterial;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryController extends Controller
{
    public function index()
    {
        // Mengambil semua bahan baku dan menghitung stok tersedia
        $rawMaterials = RawMaterial::all();

        foreach ($rawMaterials as $material) {
            $masuk = InventoryTransaction::where('raw_material_id', $material->id)
                ->where('jenis_transaksi', 'masuk')
                ->sum('jumlah');

            $keluar = InventoryTransaction::where('raw_material_id', $material->id)
                ->where('jenis_transaksi', 'keluar')
                ->sum('jumlah');

            $material->stok_tersedia = $masuk - $keluar;
        }

        // Mengambil semua produk jadi dan menghitung stok tersedia
        $products = Product::all();

        foreach ($products as $product) {
            $masuk = InventoryTransaction::where('product_id', $product->id)
                ->where('jenis_transaksi', 'masuk')
                ->sum('jumlah');

            $keluar = InventoryTransaction::where('product_id', $product->id)
                ->where('jenis_transaksi', 'keluar')
                ->sum('jumlah');

            $product->stok_tersedia = $masuk - $keluar;
        }

        // Mengambil riwayat transaksi
        $transactions = InventoryTransaction::with([
            'rawMaterial',
            'product'
        ])->latest()->get();

        return view('inventory.index', compact(
            'rawMaterials',
            'products',
            'transactions'
        ));
    }

    public function create()
    {
        $rawMaterials = RawMaterial::all();
        $products = Product::all();

        return view('inventory.create', compact(
            'rawMaterials',
            'products'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'raw_material_id' => 'nullable|exists:raw_materials,id',
            'product_id' => 'nullable|exists:products,id',
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|numeric|gt:0',
            'tanggal_transaksi' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        // Memastikan hanya satu jenis barang yang dipilih
        if (
            (empty($request->raw_material_id) && empty($request->product_id)) ||
            (!empty($request->raw_material_id) && !empty($request->product_id))
        ) {
            return back()->withErrors([
                'barang' => 'Pilih salah satu: bahan baku atau produk jadi.'
            ])->withInput();
        }

        DB::transaction(function () use ($request) {

            // Mengunci data barang agar pengecekan stok lebih aman
            if ($request->raw_material_id) {
                $barang = RawMaterial::where('id', $request->raw_material_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $query = InventoryTransaction::where(
                    'raw_material_id',
                    $barang->id
                );
            } else {
                $barang = Product::where('id', $request->product_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $query = InventoryTransaction::where(
                    'product_id',
                    $barang->id
                );
            }

            // Menghitung stok terbaru
            $masuk = (clone $query)
                ->where('jenis_transaksi', 'masuk')
                ->sum('jumlah');

            $keluar = (clone $query)
                ->where('jenis_transaksi', 'keluar')
                ->sum('jumlah');

            $stokTersedia = $masuk - $keluar;

            // Memastikan stok mencukupi sebelum barang keluar
            if (
                $request->jenis_transaksi === 'keluar' &&
                $request->jumlah > $stokTersedia
            ) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $stokTersedia
                ]);
            }

            // Menyimpan transaksi persediaan
            InventoryTransaction::create([
                'raw_material_id' => $request->raw_material_id,
                'product_id' => $request->product_id,
                'jenis_transaksi' => $request->jenis_transaksi,
                'jumlah' => $request->jumlah,
                'tanggal_transaksi' => $request->tanggal_transaksi,
                'keterangan' => $request->keterangan,
            ]);
        });

        return redirect()->route('inventory.index')
            ->with('success', 'Transaksi persediaan berhasil ditambahkan.');
    }
}
