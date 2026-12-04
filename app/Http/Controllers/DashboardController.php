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
        // Mengambil semua bahan baku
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

        // Mengambil semua produk jadi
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

        // Total stok berdasarkan transaksi persediaan
        $totalStokBahanBaku = $rawMaterials->sum('stok_tersedia');
        $totalStokProduk = $products->sum('stok_tersedia');

        // Bahan baku yang mencapai batas stok minimum
        $bahanBakuMenipis = $rawMaterials->filter(function ($material) {
            return $material->stok_tersedia <= $material->stok_minimum;
        });

        // Ringkasan status Work Order
        $totalWorkOrderMenunggu = WorkOrder::where('status', 'menunggu')->count();

        $totalWorkOrderDisetujui = WorkOrder::where('status', 'disetujui')->count();

        $totalWorkOrderDitolak = WorkOrder::where('status', 'ditolak')->count();

        // Work Order terbaru
        $workOrders = WorkOrder::with('product')
            ->latest()
            ->take(5)
            ->get();

        // Total produksi yang sudah disetujui
        $hasilProduksiDisetujui = ProductionResult::where('status', 'disetujui');

        $totalProduksiDisetujui = (clone $hasilProduksiDisetujui)
            ->sum('jumlah_produksi');

        $totalRejectDisetujui = (clone $hasilProduksiDisetujui)
            ->sum('jumlah_reject');

        // Total produk baik yang sudah disetujui
        $totalProdukBaik = $totalProduksiDisetujui - $totalRejectDisetujui;

        // Data grafik persediaan
        $stokBahanBaku = $rawMaterials;
        $stokProdukJadi = $products;

        return view('dashboard', compact(
            'totalBahanBaku',
            'totalProduk',
            'totalWorkOrder',
            'totalHasilProduksi',
            'totalStokBahanBaku',
            'totalStokProduk',
            'totalWorkOrderMenunggu',
            'totalWorkOrderDisetujui',
            'totalWorkOrderDitolak',
            'workOrders',
            'bahanBakuMenipis',
            'totalProduksiDisetujui',
            'totalRejectDisetujui',
            'totalProdukBaik',
            'stokBahanBaku',
            'stokProdukJadi'
        ));
    }
}
