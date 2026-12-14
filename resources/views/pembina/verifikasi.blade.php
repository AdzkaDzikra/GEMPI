<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Verifikasi Prestasi</h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4 space-y-4">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded-md text-sm">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 text-red-800 p-3 rounded-md text-sm">{{ $errors->first() }}</div>
        @endif

        @forelse ($items as $item)
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold">{{ $item->nama_lomba }}</h3>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $item->user->name }} · {{ $item->juara }} · {{ $item->tingkat->nama }} · {{ $item->kategori->nama }}
                </p>
                <p class="text-sm text-gray-600">
                    {{ $item->penyelenggara }} · {{ $item->tanggal_lomba }} · Pembimbing: {{ $item->pembimbing ?? '-' }}
                </p>
                <a href="{{ asset('storage/' . $item->bukti) }}" target="_blank" class="text-sm underline">Lihat Sertifikat</a>

                <form method="POST" action="{{ route('pembina.verifikasi.update', $item) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PUT')
                    <textarea name="catatan" rows="2" class="block w-full border-gray-300 rounded-md text-sm" placeholder="Catatan (wajib diisi jika ditolak)"></textarea>
                    <div class="flex gap-3">
                        <button name="status" value="disetujui" class="bg-green-600 text-white px-4 py-2 rounded-md text-sm">Setujui</button>
                        <button name="status" value="ditolak" class="bg-red-600 text-white px-4 py-2 rounded-md text-sm">Tolak</button>
                    </div>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-lg p-6 text-center text-gray-400">Tidak ada laporan yang menunggu.</div>
        @endforelse

        {{ $items->links() }}
    </div>
</x-app-layout>