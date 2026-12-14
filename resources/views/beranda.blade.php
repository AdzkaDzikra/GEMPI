<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GEMPI - Galeri Prestasi Mahasiswa</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow-sm">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <span class="font-bold text-xl text-indigo-600">GEMPI</span>
            @auth
                <a href="{{ route('dashboard') }}" class="text-sm text-indigo-600">Dashboard</a>
            @else
                <div class="text-sm space-x-4">
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md">Daftar</a>
                </div>
            @endauth
        </div>
    </nav>

    <header class="bg-indigo-600 text-white text-center py-16 px-4">
        <h1 class="text-3xl font-bold">Galeri Prestasi Mahasiswa</h1>
        <p class="mt-2 text-indigo-100">Prestasi yang sudah diverifikasi oleh program studi</p>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-10 space-y-10">
        <section>
            <h2 class="text-xl font-semibold mb-4">Pengumuman</h2>
            @forelse ($pengumuman as $p)
                <div class="bg-white rounded-lg shadow-sm p-5 mb-3">
                    <h3 class="font-semibold">{{ $p->judul }}</h3>
                    <p class="text-sm text-gray-600 whitespace-pre-line">{{ $p->isi }}</p>
                </div>
            @empty
                <p class="text-gray-400">Belum ada pengumuman.</p>
            @endforelse
        </section>

        <section>
            <h2 class="text-xl font-semibold mb-4">Prestasi Terbaru</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @forelse ($prestasi as $item)
                    <div class="bg-white rounded-lg shadow-sm p-5">
                        <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">{{ $item->tingkat->nama }}</span>
                        <h3 class="font-semibold mt-3">{{ $item->juara }} - {{ $item->nama_lomba }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $item->user->name }}</p>
                        <p class="text-xs text-gray-400 mt-2">
                            <a href="{{ route('bukti.show', $item) }}" class="text-sm text-indigo-600">Lihat QR Verifikasi</a>  
                            {{ $item->kategori->nama }} · {{ \Carbon\Carbon::parse($item->tanggal_lomba)->format('d-m-Y') }}
                        </p>
                    </div>
                @empty
                    <p class="text-gray-400">Belum ada prestasi terverifikasi.</p>
                @endforelse
            </div>
            <div class="mt-6">{{ $prestasi->links() }}</div>
        </section>
    </main>
</body>
</html>