<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Lapor Prestasi</h2>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto px-4">
        <form method="POST" action="{{ route('mahasiswa.prestasi.store') }}" enctype="multipart/form-data" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
            @csrf

            @if ($errors->any())
                <div class="bg-red-100 text-red-800 p-3 rounded-md text-sm">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @foreach (['nama_lomba' => 'Nama Lomba', 'penyelenggara' => 'Penyelenggara', 'juara' => 'Juara (contoh: Juara 1)', 'pembimbing' => 'Pembimbing (boleh kosong)'] as $field => $label)
                <div>
                    <x-input-label :for="$field" :value="$label" />
                    <x-text-input :id="$field" :name="$field" class="mt-1 block w-full" :value="old($field)" />
                </div>
            @endforeach

            <div>
                <x-input-label for="kategori_prestasi_id" value="Kategori" />
                <select id="kategori_prestasi_id" name="kategori_prestasi_id" class="mt-1 block w-full border-gray-300 rounded-md">
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}" @selected(old('kategori_prestasi_id') == $k->id)>{{ $k->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="tingkat_kejuaraan_id" value="Tingkat" />
                <select id="tingkat_kejuaraan_id" name="tingkat_kejuaraan_id" class="mt-1 block w-full border-gray-300 rounded-md">
                    @foreach ($tingkat as $t)
                        <option value="{{ $t->id }}" @selected(old('tingkat_kejuaraan_id') == $t->id)>{{ $t->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <x-input-label for="tanggal_lomba" value="Tanggal Lomba" />
                <x-text-input id="tanggal_lomba" name="tanggal_lomba" type="date" min="1900-01-01" max="{{ date('Y-m-d') }}" class="mt-1 block w-full" :value="old('tanggal_lomba')" />
            </div>

            <div>
                <x-input-label for="bukti" value="Sertifikat (PDF/JPG/PNG, maksimal 2 MB)" />
                <input id="bukti" name="bukti" type="file" accept=".pdf,.jpg,.jpeg,.png" class="mt-1 block w-full text-sm">
            </div>

            <x-primary-button>Kirim Laporan</x-primary-button>
            <a href="{{ route('mahasiswa.prestasi.index') }}" class="ms-3 text-sm text-gray-600">Batal</a>
        </form>
    </div>
</x-app-layout> 