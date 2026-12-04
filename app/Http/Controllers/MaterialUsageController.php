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
        ])->get();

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
            'jumlah_digunakan' => 'required|numeric|min:0.01',
        ]);

        DB::transaction(function () use ($request) {

            $workOrder = WorkOrder::findOrFail($request->work_order_id);

            if ($workOrder->status != 'disetujui') {
                throw ValidationException::withMessages([
                    'work_order_id' => 'Work Order belum disetujui.'
                ]);
            }

            // Mengunci data bahan baku selama proses pencatatan
            RawMaterial::where('id', $request->raw_material_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Menghitung stok bahan baku
            $masuk = InventoryTransaction::where(
                'raw_material_id',
                $request->raw_material_id
            )->where('jenis_transaksi', 'masuk')->sum('jumlah');

            $keluar = InventoryTransaction::where(
                'raw_material_id',
                $request->raw_material_id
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

            // Menyimpan data pemakaian
            $materialUsage = MaterialUsage::create([
                'work_order_id' => $request->work_order_id,
                'raw_material_id' => $request->raw_material_id,
                'jumlah_digunakan' => $request->jumlah_digunakan,
            ]);

            // Mencatat barang keluar secara otomatis
            InventoryTransaction::create([
                'raw_material_id' => $request->raw_material_id,
                'product_id' => null,
                'jenis_transaksi' => 'keluar',
                'jumlah' => $request->jumlah_digunakan,
                'tanggal_transaksi' => now()->toDateString(),
                'keterangan' => 'Pemakaian bahan baku (PEMAKAIAN_ID:'
                    . $materialUsage->id . ') - WO: ' . $workOrder->nomor_wo,
            ]);
        });

        return redirect()->route('material-usages.index')
            ->with('success', 'Pemakaian bahan baku berhasil ditambahkan dan stok otomatis berkurang.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $materialUsage = MaterialUsage::findOrFail($id);

            $kodeTransaksi = 'Pemakaian bahan baku (PEMAKAIAN_ID:'
                . $materialUsage->id . ') - WO: '
                . $materialUsage->workOrder->nomor_wo;

            // Mencari transaksi keluar yang dibuat oleh pemakaian ini
            $transaksi = InventoryTransaction::where(
                'keterangan',
                $kodeTransaksi
            )->first();

            if ($transaksi) {
                // Mengembalikan stok melalui transaksi masuk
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

            // Menghapus data pemakaian
            $materialUsage->delete();
        });

        return redirect()->route('material-usages.index')
            ->with('success', 'Data pemakaian dihapus. Jika sebelumnya tercatat di persediaan, stok telah dikembalikan.');
    }
}
