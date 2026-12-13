<x-app-layout>
    <style>@media print { nav { display: none; } }</style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Rekapitulasi Prestasi</h2>
    </x-slot>

    <div class="py-8 max-w-6xl mx-auto px-4 space-y-4">
        <div class="flex flex-wrap gap-3 text-sm print:hidden">
            <a href="{{ route('admin.rekap') }}" class="underline">Semua</a>
            @foreach (['menunggu', 'disetujui', 'ditolak'] as $s)
                <a href="{{ route('admin.rekap', ['status' => $s]) }}" class="underline">{{ ucfirst($s) }}</a>
            @endforeach
            <a href="{{ route('admin.ekspor', ['status' => request('status')]) }}" class="text-indigo-600">Unduh Excel (CSV)</a>
            <button onclick="window.print()" class="text-indigo-600">Cetak / PDF</button>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-6">
            <table class="w-full text-sm text-left">
                <thead class="border-b text-gray-500">
                    <tr><th class="py-2">NIM</th><th>Nama</th><th>Lomba</th><th>Tingkat</th><th>Juara</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($items as $p)
                        <tr class="border-b">
                            <td class="py-2">{{ $nim[$p->user_id] ?? '-' }}</td>
                            <td>{{ $p->user->name }}</td>
                            <td>{{ $p->nama_lomba }}</td>
                            <td>{{ $p->tingkat->nama }}</td>
                            <td>{{ $p->juara }}</td>
                            <td>{{ ucfirst($p->status) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-gray-400">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>