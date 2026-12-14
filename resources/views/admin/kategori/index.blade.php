<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kategori Prestasi</h2>
            <a href="{{ route('admin.kategori.create') }}"
               class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">+ Tambah Kategori</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if (session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded-md text-sm">{{ session('error') }}</div>
        @endif
            @if (session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-3 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="w-full text-sm text-left">
                    <thead class="text-gray-500 border-b">
                        <tr>
                            <th class="py-2 w-16">No</th>
                            <th>Nama Kategori</th>
                            <th class="w-48">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $item)
                            <tr class="border-b">
                                <td class="py-3">{{ $items->firstItem() + $loop->index }}</td>
                                <td>{{ $item->nama }}</td>
                                <td class="space-x-3">
                                    <a href="{{ route('admin.kategori.edit', $item) }}"
                                       class="text-indigo-600">Ubah</a>
                                    <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Hapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-gray-400">
                                    Belum ada kategori.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">{{ $items->links() }}</div>
            </div>

        </div>
    </div>
</x-app-layout>