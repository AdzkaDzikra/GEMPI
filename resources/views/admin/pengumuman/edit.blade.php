<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ubah Pengumuman</h2>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto px-4">
        <form method="POST" action="{{ route('admin.pengumuman.update', $pengumuman) }}" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <x-input-label for="judul" value="Judul" />
                <x-text-input id="judul" name="judul" class="mt-1 block w-full" :value="old('judul', $pengumuman->judul)" required />
                <x-input-error :messages="$errors->get('judul')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="isi" value="Isi" />
                <textarea id="isi" name="isi" rows="5" class="mt-1 block w-full border-gray-300 rounded-md" required>{{ old('isi', $pengumuman->isi) }}</textarea>
                <x-input-error :messages="$errors->get('isi')" class="mt-2" />
            </div>
            <x-primary-button>Simpan Perubahan</x-primary-button>
            <a href="{{ route('admin.pengumuman.index') }}" class="ms-3 text-sm text-gray-600">Batal</a>
        </form>
    </div>
</x-app-layout>