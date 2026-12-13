<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Ketua Program Studi</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ([['Total Prestasi Terverifikasi', 0], ['Tingkat Lokal', 0], ['Tingkat Nasional', 0], ['Tingkat Internasional', 0]] as [$label, $angka])
                    <div class="bg-white shadow-sm sm:rounded-lg p-5">
                        <div class="text-sm text-gray-500">{{ $label }}</div>
                        <div class="text-3xl font-bold text-gray-800">{{ $angka }}</div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-2">Prestasi per Tahun</h3>
                    <div class="h-40 flex items-center justify-center text-gray-400">Grafik akan tampil di sini</div>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="font-semibold text-gray-800 mb-2">Prestasi per Jenis</h3>
                    <div class="h-40 flex items-center justify-center text-gray-400">Grafik akan tampil di sini</div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 flex items-center justify-between">
                <div class="text-gray-800">Rekapitulasi untuk laporan akreditasi</div>
                <div class="space-x-2">
                    <a href="#" class="border px-4 py-2 rounded-md text-sm">Lihat Rekap</a>
                    <a href="#" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">Ekspor</a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>