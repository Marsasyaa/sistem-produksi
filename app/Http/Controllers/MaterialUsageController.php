<?php

namespace App\Http\Controllers;

use App\Models\MaterialUsage;
use App\Models\WorkOrder;
use App\Models\RawMaterial;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MaterialUsageController extends Controller
{
    public function index()
    {
        $materialUsages = MaterialUsage::with([
            'workOrder',
            'rawMaterial'
        ])->latest()->get();

        return view('material_usages.index', compact('materialUsages'));
    }

    public function create()
    {
        $workOrders = WorkOrder::where('status', 'disetujui')->get();
        $rawMaterials = RawMaterial::all();

        return view('material_usages.create', compact(
            'workOrders',
            'rawMaterials'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'work_order_id' => 'required|exists:work_orders,id',
            'raw_material_id' => 'required|exists:raw_materials,id',
            'jumlah_digunakan' => 'required|numeric|gt:0',
        ]);

        DB::transaction(function () use ($request) {

            // Mengunci Work Order dan memeriksa statusnya
            $workOrder = WorkOrder::where('id', $request->work_order_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($workOrder->status !== 'disetujui') {
                throw ValidationException::withMessages([
                    'work_order_id' => 'Work Order belum disetujui.'
                ]);
            }

            // Mengunci bahan baku
            $rawMaterial = RawMaterial::where('id', $request->raw_material_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Menghitung stok bahan baku
            $masuk = InventoryTransaction::where(
                'raw_material_id',
                $rawMaterial->id
            )->where('jenis_transaksi', 'masuk')->sum('jumlah');

            $keluar = InventoryTransaction::where(
                'raw_material_id',
                $rawMaterial->id
            )->where('jenis_transaksi', 'keluar')->sum('jumlah');

            $stokTersedia = $masuk - $keluar;

            // Memastikan stok mencukupi
            if ($request->jumlah_digunakan > $stokTersedia) {
                throw ValidationException::withMessages([
                    'jumlah_digunakan' =>
                        'Stok bahan baku tidak mencukupi. Stok tersedia: '
                        . $stokTersedia
                ]);
            }

            // Menyimpan pemakaian bahan baku
            $materialUsage = MaterialUsage::create([
                'work_order_id' => $workOrder->id,
                'raw_material_id' => $rawMaterial->id,
                'jumlah_digunakan' => $request->jumlah_digunakan,
            ]);

            // Mencatat transaksi barang keluar
            InventoryTransaction::create([
                'raw_material_id' => $rawMaterial->id,
                'product_id' => null,
                'jenis_transaksi' => 'keluar',
                'jumlah' => $request->jumlah_digunakan,
                'tanggal_transaksi' => now()->toDateString(),
                'keterangan' => 'Pemakaian bahan baku (PEMAKAIAN_ID:'
                    . $materialUsage->id . ') - WO: '
                    . $workOrder->nomor_wo,
            ]);
        });

        return redirect()->route('material-usages.index')
            ->with(
                'success',
                'Pemakaian bahan baku berhasil ditambahkan dan stok otomatis berkurang.'
            );
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $materialUsage = MaterialUsage::with('workOrder')
                ->findOrFail($id);

            // Mengunci bahan baku
            RawMaterial::where('id', $materialUsage->raw_material_id)
                ->lockForUpdate()
                ->firstOrFail();

            $kodeTransaksi = 'Pemakaian bahan baku (PEMAKAIAN_ID:'
                . $materialUsage->id . ') - WO: '
                . $materialUsage->workOrder->nomor_wo;

            // Mencari transaksi keluar milik pemakaian ini
            $transaksi = InventoryTransaction::where(
                'raw_material_id',
                $materialUsage->raw_material_id
            )->where(
                'jenis_transaksi',
                'keluar'
            )->where(
                'keterangan',
                $kodeTransaksi
            )->first();

            // Mengembalikan stok jika transaksi ditemukan
            if ($transaksi) {
                InventoryTransaction::create([
                    'raw_material_id' => $materialUsage->raw_material_id,
                    'product_id' => null,
                    'jenis_transaksi' => 'masuk',
                    'jumlah' => $transaksi->jumlah,
                    'tanggal_transaksi' => now()->toDateString(),
                    'keterangan' => 'Pembatalan pemakaian bahan baku (PEMAKAIAN_ID:'
                        . $materialUsage->id . ')',
                ]);
            }

            // Menghapus data pemakaian tanpa menghapus riwayat transaksi
            $materialUsage->delete();
        });

        return redirect()->route('material-usages.index')
            ->with(
                'success',
                'Data pemakaian dihapus dan stok bahan baku dikembalikan.'
            );
    }
}
