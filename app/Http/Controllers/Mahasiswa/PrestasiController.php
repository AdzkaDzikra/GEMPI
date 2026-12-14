<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\KategoriPrestasi;
use App\Models\Prestasi;
use App\Models\TingkatKejuaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PrestasiController extends Controller
{
    public function index()
    {
        $items = Prestasi::with(['kategori', 'tingkat'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('mahasiswa.prestasi.index', compact('items'));
    }

    public function create()
    {
        return view('mahasiswa.prestasi.create', $this->pilihan());
    }

    public function store(Request $request)
    {
        $data = $this->cek($request, true);
        $data['user_id'] = auth()->id();
        $data['bukti'] = $request->file('bukti')->store('bukti', 'public');

        Prestasi::create($data);

        return redirect()->route('mahasiswa.prestasi.index')->with('success', 'Prestasi berhasil dilaporkan.');
    }

    public function edit(Prestasi $prestasi)
    {
        $this->bolehDiubah($prestasi);

        return view('mahasiswa.prestasi.edit', $this->pilihan() + compact('prestasi'));
    }

    public function update(Request $request, Prestasi $prestasi)
    {
        $this->bolehDiubah($prestasi);
        $data = $this->cek($request, false);

        // Ganti file hanya kalau ada unggahan baru
        if ($request->hasFile('bukti')) {
            Storage::disk('public')->delete($prestasi->bukti);
            $data['bukti'] = $request->file('bukti')->store('bukti', 'public');
        }

        // Data yang diubah harus diperiksa ulang
        $data['status'] = 'menunggu';
        $data['catatan'] = null;
        $prestasi->update($data);

        return redirect()->route('mahasiswa.prestasi.index')->with('success', 'Laporan diubah.');
    }

    public function destroy(Prestasi $prestasi)
    {
        $this->bolehDiubah($prestasi);
        Storage::disk('public')->delete($prestasi->bukti);
        $prestasi->delete();

        return redirect()->route('mahasiswa.prestasi.index')->with('success', 'Laporan dihapus.');
    }

    // Hanya milik sendiri dan belum disetujui
    private function bolehDiubah(Prestasi $prestasi): void
    {
        abort_if($prestasi->user_id != auth()->id() || $prestasi->status === 'disetujui', 403);
    }

    private function pilihan(): array
    {
        return [
            'kategori' => KategoriPrestasi::orderBy('nama')->get(),
            'tingkat'  => TingkatKejuaraan::orderBy('poin')->get(),
        ];
    }

    private function cek(Request $request, bool $baru): array
    {
        return $request->validate([
            'kategori_prestasi_id' => 'required|exists:kategori_prestasis,id',
            'tingkat_kejuaraan_id' => 'required|exists:tingkat_kejuaraans,id',
            'nama_lomba'           => 'required|string|max:150',
            'penyelenggara'        => 'required|string|max:150',
            'tanggal_lomba'        => ['bail', 'required', 'regex:/^\d{4}-\d{2}-\d{2}$/', 'date', 'after_or_equal:1900-01-01', 'before_or_equal:today'],
            'juara'                => 'required|string|max:50',
            'pembimbing'           => 'nullable|string|max:100',
            'bukti'                => ($baru ? 'required' : 'nullable') . '|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);
    }
}