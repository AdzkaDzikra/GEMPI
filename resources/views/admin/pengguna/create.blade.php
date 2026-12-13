<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Tambah Pengguna</h2>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto px-4">
        <form method="POST" action="{{ route('admin.pengguna.store') }}" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            @csrf
            <div>
                <x-input-label for="name" value="Nama" />
                <x-text-input id="name" name="name" class="mt-1 block w-full" :value="old('name')" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email')" required />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="role" value="Peran" />
                <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded-md">
                    @foreach (['mahasiswa', 'admin', 'pembina', 'kaprodi'] as $r)
                        <option value="{{ $r }}" @selected(old('role') === $r)>{{ ucfirst($r) }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('role')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="password" value="Password (minimal 8 karakter)" />
                <x-text-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <x-primary-button>Simpan</x-primary-button>
            <a href="{{ route('admin.pengguna.index') }}" class="ms-3 text-sm text-gray-600">Batal</a>
        </form>
    </div>
</x-app-layout>