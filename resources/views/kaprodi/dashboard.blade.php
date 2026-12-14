<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Dashboard Ketua Program Studi</h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto px-4 space-y-6">

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach ([
                ['Total Prestasi Terverifikasi', $prestasi->count()],
                ['Tingkat Lokal', $prestasi->where('tingkat.nama', 'Lokal')->count()],
                ['Tingkat Nasional', $prestasi->where('tingkat.nama', 'Nasional')->count()],
                ['Tingkat Internasional', $prestasi->where('tingkat.nama', 'Internasional')->count()],
            ] as [$label, $angka])
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <div class="text-sm text-gray-500">{{ $label }}</div>
                    <div class="text-3xl font-bold text-gray-800">{{ $angka }}</div>
                </div>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach ([
                'Prestasi per Tahun' => $prestasi->countBy(fn ($p) => substr($p->tanggal_lomba, 0, 4))->sortKeys(),
                'Prestasi per Kategori' => $prestasi->countBy(fn ($p) => $p->kategori->nama),
            ] as $judul => $grafik)
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-4">{{ $judul }}</h3>

                    @forelse ($grafik as $nama => $jumlah)
                        <div class="mb-3">
                            <div class="flex justify-between text-sm text-gray-600">
                                <span>{{ $nama }}</span>
                                <span>{{ $jumlah }}</span>
                            </div>
                            <div class="bg-gray-100 rounded h-3">
                                <div class="bg-indigo-500 rounded h-3" style="width: {{ $jumlah / $grafik->max() * 100 }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-gray-400 py-8">Belum ada data.</div>
                    @endforelse
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>