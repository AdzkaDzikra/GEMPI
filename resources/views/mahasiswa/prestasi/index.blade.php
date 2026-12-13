<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Prestasi Saya</h2>
            <a href="{{ route('mahasiswa.prestasi.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">+ Lapor Prestasi</a>
        </div>
    </x-slot>

    <div class="py-12 max-w-5xl mx-auto px-4 space-y-4">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded-md text-sm">{{ session('success') }}</div>
        @endif

        @forelse ($items as $item)
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex justify-between">
                    <h3 class="font-semibold">{{ $item->nama_lomba }}</h3>
                    <span class="text-sm px-2 py-1 rounded-full
                        {{ $item->status === 'disetujui' ? 'bg-green-100 text-green-800' : ($item->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </div>

                <p class="text-sm text-gray-600 mt-1">
                    {{ $item->juara }} · {{ $item->tingkat->nama }} · {{ $item->kategori->nama }} · {{ $item->tanggal_lomba }}
                </p>

                @if ($item->catatan)
                    <p class="text-sm text-red-600 mt-1">Catatan pembina: {{ $item->catatan }}</p>
                @endif

                <div class="mt-3 text-sm space-x-3">
                    <a href="{{ asset('storage/' . $item->bukti) }}" target="_blank" class="text-gray-700 underline">Lihat Sertifikat</a>

                    @if ($item->status !== 'disetujui')
                        <a href="{{ route('mahasiswa.prestasi.edit', $item) }}" class="text-indigo-600">Ubah</a>
                        <form action="{{ route('mahasiswa.prestasi.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus laporan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">Hapus</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg p-6 text-center text-gray-400">Belum ada prestasi yang dilaporkan.</div>
        @endforelse

        {{ $items->links() }}
    </div>
</x-app-layout>