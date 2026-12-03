<?php

namespace App\Http\Controllers;

use App\Models\Bom;
use App\Models\Product;
use App\Models\RawMaterial;
use Illuminate\Http\Request;

class BomController extends Controller
{
    public function index()
    {
        $boms = Bom::with(['product', 'rawMaterial'])->get();

        return view('boms.index', compact('boms'));
    }

    public function create()
    {
        $products = Product::all();
        $rawMaterials = RawMaterial::all();

        return view('boms.create', compact('products', 'rawMaterials'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'raw_material_id' => 'required|exists:raw_materials,id',
            'jumlah_kebutuhan' => 'required|numeric|min:0.01',
        ]);

        Bom::create($request->only([
            'product_id',
            'raw_material_id',
            'jumlah_kebutuhan',
        ]));

        return redirect()->route('boms.index')
            ->with('success', 'Data BOM berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $bom = Bom::findOrFail($id);
        $products = Product::all();
        $rawMaterials = RawMaterial::all();

        return view('boms.edit', compact('bom', 'products', 'rawMaterials'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'raw_material_id' => 'required|exists:raw_materials,id',
            'jumlah_kebutuhan' => 'required|numeric|min:0.01',
        ]);

        $bom = Bom::findOrFail($id);

        $bom->update($request->only([
            'product_id',
            'raw_material_id',
            'jumlah_kebutuhan',
        ]));

        return redirect()->route('boms.index')
            ->with('success', 'Data BOM berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $bom = Bom::findOrFail($id);
        $bom->delete();

        return redirect()->route('boms.index')
            ->with('success', 'Data BOM berhasil dihapus.');
    }
}