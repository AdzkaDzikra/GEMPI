<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Riwayat Verifikasi</h2>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <table class="w-full text-sm text-left">
                <thead class="border-b text-gray-500">
                    <tr><th class="py-2">Mahasiswa</th><th>Lomba</th><th>Tingkat</th><th>Status</th><th>Catatan</th><th>Bukti</th></tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="border-b">
                            <td class="py-3">{{ $item->user->name }}</td>
                            <td>{{ $item->nama_lomba }}</td>
                            <td>{{ $item->tingkat->nama }}</td>
                            <td class="{{ $item->status === 'disetujui' ? 'text-green-700' : 'text-red-700' }}">{{ ucfirst($item->status) }}</td>
                            <td>{{ $item->catatan ?? '-' }}</td>
                            <td><a href="{{ asset('storage/' . $item->bukti) }}" target="_blank" class="underline">Lihat</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-gray-400">Belum ada laporan yang diperiksa.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $items->links() }}</div>
        </div>
    </div>
</x-app-layout>