<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ubah Laporan Prestasi</h2>
    </x-slot>

    <div class="py-12 max-w-4xl mx-auto px-4">
        <div class="bg-white shadow-sm rounded-lg p-8">
            @if ($errors->any())
                <div class="bg-red-100 text-red-800 p-3 rounded-md text-sm mb-4">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('mahasiswa.prestasi.update', $prestasi) }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @csrf
                @method('PUT')

                @foreach (['nama_lomba' => 'Nama Lomba', 'penyelenggara' => 'Penyelenggara', 'juara' => 'Juara', 'pembimbing' => 'Pembimbing (boleh kosong)'] as $field => $label)
                    <div>
                        <x-input-label :for="$field" :value="$label" />
                        <x-text-input :id="$field" :name="$field" class="mt-1 block w-full" :value="old($field, $prestasi->$field)" />
                    </div>
                @endforeach

                <div>
                    <x-input-label for="kategori_prestasi_id" value="Kategori" />
                    <select id="kategori_prestasi_id" name="kategori_prestasi_id" class="mt-1 block w-full border-gray-300 rounded-md">
                        @foreach ($kategori as $k)
                            <option value="{{ $k->id }}" @selected(old('kategori_prestasi_id', $prestasi->kategori_prestasi_id) == $k->id)>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="tingkat_kejuaraan_id" value="Tingkat" />
                    <select id="tingkat_kejuaraan_id" name="tingkat_kejuaraan_id" class="mt-1 block w-full border-gray-300 rounded-md">
                        @foreach ($tingkat as $t)
                            <option value="{{ $t->id }}" @selected(old('tingkat_kejuaraan_id', $prestasi->tingkat_kejuaraan_id) == $t->id)>{{ $t->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <x-input-label for="tanggal_lomba" value="Tanggal Lomba" />
                    <x-text-input id="tanggal_lomba" name="tanggal_lomba" type="date" min="1900-01-01" max="{{ date('Y-m-d') }}" class="mt-1 block w-full" :value="old('tanggal_lomba', $prestasi->tanggal_lomba)" />
                </div>

                <div>
                    <x-input-label for="bukti" value="Sertifikat baru (kosongkan jika tidak diganti)" />
                    <input id="bukti" name="bukti" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-2 block w-full text-sm">
                </div>

                <div class="md:col-span-2 border-t pt-4 flex items-center gap-3">
                    <x-primary-button>Simpan Perubahan</x-primary-button>
                    <a href="{{ route('mahasiswa.prestasi.index') }}" class="text-sm text-gray-600">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>