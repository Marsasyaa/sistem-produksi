<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Unit;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('unit')->get();

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $units = Unit::all();

        return view('products.create', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => 'required|unique:products,kode_produk|max:255',
            'nama_produk' => 'required|max:255',
            'unit_id' => 'required|exists:units,id',
            'deskripsi' => 'nullable',
        ]);

        Product::create($request->only([
            'kode_produk',
            'nama_produk',
            'unit_id',
            'deskripsi',
        ]));

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $units = Unit::all();

        return view('products.edit', compact('product', 'units'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'kode_produk' => 'required|max:255|unique:products,kode_produk,' . $id,
            'nama_produk' => 'required|max:255',
            'unit_id' => 'required|exists:units,id',
            'deskripsi' => 'nullable',
        ]);

        $product->update($request->only([
            'kode_produk',
            'nama_produk',
            'unit_id',
            'deskripsi',
        ]));

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
