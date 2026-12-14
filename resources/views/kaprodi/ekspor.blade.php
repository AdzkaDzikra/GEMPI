<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Ekspor Laporan</h2>
    </x-slot>

    <div class="py-12 max-w-2xl mx-auto px-4">
        <div class="bg-white shadow-sm rounded-lg p-6">
            <p class="text-sm text-gray-600 mb-4">Berisi prestasi yang sudah disetujui.</p>
            <a href="{{ route('kaprodi.ekspor.pdf', ['status' => 'disetujui']) }}" class="text-indigo-600 underline">Unduh PDF</a>
            <a href="{{ route('kaprodi.ekspor.csv', ['status' => 'disetujui']) }}" class="ms-4 text-indigo-600 underline">Unduh Excel (CSV)</a>
        </div>
    </div>
</x-app-layout>