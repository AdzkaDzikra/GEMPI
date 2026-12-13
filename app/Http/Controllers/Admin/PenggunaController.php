<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function index()
    {
        $items = User::orderBy('name')->paginate(10);
        return view('admin.pengguna.index', compact('items'));
    }

    public function create()
    {
        return view('admin.pengguna.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'required|in:admin,mahasiswa,pembina,kaprodi',
            'password' => 'required|string|min:8',
        ]);
        User::create($data);
        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(User $pengguna)
    {
        return view('admin.pengguna.edit', compact('pengguna'));
    }

    public function update(Request $request, User $pengguna)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'email', Rule::unique('users')->ignore($pengguna->id)],
            'role'     => 'required|in:admin,mahasiswa,pembina,kaprodi',
            'password' => 'nullable|string|min:8',
        ]);

        // Password kosong berarti tidak diganti
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Admin tidak boleh mengubah peran akunnya sendiri
        if ($pengguna->id === auth()->id()) {
            unset($data['role']);
        }

        $pengguna->update($data);
        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna diubah.');
    }

    public function destroy(User $pengguna)
    {
        // Admin tidak boleh menghapus akunnya sendiri
        if ($pengguna->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $pengguna->delete();
        return redirect()->route('admin.pengguna.index')->with('success', 'Pengguna dihapus.');
    }
}