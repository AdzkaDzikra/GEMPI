<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TingkatKejuaraan;
use Illuminate\Http\Request;

class TingkatKejuaraanController extends Controller
{
    public function index()
    {
        $items = TingkatKejuaraan::orderBy('poin')->paginate(10);
        return view('admin.tingkat.index', compact('items'));
    }

    public function create()
    {
        return view('admin.tingkat.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:tingkat_kejuaraans,nama',
            'poin' => 'required|integer|min:0|max:1000',
        ]);
        TingkatKejuaraan::create($data);
        return redirect()->route('admin.tingkat.index')->with('success', 'Tingkat ditambahkan.');
    }

    public function edit(TingkatKejuaraan $tingkat)
    {
        return view('admin.tingkat.edit', compact('tingkat'));
    }

    public function update(Request $request, TingkatKejuaraan $tingkat)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:tingkat_kejuaraans,nama,' . $tingkat->id,
            'poin' => 'required|integer|min:0|max:1000',
        ]);
        $tingkat->update($data);
        return redirect()->route('admin.tingkat.index')->with('success', 'Tingkat diubah.');
    }

    public function destroy(TingkatKejuaraan $tingkat)
    {
        if (\App\Models\Prestasi::where('tingkat_kejuaraan_id', $tingkat->id)->exists()) {
        return back()->with('error', 'Tingkat sudah dipakai, tidak bisa dihapus.');
        }
        $tingkat->delete();
        return redirect()->route('admin.tingkat.index')->with('success', 'Tingkat dihapus.');
    }
}