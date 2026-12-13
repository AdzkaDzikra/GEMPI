<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Pengumuman</h2>
            <a href="{{ route('admin.pengumuman.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">+ Tambah</a>
        </div>
    </x-slot>

    <div class="py-12 max-w-4xl mx-auto px-4 space-y-4">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded-md text-sm">{{ session('success') }}</div>
        @endif

        @forelse ($items as $item)
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="font-semibold">{{ $item->judul }}</h3>
                <p class="text-sm text-gray-600 mt-1 whitespace-pre-line">{{ $item->isi }}</p>
                <div class="mt-3 text-sm space-x-3">
                    <a href="{{ route('admin.pengumuman.edit', $item) }}" class="text-indigo-600">Ubah</a>
                    <form action="{{ route('admin.pengumuman.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg p-6 text-center text-gray-400">Belum ada pengumuman.</div>
        @endforelse

        {{ $items->links() }}
    </div>
</x-app-layout>