<?php

namespace App\Http\Controllers\Pembina;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    // Laporan yang belum diperiksa
    public function index()
    {
        $items = Prestasi::with(['user', 'kategori', 'tingkat'])
            ->where('status', 'menunggu')
            ->oldest()
            ->paginate(10);

        return view('pembina.verifikasi', compact('items'));
    }

    // Simpan keputusan pembina
    public function update(Request $request, Prestasi $prestasi)
    {
        abort_if($prestasi->status !== 'menunggu', 403);

        $data = $request->validate([
            'status'  => 'required|in:disetujui,ditolak',
            'catatan' => 'required_if:status,ditolak|nullable|string|max:500',
        ], [
            'catatan.required_if' => 'Isi catatan alasan penolakan.',
        ]);

        $prestasi->update($data);

        return back()->with('success', 'Laporan ' . $data['status'] . '.');
    }

    // Laporan yang sudah diperiksa
    public function riwayat()
    {
        $items = Prestasi::with(['user', 'tingkat'])
            ->where('status', '!=', 'menunggu')
            ->latest('updated_at')
            ->paginate(10);

        return view('pembina.riwayat', compact('items'));
    }
}