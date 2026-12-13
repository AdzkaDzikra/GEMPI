<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ubah Tingkat</h2>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto px-4">
        <form method="POST" action="{{ route('admin.tingkat.update', $tingkat) }}" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            @csrf
            @method('PUT')
            <div>
                <x-input-label for="nama" value="Nama Tingkat" />
                <x-text-input id="nama" name="nama" class="mt-1 block w-full" :value="old('nama', $tingkat->nama)" required />
                <x-input-error :messages="$errors->get('nama')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="poin" value="Poin" />
                <x-text-input id="poin" name="poin" type="number" min="0" class="mt-1 block w-full" :value="old('poin', $tingkat->poin)" required />
                <x-input-error :messages="$errors->get('poin')" class="mt-2" />
            </div>
            <x-primary-button>Simpan Perubahan</x-primary-button>
            <a href="{{ route('admin.tingkat.index') }}" class="ms-3 text-sm text-gray-600">Batal</a>
        </form>
    </div>
</x-app-layout>