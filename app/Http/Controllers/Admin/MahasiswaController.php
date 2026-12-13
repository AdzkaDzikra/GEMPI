<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index()
    {
        $items = Mahasiswa::with('user')->orderBy('nim')->paginate(10);
        return view('admin.mahasiswa.index', compact('items'));
    }

    public function create()
    {
        $users = $this->pilihanAkun();
        return view('admin.mahasiswa.create', compact('users'));
    }

    public function store(Request $request)
    {
        Mahasiswa::create($this->cek($request));
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data mahasiswa ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $users = $this->pilihanAkun($mahasiswa->user_id);
        return view('admin.mahasiswa.edit', compact('mahasiswa', 'users'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $mahasiswa->update($this->cek($request, $mahasiswa->id));
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data mahasiswa diubah.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('admin.mahasiswa.index')->with('success', 'Data mahasiswa dihapus.');
    }

    // Akun mahasiswa yang belum punya data NIM
    private function pilihanAkun($userId = null)
    {
        return User::where('role', 'mahasiswa')
            ->whereNotIn('id', Mahasiswa::where('user_id', '!=', $userId ?? 0)->pluck('user_id'))
            ->orderBy('name')
            ->get();
    }

    // Aturan isian untuk tambah dan ubah
    private function cek(Request $request, $id = null): array
    {
        return $request->validate([
            'user_id'  => ['required', Rule::exists('users', 'id')->where('role', 'mahasiswa'), Rule::unique('mahasiswas')->ignore($id)],
            'nim'      => ['required', 'string', 'max:20', Rule::unique('mahasiswas')->ignore($id)],
            'angkatan' => 'required|integer|min:2000|max:2100',
            'kelas'    => 'required|string|max:20',
        ]);
    }
}