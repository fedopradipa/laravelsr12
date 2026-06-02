<x-layouts.app>
    <div class="p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Pengadaan Produk</h1>
            <p class="text-sm text-gray-500">Input data barang masuk dari pusat.</p>
        </div>

        @if (session('error'))
            <div class="p-4 bg-red-100 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.pengadaan-produk.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pengadaan</label>
                <input type="date"
                       name="tanggal_pengadaan"
                       value="{{ old('tanggal_pengadaan', date('Y-m-d')) }}"
                       class="w-full border rounded-lg px-3 py-2">

                @error('tanggal_pengadaan')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-gray-800">Daftar Produk</h2>

                    <button type="button"
                            id="add-row"
                            class="px-3 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Tambah Produk
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-2 text-left">Produk</th>
                                <th class="px-3 py-2 text-right">Stok Saat Ini</th>
                                <th class="px-3 py-2 text-right">Jumlah Masuk</th>
                                <th class="px-3 py-2 text-right">Harga Beli</th>
                                <th class="px-3 py-2 text-right">Subtotal</th>
                                <th class="px-3 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="items-wrapper">
                            <tr class="item-row border-t">
                                <td class="px-3 py-2">
                                    <select name="items[0][id_produk]"
                                            class="produk-select w-full border rounded-lg px-2 py-2">
                                        <option value="">Pilih Produk</option>

                                        @foreach ($produk as $item)
                                            <option value="{{ $item->id_produk }}"
                                                    data-harga-beli="{{ $item->harga_beli ?? 0 }}"
                                                    data-stok="{{ $item->stok ?? 0 }}">
                                                {{ $item->kode_produk }} - {{ $item->nama_produk }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('items.0.id_produk')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </td>

                                <td class="px-3 py-2 text-right">
                                    <span class="stok-text">0</span>
                                </td>

                                <td class="px-3 py-2">
                                    <input type="number"
                                           name="items[0][jumlah]"
                                           min="1"
                                           value="1"
                                           class="jumlah-input w-full border rounded-lg px-2 py-2 text-right">

                                    @error('items.0.jumlah')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </td>

                                <td class="px-3 py-2">
                                    <input type="number"
                                           name="items[0][harga_beli]"
                                           min="0"
                                           value="0"
                                           class="harga-input w-full border rounded-lg px-2 py-2 text-right">

                                    @error('items.0.harga_beli')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </td>

                                <td class="px-3 py-2 text-right">
                                    <span class="subtotal-text">0</span>
                                </td>

                                <td class="px-3 py-2 text-center">
                                    <button type="button" class="remove-row text-red-600 hover:underline">
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @error('items')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-between items-center border-t pt-4">
                <div class="font-semibold text-lg">
                    Total: Rp <span id="grand-total">0</span>
                </div>

                <div class="space-x-2">
                    <a href="{{ route('admin.pengadaan-produk.index') }}"
                       class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        let rowIndex = 1;

        function formatNumber(value) {
            return new Intl.NumberFormat('id-ID').format(value || 0);
        }

        function calculateRow(row) {
            const jumlah = parseFloat(row.querySelector('.jumlah-input').value) || 0;
            const harga = parseFloat(row.querySelector('.harga-input').value) || 0;
            const subtotal = jumlah * harga;

            row.querySelector('.subtotal-text').textContent = formatNumber(subtotal);
            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            let total = 0;

            document.querySelectorAll('.item-row').forEach(row => {
                const jumlah = parseFloat(row.querySelector('.jumlah-input').value) || 0;
                const harga = parseFloat(row.querySelector('.harga-input').value) || 0;

                total += jumlah * harga;
            });

            document.getElementById('grand-total').textContent = formatNumber(total);
        }

        function bindRow(row) {
            const produkSelect = row.querySelector('.produk-select');
            const jumlahInput = row.querySelector('.jumlah-input');
            const hargaInput = row.querySelector('.harga-input');
            const removeButton = row.querySelector('.remove-row');

            produkSelect.addEventListener('change', function () {
                const selected = this.options[this.selectedIndex];
                const hargaBeli = selected.dataset.hargaBeli || 0;
                const stok = selected.dataset.stok || 0;

                row.querySelector('.stok-text').textContent = stok;
                hargaInput.value = hargaBeli;

                calculateRow(row);
            });

            jumlahInput.addEventListener('input', () => calculateRow(row));
            hargaInput.addEventListener('input', () => calculateRow(row));

            removeButton.addEventListener('click', function () {
                if (document.querySelectorAll('.item-row').length > 1) {
                    row.remove();
                    calculateGrandTotal();
                }
            });
        }

        document.querySelectorAll('.item-row').forEach(bindRow);

        document.getElementById('add-row').addEventListener('click', function () {
            const wrapper = document.getElementById('items-wrapper');
            const firstRow = wrapper.querySelector('.item-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input, select').forEach(input => {
                input.name = input.name.replace(/\[\d+\]/, `[${rowIndex}]`);

                if (input.tagName === 'SELECT') {
                    input.value = '';
                } else if (input.classList.contains('jumlah-input')) {
                    input.value = 1;
                } else {
                    input.value = 0;
                }
            });

            newRow.querySelector('.stok-text').textContent = '0';
            newRow.querySelector('.subtotal-text').textContent = '0';

            wrapper.appendChild(newRow);
            bindRow(newRow);

            rowIndex++;
        });
    </script>
</x-layouts.app>