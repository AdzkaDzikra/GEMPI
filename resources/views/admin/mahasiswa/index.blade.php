<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Data Mahasiswa</h2>
            <a href="{{ route('admin.mahasiswa.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm">+ Tambah Mahasiswa</a>
        </div>
    </x-slot>

    <div class="py-12 max-w-5xl mx-auto px-4 space-y-4">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded-md text-sm">{{ session('success') }}</div>
        @endif

        <div class="bg-white shadow-sm rounded-lg p-6">
            <table class="w-full text-sm text-left">
                <thead class="text-gray-500 border-b">
                    <tr><th class="py-2">NIM</th><th>Nama</th><th>Angkatan</th><th>Kelas</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr class="border-b">
                            <td class="py-3">{{ $item->nim }}</td>
                            <td>{{ $item->user->name }}</td>
                            <td>{{ $item->angkatan }}</td>
                            <td>{{ $item->kelas }}</td>
                            <td class="space-x-3">
                                <a href="{{ route('admin.mahasiswa.edit', $item) }}" class="text-indigo-600">Ubah</a>
                                <form action="{{ route('admin.mahasiswa.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-gray-400">Belum ada data mahasiswa.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $items->links() }}</div>
        </div>
    </div>
</x-app-layout>