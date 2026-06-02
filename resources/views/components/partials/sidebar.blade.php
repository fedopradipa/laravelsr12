@props(['role' => null])

@php
    $role = $role ?? auth()->user()?->role ?? 'admin';
    $role = strtolower($role);

    $safeRoute = fn ($name) => \Illuminate\Support\Facades\Route::has($name)
        ? route($name)
        : '#';

    $menus = [
        'admin' => [
            [
                'label' => 'Dashboard',
                'url' => $safeRoute('admin.dashboard'),
                'active' => ['admin.dashboard'],
            ],
            [
                'label' => 'Kategori Produk',
                'url' => $safeRoute('admin.kategori-produk.index'),
                'active' => ['admin.kategori-produk.*'],
            ],
            [
                'label' => 'Produk',
                'url' => $safeRoute('admin.produk.index'),
                'active' => ['admin.produk.*'],
            ],
            [
                'label' => 'Transaksi Penjualan',
                'url' => $safeRoute('admin.transaksi-penjualan.index'),
                'active' => ['admin.transaksi-penjualan.*'],
            ],
            [
                'label' => 'Pengadaan Produk',
                'url' => $safeRoute('admin.pengadaan-produk.index'),
                'active' => ['admin.pengadaan-produk.*'],
            ],
        ],

        'owner' => [
            [
                'label' => 'Dashboard',
                'url' => $safeRoute('owner.dashboard'),
                'active' => ['owner.dashboard'],
            ],
            [
                'label' => 'Laporan Penjualan',
                'url' => $safeRoute('owner.laporan.penjualan'),
                'active' => ['owner.laporan.penjualan'],
            ],
            [
                'label' => 'Laporan Stok',
                'url' => $safeRoute('owner.laporan.stok'),
                'active' => ['owner.laporan.stok'],
            ],
            [
                'label' => 'Histori Stok',
                'url' => $safeRoute('owner.laporan.mutasi-stok'),
                'active' => ['owner.laporan.mutasi-stok'],
            ],
            [
                'label' => 'Analisis K-Means',
                'url' => $safeRoute('owner.kmeans.index'),
                'active' => ['owner.kmeans.*'],
            ],
            [
                'label' => 'Peramalan DES',
                'url' => $safeRoute('owner.des.index'),
                'active' => ['owner.des.*'],
            ],
        ],
    ];

    $currentMenus = $menus[$role] ?? [];
@endphp

<aside class="w-64 bg-white shadow">
    <div class="border-b px-6 py-4">
        <h1 class="text-lg font-bold text-gray-800">
            {{ strtoupper($role) }} SR12
        </h1>
    </div>

    <nav class="space-y-1 p-4">
        @foreach ($currentMenus as $menu)
            @php
                $isActive = collect($menu['active'])->contains(
                    fn ($pattern) => request()->routeIs($pattern)
                );
            @endphp

            <a
                href="{{ $menu['url'] }}"
                class="block rounded px-4 py-2 text-sm font-medium
                    {{ $isActive
                        ? 'bg-blue-600 text-white'
                        : 'text-gray-700 hover:bg-gray-100'
                    }}"
            >
                {{ $menu['label'] }}
            </a>
        @endforeach
    </nav>
</aside>