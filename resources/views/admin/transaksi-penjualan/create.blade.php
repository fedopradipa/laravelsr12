<x-layouts.app>
    <div class="p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Transaksi Penjualan</h1>
            <p class="text-sm text-gray-500">Input transaksi penjualan baru.</p>
        </div>

        @if (session('error'))
            <div class="p-4 bg-red-100 text-red-700 rounded-lg">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('admin.transaksi-penjualan.store') }}" method="POST"
              class="bg-white p-6 rounded-lg shadow space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Transaksi</label>
                <input type="date"
                       name="tanggal_transaksi"
                       value="{{ old('tanggal_transaksi', date('Y-m-d')) }}"
                       class="w-full border rounded-lg px-3 py-2">

                @error('tanggal_transaksi')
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
                                <th class="px-3 py-2 text-left w-[35%]">Produk</th>
                                <th class="px-3 py-2 text-right">Stok</th>
                                <th class="px-3 py-2 text-right">Jumlah</th>
                                <th class="px-3 py-2 text-right">Harga</th>
                                <th class="px-3 py-2 text-right">Subtotal</th>
                                <th class="px-3 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody id="items-wrapper">
                            <tr class="item-row border-t align-top">
                                <td class="px-3 py-2">
                                    <div class="relative">
                                        <input type="hidden" name="items[0][id_produk]" class="id-produk-input">

                                        <input type="text"
                                               class="produk-search w-full border rounded-lg px-2 py-2"
                                               placeholder="Ketik kode atau nama produk..."
                                               autocomplete="off">

                                        <div class="search-result hidden absolute z-50 mt-1 w-full bg-white border rounded-lg shadow max-h-56 overflow-y-auto"></div>

                                        <p class="selected-product text-xs text-gray-500 mt-1">
                                            Belum ada produk dipilih.
                                        </p>
                                    </div>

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
                                </td>

                                <td class="px-3 py-2">
                                    <input type="number"
                                           name="items[0][harga_satuan]"
                                           min="0"
                                           value="0"
                                           class="harga-input w-full border rounded-lg px-2 py-2 text-right">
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
                    <a href="{{ route('admin.transaksi-penjualan.index') }}"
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
        const searchProdukUrl = "{{ route('admin.transaksi-penjualan.search-produk') }}";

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

        function debounce(callback, delay = 300) {
            let timeout;

            return function (...args) {
                clearTimeout(timeout);
                timeout = setTimeout(() => callback.apply(this, args), delay);
            };
        }

        function bindRow(row) {
            const searchInput = row.querySelector('.produk-search');
            const resultBox = row.querySelector('.search-result');
            const idProdukInput = row.querySelector('.id-produk-input');
            const selectedProduct = row.querySelector('.selected-product');
            const stokText = row.querySelector('.stok-text');
            const hargaInput = row.querySelector('.harga-input');
            const jumlahInput = row.querySelector('.jumlah-input');
            const removeButton = row.querySelector('.remove-row');

            const searchProduct = debounce(async function () {
                const keyword = searchInput.value.trim();

                idProdukInput.value = '';
                selectedProduct.textContent = 'Belum ada produk dipilih.';

                if (keyword.length < 2) {
                    resultBox.classList.add('hidden');
                    resultBox.innerHTML = '';
                    return;
                }

                const response = await fetch(`${searchProdukUrl}?q=${encodeURIComponent(keyword)}`);
                const products = await response.json();

                resultBox.innerHTML = '';

                if (products.length === 0) {
                    resultBox.innerHTML = `
                        <div class="px-3 py-2 text-gray-500">
                            Produk tidak ditemukan atau stok kosong.
                        </div>
                    `;
                    resultBox.classList.remove('hidden');
                    return;
                }

                products.forEach(product => {
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'w-full text-left px-3 py-2 hover:bg-gray-100 border-b last:border-b-0';
                    button.innerHTML = `
                        <div class="font-medium">${product.kode_produk} - ${product.nama_produk}</div>
                        <div class="text-xs text-gray-500">
                            Stok: ${product.stok} | Harga: Rp ${formatNumber(product.harga)}
                        </div>
                    `;

                    button.addEventListener('click', function () {
                        idProdukInput.value = product.id_produk;
                        searchInput.value = `${product.kode_produk} - ${product.nama_produk}`;
                        selectedProduct.textContent = `Produk dipilih: ${product.nama_produk}`;
                        stokText.textContent = product.stok;
                        hargaInput.value = product.harga;

                        resultBox.classList.add('hidden');
                        resultBox.innerHTML = '';

                        calculateRow(row);
                    });

                    resultBox.appendChild(button);
                });

                resultBox.classList.remove('hidden');
            }, 300);

            searchInput.addEventListener('input', searchProduct);

            jumlahInput.addEventListener('input', () => calculateRow(row));
            hargaInput.addEventListener('input', () => calculateRow(row));

            removeButton.addEventListener('click', function () {
                if (document.querySelectorAll('.item-row').length > 1) {
                    row.remove();
                    calculateGrandTotal();
                }
            });

            document.addEventListener('click', function (event) {
                if (!row.contains(event.target)) {
                    resultBox.classList.add('hidden');
                }
            });
        }

        document.querySelectorAll('.item-row').forEach(bindRow);

        document.getElementById('add-row').addEventListener('click', function () {
            const wrapper = document.getElementById('items-wrapper');
            const firstRow = wrapper.querySelector('.item-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input').forEach(input => {
                input.name = input.name.replace(/\[\d+\]/, `[${rowIndex}]`);

                if (input.classList.contains('id-produk-input')) {
                    input.value = '';
                } else if (input.classList.contains('produk-search')) {
                    input.value = '';
                } else if (input.classList.contains('jumlah-input')) {
                    input.value = 1;
                } else {
                    input.value = 0;
                }
            });

            newRow.querySelector('.stok-text').textContent = '0';
            newRow.querySelector('.subtotal-text').textContent = '0';
            newRow.querySelector('.selected-product').textContent = 'Belum ada produk dipilih.';
            newRow.querySelector('.search-result').innerHTML = '';
            newRow.querySelector('.search-result').classList.add('hidden');

            wrapper.appendChild(newRow);
            bindRow(newRow);

            rowIndex++;
        });
    </script>
</x-layouts.app>