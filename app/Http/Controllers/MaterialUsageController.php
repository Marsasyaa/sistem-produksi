<?php

namespace App\Http\Controllers;

use App\Models\MaterialUsage;
use App\Models\WorkOrder;
use App\Models\RawMaterial;
use Illuminate\Http\Request;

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

        MaterialUsage::create([
            'work_order_id' => $request->work_order_id,
            'raw_material_id' => $request->raw_material_id,
            'jumlah_digunakan' => $request->jumlah_digunakan,
        ]);

        return redirect()->route('material-usages.index')
            ->with('success', 'Pemakaian bahan baku berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $materialUsage = MaterialUsage::findOrFail($id);
        $materialUsage->delete();

        return redirect()->route('material-usages.index')
            ->with('success', 'Data pemakaian bahan baku berhasil dihapus.');
    }
}
