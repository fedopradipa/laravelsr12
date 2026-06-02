<x-layouts.app title="Kategori Produk" role="admin">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Kategori Produk
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Kelola data kategori produk SR12.
            </p>
        </div>

        <a
            href="{{ route('admin.kategori-produk.create') }}"
            class="rounded bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
        >
            Tambah Kategori
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded bg-green-100 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded bg-white shadow">
        <table class="w-full border-collapse text-left text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b px-4 py-3">No</th>
                    <th class="border-b px-4 py-3">Nama Kategori</th>
                    <th class="border-b px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($kategoriProduk as $kategori)
                    <tr class="hover:bg-gray-50">
                        <td class="border-b px-4 py-3">
                            {{ $loop->iteration + ($kategoriProduk->currentPage() - 1) * $kategoriProduk->perPage() }}
                        </td>

                        <td class="border-b px-4 py-3 font-medium text-gray-800">
                            {{ $kategori->nama_kategori }}
                        </td>

                        <td class="border-b px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <a
                                    href="{{ route('admin.kategori-produk.edit', $kategori) }}"
                                    class="rounded bg-yellow-500 px-3 py-1 text-xs font-semibold text-white hover:bg-yellow-600"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.kategori-produk.destroy', $kategori) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="rounded bg-red-600 px-3 py-1 text-xs font-semibold text-white hover:bg-red-700"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-6 text-center text-gray-500">
                            Belum ada data kategori produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">
            {{ $kategoriProduk->links() }}
        </div>
    </div>
</x-layouts.app>