<x-app-layout>
    <style>@media print { nav { display: none; } }</style>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Rekapitulasi Prestasi</h2>
    </x-slot>

    @php
        $r   = auth()->user()->role;
        $csv = $r === 'kaprodi' ? 'kaprodi.ekspor.csv' : 'admin.ekspor';
        $pdf = $r === 'kaprodi' ? 'kaprodi.ekspor.pdf' : 'admin.ekspor.pdf';
    @endphp

    <div class="py-8 max-w-6xl mx-auto px-4 space-y-4">

        <form method="GET" action="{{ route($r . '.rekap') }}" class="flex flex-wrap items-end gap-3 text-sm print:hidden">
            <div>
                <label class="block text-gray-500 mb-1">Status</label>
                <select name="status" class="border-gray-300 rounded-md text-sm">
                    <option value="">Semua</option>
                    @foreach (['menunggu', 'disetujui', 'ditolak'] as $s)
                        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-500 mb-1">Tingkat</label>
                <select name="tingkat" class="border-gray-300 rounded-md text-sm">
                    <option value="">Semua</option>
                    @foreach ($daftarTingkat as $t)
                        <option value="{{ $t->id }}" @selected(request('tingkat') == $t->id)>{{ $t->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-gray-500 mb-1">Urutkan</label>
                <select name="urut" class="border-gray-300 rounded-md text-sm">
                    <option value="">Terbaru</option>
                    <option value="tingkat" @selected(request('urut') === 'tingkat')>Tingkat tertinggi</option>
                </select>
            </div>

            <button class="bg-indigo-600 text-white px-4 py-2 rounded-md">Terapkan</button>
            <a href="{{ route($r . '.rekap') }}" class="text-gray-600 underline py-2">Reset</a>
        </form>

        <div class="flex flex-wrap gap-4 text-sm print:hidden">
            <a href="{{ route($csv, request()->query()) }}" class="text-indigo-600">Unduh Excel (CSV)</a>
            <a href="{{ route($pdf, request()->query()) }}" class="text-indigo-600">Unduh PDF</a>
            <button onclick="window.print()" class="text-indigo-600">Cetak</button>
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