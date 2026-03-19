<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cabang;

class CabangController extends Controller
{
    public function index()
    {
        $cabangs = Cabang::latest()->get();
        return view('cabang.index', compact('cabangs'));
    }

    public function create()
    {
        return view('cabang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_cabang' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:20'
        ]);

        Cabang::create($validated);

        return redirect()->route('cabang.index')
            ->with('success', 'Data cabang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $cabang = Cabang::findOrFail($id);
        return view('cabang.edit', compact('cabang'));
    }

    public function update(Request $request, $id)
    {
        $cabang = Cabang::findOrFail($id);

        $validated = $request->validate([
            'nama_cabang' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:20'
        ]);

        $cabang->update($validated);

        return redirect()->route('cabang.index')
            ->with('success', 'Data cabang berhasil diperbarui');
    }

    public function destroy($id)
    {
        $cabang = Cabang::findOrFail($id);
        $cabang->delete();

        return redirect()->route('cabang.index')
            ->with('success', 'Data cabang berhasil dihapus');
    }
}