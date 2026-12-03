<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RawMaterial;
use App\Models\Category;
use App\Models\Unit;

class RawMaterialController extends Controller
{
    public function index()
    {
        $rawMaterials = RawMaterial::with(['category', 'unit'])->get();

        return view('raw_materials.index', compact('rawMaterials'));
    }

    public function create()
    {
        $categories = Category::all();
        $units = Unit::all();

        return view('raw_materials.create', compact('categories', 'units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_bahan' => 'required|unique:raw_materials,kode_bahan|max:255',
            'nama_bahan' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'harga' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
        ]);

        RawMaterial::create($request->only([
            'kode_bahan',
            'nama_bahan',
            'category_id',
            'unit_id',
            'harga',
            'stok_minimum',
        ]));

        return redirect()->route('raw-materials.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $rawMaterial = RawMaterial::findOrFail($id);
        $categories = Category::all();
        $units = Unit::all();

        return view('raw_materials.edit', compact('rawMaterial', 'categories', 'units'));
    }

    public function update(Request $request, $id)
    {
        $rawMaterial = RawMaterial::findOrFail($id);

        $request->validate([
            'kode_bahan' => 'required|max:255|unique:raw_materials,kode_bahan,' . $id,
            'nama_bahan' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'unit_id' => 'required|exists:units,id',
            'harga' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
        ]);

        $rawMaterial->update($request->only([
            'kode_bahan',
            'nama_bahan',
            'category_id',
            'unit_id',
            'harga',
            'stok_minimum',
        ]));

        return redirect()->route('raw-materials.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $rawMaterial = RawMaterial::findOrFail($id);
        $rawMaterial->delete();

        return redirect()->route('raw-materials.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }
}

