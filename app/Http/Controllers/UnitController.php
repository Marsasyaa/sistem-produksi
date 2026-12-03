<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Unit;

class UnitController extends Controller
{
    // Menampilkan semua satuan
    public function index()
    {
        $units = Unit::all();

        return view('units.index', compact('units'));
    }

    // Form tambah satuan
    public function create()
    {
        return view('units.create');
    }

    // Menyimpan satuan
    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|max:255',
            'simbol' => 'required|max:20',
        ]);

        Unit::create([
            'nama_satuan' => $request->nama_satuan,
            'simbol' => $request->simbol,
        ]);

        return redirect()->route('units.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    // Form edit satuan
    public function edit($id)
    {
        $unit = Unit::findOrFail($id);

        return view('units.edit', compact('unit'));
    }

    // Memperbarui satuan
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_satuan' => 'required|max:255',
            'simbol' => 'required|max:20',
        ]);

        $unit = Unit::findOrFail($id);

        $unit->update([
            'nama_satuan' => $request->nama_satuan,
            'simbol' => $request->simbol,
        ]);

        return redirect()->route('units.index')
            ->with('success', 'Satuan berhasil diperbarui.');
    }

    // Menghapus satuan
    public function destroy($id)
    {
        $unit = Unit::findOrFail($id);
        $unit->delete();

        return redirect()->route('units.index')
            ->with('success', 'Satuan berhasil dihapus.');
    }
}
