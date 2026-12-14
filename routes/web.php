<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('beranda', [
        'pengumuman' => \App\Models\Pengumuman::latest()->take(3)->get(),
        'prestasi'   => \App\Models\Prestasi::with(['user', 'tingkat', 'kategori'])
            ->where('status', 'disetujui')
            ->orderByDesc('tanggal_lomba')
            ->paginate(9),
    ]);
})->name('beranda');

Route::get('/dashboard', function () {
     return match (auth()->user()->role) {
        'admin'   => redirect()->route('admin.dashboard'),
        'pembina' => redirect()->route('pembina.dashboard'),
        'kaprodi' => redirect()->route('kaprodi.dashboard'),
        default   => redirect()->route('mahasiswa.dashboard'),
    };
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
     Route::get('/dashboard', fn () => view('admin.dashboard', [
        'totalPengguna'   => \App\Models\User::count(),
        'totalKategori'   => \App\Models\KategoriPrestasi::count(),
        'totalTingkat'    => \App\Models\TingkatKejuaraan::count(),
        'totalPengumuman' => \App\Models\Pengumuman::count(),
    ]))->name('dashboard');

    Route::resource('kategori', \App\Http\Controllers\Admin\KategoriPrestasiController::class)
            ->except('show')
            ->parameters(['kategori' => 'kategori']);
    Route::resource('tingkat', \App\Http\Controllers\Admin\TingkatKejuaraanController::class)
            ->except('show')
            ->parameters(['tingkat' => 'tingkat']);
    Route::resource('pengumuman', \App\Http\Controllers\Admin\PengumumanController::class)
        ->except('show')
        ->parameters(['pengumuman' => 'pengumuman']);
    Route::resource('pengguna', \App\Http\Controllers\Admin\PenggunaController::class)
        ->except('show')
        ->parameters(['pengguna' => 'pengguna']);
    Route::resource('mahasiswa', \App\Http\Controllers\Admin\MahasiswaController::class)
        ->except('show')
        ->parameters(['mahasiswa' => 'mahasiswa']);
    Route::get('rekap', [\App\Http\Controllers\Admin\RekapController::class, 'index'])->name('rekap');
    Route::get('ekspor', [\App\Http\Controllers\Admin\RekapController::class, 'ekspor'])->name('ekspor');
        Route::get('ekspor-pdf', [\App\Http\Controllers\Admin\RekapController::class, 'pdf'])->name('ekspor.pdf');
});

Route::middleware(['auth', 'role:pembina'])->prefix('pembina')->name('pembina.')->group(function () {
       Route::get('/dashboard', function () {
        $semua = \App\Models\Prestasi::with(['user', 'tingkat'])->latest()->get();

        return view('pembina.dashboard', compact('semua'));
    })->name('dashboard');
    Route::get('verifikasi', [\App\Http\Controllers\Pembina\VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::put('verifikasi/{prestasi}', [\App\Http\Controllers\Pembina\VerifikasiController::class, 'update'])->name('verifikasi.update');
    Route::get('riwayat', [\App\Http\Controllers\Pembina\VerifikasiController::class, 'riwayat'])->name('riwayat');
});

Route::middleware(['auth', 'role:kaprodi'])->prefix('kaprodi')->name('kaprodi.')->group(function () {
        Route::get('/dashboard', function () {
        $prestasi = \App\Models\Prestasi::with(['tingkat', 'kategori'])
            ->where('status', 'disetujui')
            ->get();

        return view('kaprodi.dashboard', compact('prestasi'));
    })->name('dashboard');
    Route::get('rekap', [\App\Http\Controllers\Admin\RekapController::class, 'index'])->name('rekap');
    Route::view('ekspor', 'kaprodi.ekspor')->name('ekspor');
    Route::get('ekspor-excel', [\App\Http\Controllers\Admin\RekapController::class, 'ekspor'])->name('ekspor.csv');
    Route::get('ekspor-pdf', [\App\Http\Controllers\Admin\RekapController::class, 'pdf'])->name('ekspor.pdf');
});

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
            Route::get('/dashboard', function () {
        $prestasi = \App\Models\Prestasi::with('tingkat')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $mhs = \App\Models\Mahasiswa::where('user_id', auth()->id())->first();

        return view('mahasiswa.dashboard', compact('prestasi', 'mhs'));
    })->name('dashboard');


    Route::resource('prestasi', \App\Http\Controllers\Mahasiswa\PrestasiController::class)
        ->except('show')
        ->parameters(['prestasi' => 'prestasi']);
});
Route::get('bukti/{prestasi}', [\App\Http\Controllers\BuktiController::class, 'show'])->name('bukti.show');
Route::get('bukti/{prestasi}/qr', [\App\Http\Controllers\BuktiController::class, 'qr'])->name('bukti.qr');
require __DIR__.'/auth.php';
