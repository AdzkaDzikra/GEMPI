<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use Illuminate\Support\Facades\Http;

class BuktiController extends Controller
{
    public function show(Prestasi $prestasi)
    {
        abort_unless($prestasi->status === 'disetujui', 404);

        return view('bukti', compact('prestasi'));
    }

    public function qr(Prestasi $prestasi)
    {
        abort_unless($prestasi->status === 'disetujui', 404);

        // Mengambil gambar QR dari API eksternal
        $hasil = Http::timeout(10)->get('https://api.qrserver.com/v1/create-qr-code/', [
            'size' => '200x200',
            'data' => route('bukti.show', $prestasi),
        ]);

        abort_unless($hasil->successful(), 503);

        return response($hasil->body())->header('Content-Type', 'image/png');
    }
}