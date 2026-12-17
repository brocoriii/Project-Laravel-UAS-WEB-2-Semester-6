<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Transaksi - MakmurJaya Camera Store</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: #0b1120;
            color: #e2e8f0;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        .glass {
            background: #1e293b;
            border: 1px solid #334155;
        }

        .input-modern {
            width: 100%;
            background: #0f172a;
            border: 1px solid #475569;
            color: white;
            border-radius: 10px;
            padding: 11px;
        }

        .input-modern:focus {
            outline: none;
            border-color: #60a5fa;
            box-shadow: 0 0 0 2px rgba(96,165,250,.2);
        }

        .transaction-row {
            border-bottom: 1px solid #334155;
        }

        .transaction-row:last-child {
            border-bottom: none;
        }
    </style>

</head>

<body class="min-h-screen">

    <!-- NAVBAR -->

    <nav class="glass border-b border-slate-700">

        <div class="max-w-7xl mx-auto px-5 py-4
                    flex flex-wrap justify-between items-center gap-5">

            <div class="flex items-center gap-3">

                <div class="bg-blue-600 p-3 rounded-xl text-2xl">
                    📷
                </div>

                <div>

                    <h1 class="text-xl font-bold text-white">
                        MakmurJaya
                        <span class="text-blue-400">Camera</span>
                    </h1>

                    <p class="text-xs text-slate-400">
                        PROFESSIONAL CAMERA STORE
                    </p>

                </div>

            </div>

            <div class="flex flex-wrap items-center gap-5">

                <a href="{{ route('products.index') }}"
                   class="text-slate-400 hover:text-blue-400">
                    Kamera
                </a>

                <a href="{{ route('transactions.index') }}"
                   class="text-blue-400 font-bold
                          border-b-2 border-blue-500 pb-2">
                    Transaksi
                </a>

                <span class="text-sm text-slate-400">
                    {{ auth()->user()->name }}
                </span>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="bg-red-500/15 text-red-400
                                   border border-red-500/30
                                   hover:bg-red-500 hover:text-white
                                   px-4 py-2 rounded-xl">
                        Logout
                    </button>

                </form>

            </div>

        </div>

    </nav>

    <main class="max-w-7xl mx-auto px-5 py-9">

        <!-- HEADER -->

        <div class="mb-8 flex flex-wrap justify-between
                    items-center gap-5">

            <div>

                <span class="text-blue-400 text-sm font-semibold">
                    PENJUALAN KAMERA
                </span>

                <h2 class="text-3xl md:text-4xl font-bold mt-2">
                    Transaksi
                    <span class="text-blue-400">
                        Multiple Kamera
                    </span>
                </h2>

                <p class="text-slate-400 mt-3">
                    Kelola penjualan beberapa kamera
                    dalam satu transaksi.
                </p>

            </div>

            <!-- TOMBOL PDF BARU -->

            <a href="{{ route('transactions.pdf') }}"
               class="inline-flex items-center gap-2
                      bg-rose-600 hover:bg-rose-500
                      text-white px-6 py-3 rounded-xl
                      font-semibold shadow-lg transition">

                📄 Download Laporan PDF

            </a>

        </div>

        <!-- NOTIFIKASI -->

        @if(session('success'))

            <div class="bg-green-500/10
                        border border-green-500/30
                        text-green-400 p-4 rounded-xl mb-6">

                ✅ {{ session('success') }}

            </div>

        @endif

        @if($errors->any())

            <div class="bg-red-500/10 border border-red-500/30
                        text-red-400 p-4 rounded-xl mb-6">

                <p class="font-bold mb-2">
                    Transaksi belum berhasil:
                </p>

                <ul class="list-disc pl-5">

                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>

        @endif

        <!-- STATISTIK -->

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="bg-gradient-to-br from-blue-600
                        to-blue-800 rounded-2xl p-6">

                <p class="text-blue-100 text-sm">
                    Total Transaksi
                </p>

                <h3 class="text-3xl font-bold mt-3">
                    {{ $totalTransaksi }}
                </h3>

            </div>

            <div class="bg-gradient-to-br from-emerald-600
                        to-teal-800 rounded-2xl p-6">

                <p class="text-emerald-100 text-sm">
                    Kamera Terjual
                </p>

                <h3 class="text-3xl font-bold mt-3">
                    {{ $totalTerjual }} Unit
                </h3>

            </div>

            <div class="bg-gradient-to-br from-violet-600
                        to-indigo-800 rounded-2xl p-6">

                <p class="text-violet-100 text-sm">
                    Total Penjualan
                </p>

                <h3 class="text-2xl font-bold mt-3">

                    Rp {{ number_format(
                        $totalPendapatan, 0, ',', '.'
                    ) }}

                </h3>

            </div>

        </div>

        <!-- FORM TRANSAKSI MULTIPLE -->

        <div class="glass rounded-2xl p-6 md:p-8
                    max-w-4xl mx-auto mb-10 shadow-xl">

            <div class="mb-6">

                <h3 class="text-2xl font-bold text-white">
                    🛒 Input Transaksi
                </h3>

                <p class="text-slate-400 text-sm mt-2">
                    Tambahkan kamera, tentukan jumlah,
                    lalu simpan transaksi.
                </p>

            </div>

            @if($products->isEmpty())

                <div class="bg-yellow-500/10 border
                            border-yellow-500/30
                            text-yellow-300 rounded-xl p-4 mb-5">

                    Tidak ada kamera dengan stok tersedia.

                </div>

            @endif

            <form
                action="{{ route('transactions.store') }}"
                method="POST"
                id="transactionForm">

                @csrf

                <div class="hidden md:grid grid-cols-12 gap-3
                            text-slate-400 text-xs uppercase
                            font-semibold mb-3 px-2">

                    <div class="col-span-6">Kamera</div>
                    <div class="col-span-2">Jumlah</div>
                    <div class="col-span-3 text-right">Subtotal</div>
                    <div class="col-span-1"></div>

                </div>

                <div id="itemContainer" class="space-y-3"></div>

                <div class="mt-5 flex flex-wrap justify-between
                            items-center gap-3">

                    <button
                        type="button"
                        id="addItem"
                        class="bg-slate-700 hover:bg-slate-600
                               border border-slate-500
                               px-5 py-3 rounded-xl font-semibold">

                        + Tambah Kamera

                    </button>

                    <span id="itemCount"
                          class="text-slate-400 text-sm">

                        0 kamera dipilih

                    </span>

                </div>

                <!-- TOTAL -->

                <div class="mt-6 bg-slate-950 border border-slate-700
                            rounded-xl p-5 flex flex-wrap
                            justify-between items-center gap-3">

                    <div>

                        <p class="text-slate-400 text-sm">
                            Total Pembayaran
                        </p>

                        <p id="totalUnit"
                           class="text-slate-500 text-xs mt-1">
                            0 unit
                        </p>

                    </div>

                    <h3 id="grandTotal"
                        class="text-2xl md:text-3xl
                               font-bold text-yellow-400"
                        aria-live="polite">

                        Rp 0

                    </h3>

                </div>

                <p id="formMessage"
                   class="text-red-400 text-sm mt-3"
                   aria-live="polite"></p>

                <button
                    type="submit"
                    id="saveButton"
                    class="w-full bg-blue-600 hover:bg-blue-500
                           disabled:bg-slate-600
                           disabled:cursor-not-allowed
                           text-white py-4 rounded-xl
                           font-bold mt-5">

                    💾 Simpan Transaksi

                </button>

            </form>

        </div>

        <!-- RIWAYAT TRANSAKSI -->

        <div class="glass rounded-2xl overflow-hidden shadow-xl">

            <div class="p-6 border-b border-slate-700
                        flex flex-wrap justify-between
                        items-center gap-4">

                <div>

                    <h3 class="text-xl font-bold text-white">
                        📋 Riwayat Transaksi
                    </h3>

                    <p class="text-slate-400 text-sm mt-2">
                        Daftar seluruh transaksi penjualan kamera.
                    </p>

                </div>

                <a href="{{ route('transactions.pdf') }}"
                   class="bg-red-500/15 hover:bg-red-500
                          text-red-400 hover:text-white
                          border border-red-500/30
                          px-4 py-2 rounded-xl transition">

                    📥 Export PDF

                </a>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-800 text-slate-300">

                        <tr>

                            <th class="p-4 text-left">No</th>
                            <th class="p-4 text-left">Detail Kamera</th>
                            <th class="p-4 text-left">Total Unit</th>
                            <th class="p-4 text-left">Total Harga</th>
                            <th class="p-4 text-left">Tanggal</th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transactions as $transaction)

                            <tr class="transaction-row">

                                <td class="p-4 align-top">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="p-4 align-top">

                                    @if($transaction->items->isNotEmpty())

                                        @foreach($transaction->items as $item)

                                            <div class="mb-3">

                                                <p class="font-semibold text-white">
                                                    📷 {{ $item->nama_kamera }}
                                                </p>

                                                <p class="text-xs text-slate-400 mt-1">

                                                    {{ $item->jumlah }} unit
                                                    ×
                                                    Rp {{ number_format(
                                                        $item->harga_satuan,
                                                        0, ',', '.'
                                                    ) }}

                                                </p>

                                                <p class="text-xs text-blue-400 mt-1">

                                                    Subtotal:
                                                    Rp {{ number_format(
                                                        $item->subtotal,
                                                        0, ',', '.'
                                                    ) }}

                                                </p>

                                            </div>

                                        @endforeach

                                    @else

                                        <p class="font-semibold text-white">
                                            📷 {{ $transaction->nama_kamera }}
                                        </p>

                                        <p class="text-xs text-slate-400 mt-1">
                                            Transaksi single item sebelumnya
                                        </p>

                                    @endif

                                </td>

                                <td class="p-4 align-top">

                                    <span class="bg-blue-500/10
                                                 text-blue-400
                                                 px-3 py-2 rounded-full">

                                        {{ $transaction->jumlah }} Unit

                                    </span>

                                </td>

                                <td class="p-4 align-top
                                           font-bold text-green-400">

                                    Rp {{ number_format(
                                        $transaction->total_harga,
                                        0, ',', '.'
                                    ) }}

                                </td>

                                <td class="p-4 align-top text-slate-400">

                                    {{ $transaction->created_at
                                        ->format('d-m-Y H:i') }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="p-10 text-center text-slate-400">

                                    Belum ada transaksi penjualan.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

    <!-- TEMPLATE MULTIPLE ITEM -->

    <template id="itemTemplate">

        <div class="item-row bg-slate-800/70
                    border border-slate-700
                    rounded-xl p-4">

            <div class="grid grid-cols-1 md:grid-cols-12
                        gap-3 items-center">

                <div class="md:col-span-6">

                    <label class="block md:hidden text-sm
                                  text-slate-400 mb-2">
                        Kamera
                    </label>

                    <select
                        data-field="product_id"
                        class="camera-select input-modern"
                        required>

                        <option value="">
                            -- Pilih Kamera --
                        </option>

                        @foreach($products as $product)

                            <option
                                value="{{ $product->id }}"
                                data-harga="{{ $product->harga }}"
                                data-stok="{{ $product->stok }}">

                                {{ $product->nama_barang }}
                                (Stok: {{ $product->stok }})

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="md:col-span-2">

                    <label class="block md:hidden text-sm
                                  text-slate-400 mb-2">
                        Jumlah
                    </label>

                    <input
                        type="number"
                        data-field="jumlah"
                        class="jumlah-input input-modern"
                        value="1"
                        min="1"
                        step="1"
                        required>

                </div>

                <div class="md:col-span-3 md:text-right">

                    <p class="text-xs text-slate-400 md:hidden mb-1">
                        Subtotal
                    </p>

                    <p class="subtotal font-bold text-yellow-400">
                        Rp 0
                    </p>

                    <p class="stock-info text-xs text-slate-500 mt-1"></p>

                </div>

                <div class="md:col-span-1 md:text-right">

                    <button
                        type="button"
                        class="remove-item bg-red-500/15
                               text-red-400 hover:bg-red-500
                               hover:text-white px-3 py-2
                               rounded-lg"
                        aria-label="Hapus kamera dari transaksi">

                        ✕

                    </button>

                </div>

            </div>

        </div>

    </template>

    <!-- JAVASCRIPT -->

    <script>

        const itemContainer = document.getElementById('itemContainer');
        const itemTemplate = document.getElementById('itemTemplate');

        const addItemButton = document.getElementById('addItem');
        const itemCount = document.getElementById('itemCount');

        const grandTotal = document.getElementById('grandTotal');
        const totalUnit = document.getElementById('totalUnit');

        const formMessage = document.getElementById('formMessage');
        const saveButton = document.getElementById('saveButton');

        const transactionForm = document.getElementById('transactionForm');

        const rupiah = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        });

        let nextIndex = 0;
        let formValid = false;

        function getRows() {
            return Array.from(
                itemContainer.querySelectorAll('.item-row')
            );
        }

        function addItem() {

            if (getRows().length >= 20) {
                formMessage.textContent =
                    'Maksimal 20 jenis kamera dalam satu transaksi.';
                return;
            }

            const fragment = itemTemplate.content.cloneNode(true);

            const row = fragment.querySelector('.item-row');

            row.querySelector('[data-field="product_id"]').name =
                `items[${nextIndex}][product_id]`;

            row.querySelector('[data-field="jumlah"]').name =
                `items[${nextIndex}][jumlah]`;

            nextIndex++;

            itemContainer.appendChild(fragment);

            updateTotal();
        }

        function updateTotal() {

            const rows = getRows();

            let total = 0;
            let units = 0;

            let valid = rows.length > 0;

            const selectedIds = new Set();

            let message = '';

            rows.forEach(row => {

                const select = row.querySelector('.camera-select');
                const input = row.querySelector('.jumlah-input');

                const option = select.selectedOptions[0];

                const harga = Number(option?.dataset.harga || 0);
                const stok = Number(option?.dataset.stok || 0);

                const jumlah = Number(input.value);

                const subtotalElement = row.querySelector('.subtotal');
                const stockInfo = row.querySelector('.stock-info');

                let rowValid = true;

                if (!select.value) {
                    rowValid = false;
                    message ||= 'Pilih kamera pada setiap baris.';
                }

                if (select.value && selectedIds.has(select.value)) {
                    rowValid = false;
                    message ||= 'Kamera yang sama tidak boleh dipilih dua kali.';
                }

                if (select.value) {
                    selectedIds.add(select.value);
                }

                if (
                    input.value.trim() === '' ||
                    !Number.isInteger(jumlah) ||
                    jumlah < 1 ||
                    jumlah > 100000
                ) {
                    rowValid = false;
                    message ||= 'Jumlah pembelian harus bilangan bulat positif.';
                }

                if (select.value && jumlah > stok) {
                    rowValid = false;
                    message ||= 'Jumlah pembelian melebihi stok tersedia.';
                }

                if (select.value) {
                    stockInfo.textContent = `Stok: ${stok} unit`;
                } else {
                    stockInfo.textContent = 'Belum memilih kamera';
                }

                if (rowValid) {

                    const subtotal = harga * jumlah;

                    subtotalElement.textContent = rupiah.format(subtotal);

                    total += subtotal;
                    units += jumlah;

                } else {

                    subtotalElement.textContent = 'Rp 0';
                    valid = false;
                }

            });

            formValid = valid;

            grandTotal.textContent = rupiah.format(total);

            totalUnit.textContent = `${units} unit`;

            itemCount.textContent =
                `${rows.length} jenis kamera`;

            formMessage.textContent = message;

            saveButton.disabled = !valid;

            addItemButton.disabled = rows.length >= 20;
            addItemButton.classList.toggle(
                'opacity-50',
                rows.length >= 20
            );
        }

        addItemButton.addEventListener('click', addItem);

        itemContainer.addEventListener('input', updateTotal);
        itemContainer.addEventListener('change', updateTotal);

        itemContainer.addEventListener('click', function(event) {

            const removeButton = event.target.closest('.remove-item');

            if (!removeButton) {
                return;
            }

            removeButton.closest('.item-row').remove();

            updateTotal();
        });

        transactionForm.addEventListener('submit', function(event) {

            updateTotal();

            if (!formValid) {
                event.preventDefault();
                return;
            }

            const confirmed = confirm(
                'Yakin ingin menyimpan transaksi multiple kamera ini?'
            );

            if (!confirmed) {
                event.preventDefault();
                return;
            }

            getRows().forEach((row, index) => {

                row.querySelector('.camera-select').name =
                    `items[${index}][product_id]`;

                row.querySelector('.jumlah-input').name =
                    `items[${index}][jumlah]`;

            });

            saveButton.disabled = true;
            saveButton.textContent = 'Menyimpan...';
        });

        addItem();

    </script>

</body>

</html>