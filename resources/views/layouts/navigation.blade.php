@php
    $role = auth()->user()->role;

    // Format: [label, nama route, pola route aktif]
    $menus = [
        'admin' => [
            ['Dashboard',  'admin.dashboard',        'admin.dashboard'],
            ['Pengguna',   'admin.pengguna.index',   'admin.pengguna.*'],
            ['Mahasiswa',  'admin.mahasiswa.index',  'admin.mahasiswa.*'],
            ['Kategori',   'admin.kategori.index',   'admin.kategori.*'],
            ['Tingkat',    'admin.tingkat.index',    'admin.tingkat.*'],
            ['Pengumuman', 'admin.pengumuman.index', 'admin.pengumuman.*'],
        ],
        'mahasiswa' => [
            ['Dashboard',      'mahasiswa.dashboard',       'mahasiswa.dashboard'],
            ['Prestasi Saya',  'mahasiswa.prestasi.index',  'mahasiswa.prestasi.index'],
            ['Lapor Prestasi', 'mahasiswa.prestasi.create', 'mahasiswa.prestasi.create'],
        ],
        'pembina' => [
            ['Dashboard',  'pembina.dashboard',        'pembina.dashboard'],
            ['Verifikasi', 'pembina.verifikasi.index', 'pembina.verifikasi.*'],
            ['Riwayat',    'pembina.riwayat',          'pembina.riwayat'],
        ],
        'kaprodi' => [
            ['Dashboard', 'kaprodi.dashboard', 'kaprodi.dashboard'],
            ['Rekap',     'kaprodi.rekap',     'kaprodi.rekap'],
            ['Ekspor',    'kaprodi.ekspor',    'kaprodi.ekspor'],
        ],
    ];

    $menu = collect($menus[$role] ?? $menus['mahasiswa'])->map(fn ($m) => [
        'label'  => $m[0],
        'url'    => \Illuminate\Support\Facades\Route::has($m[1]) ? route($m[1]) : '#',
        'active' => \Illuminate\Support\Facades\Route::has($m[1]) && request()->routeIs($m[2]),
    ]);
@endphp

<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <!-- Menu laptop -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-xl text-indigo-600">GEMPI</a>
                </div>

                <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                    @foreach ($menu as $item)
                        <x-nav-link :href="$item['url']" :active="$item['active']">
                            {{ $item['label'] }}
                        </x-nav-link>
                    @endforeach
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-500 bg-white hover:text-gray-700">
                            {{ Auth::user()->name }}
                            <span class="ms-2 text-xs bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">
                                {{ ucfirst($role) }}
                            </span>
                            <span class="ms-2">▾</span>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Tombol menu HP -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 text-2xl text-gray-500">☰</button>
            </div>
        </div>
    </div>

    <!-- Menu HP: tersembunyi di laptop -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            @foreach ($menu as $item)
                <x-responsive-nav-link :href="$item['url']" :active="$item['active']">
                    {{ $item['label'] }}
                </x-responsive-nav-link>
            @endforeach
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4 text-gray-800 font-medium">{{ Auth::user()->name }}</div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">Profile</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>