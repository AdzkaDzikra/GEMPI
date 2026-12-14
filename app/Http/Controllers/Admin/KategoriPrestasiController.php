<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriPrestasi;
use Illuminate\Http\Request;

class KategoriPrestasiController extends Controller
{
    public function index()
    {
        $items = KategoriPrestasi::orderBy('nama')->paginate(10);

        return view('admin.kategori.index', compact('items'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:kategori_prestasis,nama',
        ]);

        KategoriPrestasi::create($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriPrestasi $kategori)
    {
        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriPrestasi $kategori)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:kategori_prestasis,nama,' . $kategori->id,
        ]);

        $kategori->update($data);

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diubah.');
    }

    public function destroy(KategoriPrestasi $kategori)
    {
        if (\App\Models\Prestasi::where('kategori_prestasi_id', $kategori->id)->exists()) {
        return back()->with('error', 'Kategori sudah dipakai, tidak bisa dihapus.');
        }
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}