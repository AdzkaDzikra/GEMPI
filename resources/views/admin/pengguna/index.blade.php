<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Pengguna</h2>
            <a href="{{ route('admin.pengguna.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">+ Tambah Pengguna</a>
        </div>
    </x-slot>

    <div class="py-12 max-w-5xl mx-auto px-4 space-y-4">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded-md text-sm">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 text-red-800 p-3 rounded-md text-sm">{{ session('error') }}</div>
        @endif

        <div class="bg-white shadow-sm rounded-lg p-6">
            <table class="w-full text-sm text-left">
                <thead class="text-gray-500 border-b">
                    <tr><th class="py-2">No</th><th>Nama</th><th>Email</th><th>Peran</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr class="border-b">
                            <td class="py-3">{{ $items->firstItem() + $loop->index }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ ucfirst($item->role) }}</td>
                            <td class="space-x-3">
                                <a href="{{ route('admin.pengguna.edit', $item) }}" class="text-indigo-600">Ubah</a>
                                @if ($item->id !== auth()->id())
                                    <form action="{{ route('admin.pengguna.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-4">{{ $items->links() }}</div>
        </div>
    </div>
</x-app-layout>