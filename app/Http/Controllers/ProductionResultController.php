<?php

namespace App\Http\Controllers;

use App\Models\ProductionResult;
use App\Models\WorkOrder;
use Illuminate\Http\Request;

class ProductionResultController extends Controller
{
    public function index()
    {
        $productionResults = ProductionResult::with('workOrder.product')->get();

        return view('production_results.index', compact('productionResults'));
    }

    public function create()
    {
        $workOrders = WorkOrder::where('status', 'disetujui')
            ->orWhere('status', 'diproses')
            ->get();

        return view('production_results.create', compact('workOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'work_order_id' => 'required|exists:work_orders,id',
            'jumlah_produksi' => 'required|numeric|min:0',
            'jumlah_reject' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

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
        $productionResult = ProductionResult::findOrFail($id);

        if ($productionResult->status !== 'menunggu') {
            return redirect()->route('production-results.index')
                ->with('error', 'Hasil produksi sudah diproses.');
        }

        $productionResult->update([
            'status' => 'disetujui',
        ]);

        return redirect()->route('production-results.index')
            ->with('success', 'Hasil produksi berhasil disetujui.');
    }

    public function reject($id)
    {
        $productionResult = ProductionResult::findOrFail($id);

        if ($productionResult->status !== 'menunggu') {
            return redirect()->route('production-results.index')
                ->with('error', 'Hasil produksi sudah diproses.');
        }

        $productionResult->update([
            'status' => 'ditolak',
        ]);

        return redirect()->route('production-results.index')
            ->with('success', 'Hasil produksi berhasil ditolak.');
    }

    public function destroy($id)
    {
        $productionResult = ProductionResult::findOrFail($id);
        $productionResult->delete();

        return redirect()->route('production-results.index')
            ->with('success', 'Data hasil produksi berhasil dihapus.');
    }
}
