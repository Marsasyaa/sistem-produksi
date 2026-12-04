<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\InventoryTransaction;
use App\Models\WorkOrder;
use App\Models\ProductionResult;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung stok seluruh bahan baku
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

        // Menghitung stok seluruh produk jadi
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

        // Ringkasan data
        $totalBahanBaku = $rawMaterials->count();
        $totalProduk = $products->count();
        $totalWorkOrder = WorkOrder::count();
        $totalHasilProduksi = ProductionResult::count();

        // Total stok
        $totalStokBahanBaku = $rawMaterials->sum('stok_tersedia');
        $totalStokProduk = $products->sum('stok_tersedia');

        // Bahan baku yang stoknya mencapai batas minimum
        $bahanBakuMenipis = $rawMaterials->filter(function ($material) {
            return $material->stok_tersedia <= $material->stok_minimum;
        });

        // Work Order terbaru
        $workOrders = WorkOrder::with('product')
            ->latest()
            ->take(5)
            ->get();

        // Data grafik hasil produksi yang disetujui
        $totalProduksiDisetujui = ProductionResult::where('status', 'disetujui')
            ->sum('jumlah_produksi');

        $totalRejectDisetujui = ProductionResult::where('status', 'disetujui')
            ->sum('jumlah_reject');

        // Data grafik persediaan bahan baku
        $stokBahanBaku = $rawMaterials;

        // Data grafik persediaan produk jadi
        $stokProdukJadi = $products;

        // Menampilkan Dashboard
        return view('dashboard', compact(
            'totalBahanBaku',
            'totalProduk',
            'totalWorkOrder',
            'totalHasilProduksi',
            'totalStokBahanBaku',
            'totalStokProduk',
            'workOrders',
            'bahanBakuMenipis',
            'totalProduksiDisetujui',
            'totalRejectDisetujui',
            'stokBahanBaku',
            'stokProdukJadi'
        ));
    }
}
