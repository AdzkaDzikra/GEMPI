<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
               @foreach ([['Total Pengguna', $totalPengguna], ['Kategori Prestasi', $totalKategori], ['Tingkat Kejuaraan', $totalTingkat], ['Pengumuman', $totalPengumuman]] as [$label, $angka])
                    <div class="bg-white shadow-sm sm:rounded-lg p-5">
                        <div class="text-sm text-gray-500">{{ $label }}</div>
                        <div class="text-3xl font-bold text-gray-800">{{ $angka }}</div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Pengelolaan Data</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                   <a href="{{ route('admin.pengguna.index') }}" class="border rounded-lg p-4 hover:bg-gray-50">Kelola Pengguna</a>
                    <a href="{{ route('admin.mahasiswa.index') }}" class="border rounded-lg p-4 hover:bg-gray-50">Kelola Data Mahasiswa</a>
                    <a href="{{ route('admin.kategori.index') }}" class="border rounded-lg p-4 hover:bg-gray-50">Kelola Kategori Prestasi</a>
                    <a href="{{ route('admin.tingkat.index') }}" class="border rounded-lg p-4 hover:bg-gray-50">Kelola Tingkat Kejuaraan</a>
                    <a href="{{ route('admin.pengumuman.index') }}" class="border rounded-lg p-4 hover:bg-gray-50">Kelola Pengumuman</a>
                    <a href="{{ route('admin.rekap') }}" class="border rounded-lg p-4 hover:bg-gray-50">Rekapitulasi Prestasi</a>
                    <a href="{{ route('admin.ekspor') }}" class="border rounded-lg p-4 hover:bg-gray-50">Ekspor Laporan (Excel)</a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>