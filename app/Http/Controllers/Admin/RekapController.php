<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Prestasi;
use App\Models\TingkatKejuaraan;
use Illuminate\Http\Request;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.rekap', [
            'items'         => $this->data($request),
            'nim'           => Mahasiswa::pluck('nim', 'user_id'),
            'daftarTingkat' => TingkatKejuaraan::orderBy('poin')->get(),
        ]);
    }

    public function ekspor(Request $request)
    {
        $items = $this->data($request);
        $nim = Mahasiswa::pluck('nim', 'user_id');

        return response()->streamDownload(function () use ($items, $nim) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, ['NIM', 'Nama', 'Lomba', 'Tingkat', 'Juara', 'Tanggal', 'Status'], ',', '"', '');

            foreach ($items as $p) {
                $baris = [$nim[$p->user_id] ?? '-', $p->user->name, $p->nama_lomba, $p->tingkat->nama, $p->juara, $p->tanggal_lomba, $p->status];

                // Cegah isian dibaca sebagai rumus oleh Excel
                $baris = array_map(fn ($v) => preg_match('/^[=+\-@]/', $v) && $v !== '-' ? "'" . $v : $v, $baris);

                fputcsv($file, $baris, ',', '"', '');
            }

            fclose($file);
        }, 'rekap-prestasi.csv');
    }

    public function pdf(Request $request)
    {
        return \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.rekap-pdf', [
            'items' => $this->data($request),
            'nim'   => Mahasiswa::pluck('nim', 'user_id'),
        ])->setPaper('a4', 'landscape')->download('rekap-prestasi.pdf');
    }

    private function data(Request $request)
    {
        $query = Prestasi::with(['user', 'tingkat'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->when($request->tingkat, fn ($q, $t) => $q->where('tingkat_kejuaraan_id', $t));

        // Tingkat tertinggi (poin terbesar) di atas
        if ($request->urut === 'tingkat') {
            $query->join('tingkat_kejuaraans', 'tingkat_kejuaraans.id', '=', 'prestasis.tingkat_kejuaraan_id')
                ->orderByDesc('tingkat_kejuaraans.poin')
                ->select('prestasis.*');
        }

        return $query->latest('prestasis.created_at')->get();
    }
}