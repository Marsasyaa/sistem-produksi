<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\Product;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    public function index()
    {
        $workOrders = WorkOrder::with('product')->get();

        return view('work_orders.index', compact('workOrders'));
    }

    public function create()
    {
        $products = Product::all();

        return view('work_orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_wo' => 'required|unique:work_orders,nomor_wo',
            'product_id' => 'required|exists:products,id',
            'target_produksi' => 'required|numeric|min:1',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        WorkOrder::create([
            'nomor_wo' => $request->nomor_wo,
            'product_id' => $request->product_id,
            'target_produksi' => $request->target_produksi,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => 'menunggu',
        ]);

        return redirect()->route('work-orders.index')
            ->with('success', 'Perintah kerja berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $workOrder = WorkOrder::findOrFail($id);
        $products = Product::all();

        return view('work_orders.edit', compact('workOrder', 'products'));
    }

    public function update(Request $request, $id)
    {
        $workOrder = WorkOrder::findOrFail($id);

        $request->validate([
            'nomor_wo' => 'required|unique:work_orders,nomor_wo,' . $id,
            'product_id' => 'required|exists:products,id',
            'target_produksi' => 'required|numeric|min:1',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $workOrder->update($request->only([
            'nomor_wo',
            'product_id',
            'target_produksi',
            'tanggal_mulai',
            'tanggal_selesai',
        ]));

        return redirect()->route('work-orders.index')
            ->with('success', 'Perintah kerja berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $workOrder = WorkOrder::findOrFail($id);
        $workOrder->delete();

        return redirect()->route('work-orders.index')
            ->with('success', 'Perintah kerja berhasil dihapus.');
    }

    // Menyetujui Work Order
    public function approve($id)
    {
        $workOrder = WorkOrder::findOrFail($id);

        if ($workOrder->status !== 'menunggu') {
            return redirect()->route('work-orders.index')
                ->with('error', 'Work Order sudah diproses.');
        }

        $workOrder->update([
            'status' => 'disetujui',
        ]);

        return redirect()->route('work-orders.index')
            ->with('success', 'Work Order berhasil disetujui.');
    }

    // Menolak Work Order
    public function reject($id)
    {
        $workOrder = WorkOrder::findOrFail($id);

        if ($workOrder->status !== 'menunggu') {
            return redirect()->route('work-orders.index')
                ->with('error', 'Work Order sudah diproses.');
        }

        $workOrder->update([
            'status' => 'ditolak',
        ]);

        return redirect()->route('work-orders.index')
            ->with('success', 'Work Order berhasil ditolak.');
    }
}
