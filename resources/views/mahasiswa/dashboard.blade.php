<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Mahasiswa</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center justify-between bg-white shadow-sm sm:rounded-lg p-6">
                <div>
                    <div class="font-semibold text-gray-800">Halo, {{ auth()->user()->name }}</div>
                    <div class="text-sm text-gray-500">Punya prestasi baru? Laporkan beserta buktinya.</div>
                </div>
                <a href="#" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">+ Laporkan Prestasi</a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ([['Total Diajukan', 0], ['Menunggu Verifikasi', 0], ['Disetujui', 0], ['Ditolak', 0]] as [$label, $angka])
                    <div class="bg-white shadow-sm sm:rounded-lg p-5">
                        <div class="text-sm text-gray-500">{{ $label }}</div>
                        <div class="text-3xl font-bold text-gray-800">{{ $angka }}</div>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">Riwayat Prestasi Saya</h3>
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="py-2">Nama Lomba</th>
                            <th>Tingkat</th>
                            <th>Juara</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="4" class="py-6 text-center text-gray-400">Belum ada prestasi yang dilaporkan.</td></tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>