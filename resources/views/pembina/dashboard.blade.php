<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Dashboard Pembina Mahasiswa</h2>
    </x-slot>

    <div class="py-12 max-w-7xl mx-auto px-4 space-y-6">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ([
                ['Menunggu Verifikasi', $semua->where('status', 'menunggu')->count()],
                ['Sudah Disetujui', $semua->where('status', 'disetujui')->count()],
                ['Sudah Ditolak', $semua->where('status', 'ditolak')->count()],
            ] as [$label, $angka])
                <div class="bg-white shadow-sm rounded-lg p-5">
                    <div class="text-sm text-gray-500">{{ $label }}</div>
                    <div class="text-3xl font-bold text-gray-800">{{ $angka }}</div>
                </div>
            @endforeach
        </div>

        <div class="bg-white shadow-sm rounded-lg p-6">
            <h3 class="font-semibold text-gray-800 mb-4">Laporan Masuk yang Perlu Diverifikasi</h3>
            <table class="w-full text-sm text-left">
                <thead class="text-gray-500 border-b">
                    <tr><th class="py-2">Mahasiswa</th><th>Nama Lomba</th><th>Tingkat</th><th>Tanggal</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($semua->where('status', 'menunggu') as $p)
                        <tr class="border-b">
                            <td class="py-3">{{ $p->user->name }}</td>
                            <td>{{ $p->nama_lomba }}</td>
                            <td>{{ $p->tingkat->nama }}</td>
                            <td>{{ $p->tanggal_lomba }}</td>
                            <td><a href="{{ route('pembina.verifikasi.index') }}" class="text-indigo-600">Periksa</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-gray-400">Tidak ada laporan yang menunggu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>