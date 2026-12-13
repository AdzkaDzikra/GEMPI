<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $items = Pengumuman::latest()->paginate(10);
        return view('admin.pengumuman.index', compact('items'));
    }

    public function create()
    {
        return view('admin.pengumuman.create');
    }

    public function store(Request $request)
    {
        Pengumuman::create($this->cek($request));
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman ditambahkan.');
    }

    public function edit(Pengumuman $pengumuman)
    {
        return view('admin.pengumuman.edit', compact('pengumuman'));
    }

    public function update(Request $request, Pengumuman $pengumuman)
    {
        $pengumuman->update($this->cek($request));
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman diubah.');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();
        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman dihapus.');
    }

    private function cek(Request $request): array
    {
        return $request->validate([
            'judul' => 'required|string|max:150',
            'isi'   => 'required|string',
        ]);
    }
}