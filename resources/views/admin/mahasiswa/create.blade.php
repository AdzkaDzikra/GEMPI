<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Mahasiswa</h2>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto px-4">
        <form method="POST" action="{{ route('admin.mahasiswa.store') }}" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            @csrf
            <div>
                <x-input-label for="user_id" value="Akun Mahasiswa" />
                <select id="user_id" name="user_id" class="mt-1 block w-full border-gray-300 rounded-md" required>
                    <option value="">-- Pilih akun --</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" @selected(old('user_id') == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="nim" value="NIM" />
                <x-text-input id="nim" name="nim" class="mt-1 block w-full" :value="old('nim')" required />
                <x-input-error :messages="$errors->get('nim')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="angkatan" value="Angkatan" />
                <x-text-input id="angkatan" name="angkatan" type="number" class="mt-1 block w-full" :value="old('angkatan', 2025)" required />
                <x-input-error :messages="$errors->get('angkatan')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="kelas" value="Kelas" />
                <x-text-input id="kelas" name="kelas" class="mt-1 block w-full" :value="old('kelas')" placeholder="Pilkom C" required />
                <x-input-error :messages="$errors->get('kelas')" class="mt-2" />
            </div>
            <x-primary-button>Simpan</x-primary-button>
            <a href="{{ route('admin.mahasiswa.index') }}" class="ms-3 text-sm text-gray-600">Batal</a>
        </form>
    </div>
</x-app-layout>