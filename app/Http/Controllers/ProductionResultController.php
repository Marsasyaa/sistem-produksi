<?php

namespace App\Http\Controllers;

use App\Models\ProductionResult;
use App\Models\WorkOrder;
use App\Models\Product;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductionResultController extends Controller
{
    public function index()
    {
        $productionResults = ProductionResult::with('workOrder.product')
            ->latest()
            ->get();

        return view('production_results.index', compact('productionResults'));
    }

    public function create()
    {
        $workOrders = WorkOrder::whereIn('status', [
            'disetujui',
            'diproses'
        ])->get();

        return view('production_results.create', compact('workOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'work_order_id' => 'required|exists:work_orders,id',
            'jumlah_produksi' => 'required|numeric|gt:0',
            'jumlah_reject' => 'required|numeric|min:0|lte:jumlah_produksi',
            'catatan' => 'nullable|string',
        ]);

        $workOrder = WorkOrder::findOrFail($request->work_order_id);

        if (!in_array($workOrder->status, ['disetujui', 'diproses'])) {
            throw ValidationException::withMessages([
                'work_order_id' => 'Work Order tidak dapat menerima hasil produksi.'
            ]);
        }

        ProductionResult::create([
            'work_order_id' => $request->work_order_id,
            'jumlah_produksi' => $request->jumlah_produksi,
            'jumlah_reject' => $request->jumlah_reject,
            'catatan' => $request->catatan,
            'status' => 'menunggu',
        ]);

        return redirect()->route('production-results.index')
            ->with('success', 'Hasil produksi berhasil ditambahkan.');
    }

    public function approve($id)
    {
        DB::transaction(function () use ($id) {

            $productionResult = ProductionResult::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($productionResult->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Hasil produksi sudah diproses.'
                ]);
            }

            $workOrder = WorkOrder::findOrFail(
                $productionResult->work_order_id
            );

            if (!in_array($workOrder->status, ['disetujui', 'diproses'])) {
                throw ValidationException::withMessages([
                    'status' => 'Work Order tidak dapat diproses.'
                ]);
            }

            $product = Product::where('id', $workOrder->product_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Menghitung jumlah produk yang layak masuk stok
            $jumlahBaik = $productionResult->jumlah_produksi
                - $productionResult->jumlah_reject;

            // Mengubah status menjadi disetujui
            $productionResult->update([
                'status' => 'disetujui',
            ]);

            // Menambahkan produk baik ke persediaan
            if ($jumlahBaik > 0) {
                InventoryTransaction::create([
                    'raw_material_id' => null,
                    'product_id' => $product->id,
                    'jenis_transaksi' => 'masuk',
                    'jumlah' => $jumlahBaik,
                    'tanggal_transaksi' => now()->toDateString(),
                    'keterangan' => 'Hasil produksi disetujui (HASIL_PRODUKSI_ID:'
                        . $productionResult->id . ') - WO: '
                        . $workOrder->nomor_wo,
                ]);
            }
        });

        return redirect()->route('production-results.index')
            ->with('success', 'Hasil produksi disetujui dan stok produk jadi otomatis bertambah.');
    }

    public function reject($id)
    {
        DB::transaction(function () use ($id) {

            $productionResult = ProductionResult::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($productionResult->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Hasil produksi sudah diproses.'
                ]);
            }

            $productionResult->update([
                'status' => 'ditolak',
            ]);
        });

        return redirect()->route('production-results.index')
            ->with('success', 'Hasil produksi berhasil ditolak. Stok tidak berubah.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {

            $productionResult = ProductionResult::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $workOrder = WorkOrder::findOrFail(
                $productionResult->work_order_id
            );

            $kodeTransaksi = 'Hasil produksi disetujui (HASIL_PRODUKSI_ID:'
                . $productionResult->id . ') - WO: '
                . $workOrder->nomor_wo;

            // Mencari transaksi masuk milik hasil produksi ini
            $transaksi = InventoryTransaction::where(
                'product_id',
                $workOrder->product_id
            )->where(
                'jenis_transaksi',
                'masuk'
            )->where(
                'keterangan',
                $kodeTransaksi
            )->first();

            if ($transaksi) {

                $product = Product::where(
                    'id',
                    $workOrder->product_id
                )->lockForUpdate()->firstOrFail();

                // Menghitung stok produk jadi saat ini
                $masuk = InventoryTransaction::where(
                    'product_id',
                    $product->id
                )->where('jenis_transaksi', 'masuk')->sum('jumlah');

                $keluar = InventoryTransaction::where(
                    'product_id',
                    $product->id
                )->where('jenis_transaksi', 'keluar')->sum('jumlah');

                $stokTersedia = $masuk - $keluar;

                // Tidak boleh menghapus jika produk sudah terpakai
                if ($transaksi->jumlah > $stokTersedia) {
                    throw ValidationException::withMessages([
                        'stok' => 'Data tidak dapat dihapus karena stok produk sudah terpakai.'
                    ]);
                }

                // Membuat transaksi pembalik
                InventoryTransaction::create([
                    'raw_material_id' => null,
                    'product_id' => $product->id,
                    'jenis_transaksi' => 'keluar',
                    'jumlah' => $transaksi->jumlah,
                    'tanggal_transaksi' => now()->toDateString(),
                    'keterangan' => 'Pembatalan hasil produksi (HASIL_PRODUKSI_ID:'
                        . $productionResult->id . ')',
                ]);
            }

            // Menghapus data hasil produksi tanpa menghapus riwayat transaksi
            $productionResult->delete();
        });

        return redirect()->route('production-results.index')
            ->with('success', 'Data hasil produksi berhasil dihapus dan stok disesuaikan.');
    }
}
