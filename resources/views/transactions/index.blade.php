<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Transaksi - MakmurJaya Camera Store</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen text-gray-800">

    <!-- NAVBAR -->

    <nav class="bg-white shadow-sm border-b">

        <div class="max-w-7xl mx-auto px-5 py-4
                    flex flex-wrap justify-between items-center gap-4">

            <div>

                <h1 class="text-2xl font-bold text-blue-600">
                    📷 MakmurJaya Camera
                </h1>

                <p class="text-sm text-gray-500">
                    Professional Camera Store
                </p>

            </div>

            <div class="flex flex-wrap items-center gap-5">

                <a href="{{ route('products.index') }}"
                   class="text-gray-600 hover:text-blue-600">

                    Kamera

                </a>

                <a href="{{ route('transactions.index') }}"
                   class="text-blue-600 font-bold border-b-2 border-blue-600">

                    Transaksi

                </a>

                <form method="POST"
                      action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="bg-red-500 hover:bg-red-600
                               text-white px-4 py-2 rounded-lg">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </nav>

    <!-- KONTEN -->

    <main class="max-w-7xl mx-auto px-5 py-8">

        <div class="mb-6">

            <h2 class="text-3xl font-bold text-slate-800">
                Transaksi Penjualan Kamera
            </h2>

            <p class="text-gray-500 mt-2">
                Catat penjualan kamera dan pantau riwayat transaksi.
            </p>

        </div>

        <!-- NOTIFIKASI -->

        @if(session('success'))

            <div class="bg-green-100 border border-green-300
                        text-green-800 px-5 py-4 rounded-xl mb-6">

                ✅ {{ session('success') }}

            </div>

        @endif

        @if($errors->any())

            <div class="bg-red-100 border border-red-300
                        text-red-700 px-5 py-4 rounded-xl mb-6">

                <p class="font-semibold mb-2">
                    Transaksi belum berhasil disimpan:
                </p>

                <ul class="list-disc pl-5">

                    @foreach($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        <!-- STATISTIK TRANSAKSI -->

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">

            <div class="bg-blue-600 text-white p-6 rounded-2xl shadow">

                <p class="text-blue-100">
                    Total Transaksi
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $totalTransaksi }}
                </h3>

            </div>

            <div class="bg-emerald-600 text-white p-6 rounded-2xl shadow">

                <p class="text-emerald-100">
                    Kamera Terjual
                </p>

                <h3 class="text-3xl font-bold mt-2">
                    {{ $totalTerjual }} Unit
                </h3>

            </div>

            <div class="bg-indigo-600 text-white p-6 rounded-2xl shadow">

                <p class="text-indigo-100">
                    Total Penjualan
                </p>

                <h3 class="text-2xl font-bold mt-2">

                    Rp {{ number_format(
                        $totalPendapatan,
                        0,
                        ',',
                        '.'
                    ) }}

                </h3>

            </div>

        </div>

        <!-- FORM TRANSAKSI -->

        <div class="bg-white rounded-2xl shadow-lg p-7
                    max-w-xl mx-auto mb-10">

            <div class="mb-6 text-center">

                <h3 class="text-2xl font-bold text-blue-600">
                    🛒 Input Transaksi
                </h3>

                <p class="text-sm text-gray-500 mt-2">
                    Pilih kamera yang dibeli pelanggan.
                </p>

            </div>

            <form
                id="transactionForm"
                action="{{ route('transactions.store') }}"
                method="POST">

                @csrf

                <!-- PILIH KAMERA -->

                <div class="mb-5">

                    <label for="product_id"
                           class="block font-semibold mb-2">

                        Pilih Kamera

                    </label>

                    <select
                        name="product_id"
                        id="product_id"
                        required
                        class="w-full border border-gray-300 rounded-xl
                               px-4 py-3 focus:outline-none
                               focus:ring-2 focus:ring-blue-500">

                        <option value="">
                            -- Pilih Kamera --
                        </option>

                        @foreach($products as $product)

                            <option
                                value="{{ $product->id }}"
                                data-stok="{{ $product->stok }}"
                                data-harga="{{ $product->harga }}"
                                @selected(old('product_id') == $product->id)>

                                {{ $product->nama_barang }}
                                (Stok: {{ $product->stok }})

                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- JUMLAH -->

                <div class="mb-5">

                    <label for="jumlah"
                           class="block font-semibold mb-2">

                        Jumlah Pembelian

                    </label>

                    <input
                        type="number"
                        name="jumlah"
                        id="jumlah"
                        min="1"
                        step="1"
                        value="{{ old('jumlah', 1) }}"
                        required
                        class="w-full border border-gray-300 rounded-xl
                               px-4 py-3 focus:outline-none
                               focus:ring-2 focus:ring-blue-500">

                    <p id="stokInfo"
                       class="text-sm text-gray-500 mt-2"
                       aria-live="polite">

                        Pilih kamera untuk melihat stok tersedia.

                    </p>

                </div>

                <!-- ESTIMASI TOTAL -->

                <div class="bg-blue-50 border border-blue-100
                            rounded-xl p-4 mb-6">

                    <p class="text-sm text-gray-600">
                        Estimasi Total Pembayaran
                    </p>

                    <h4 id="totalHarga"
                        class="text-2xl font-bold text-blue-700 mt-1"
                        aria-live="polite">

                        Rp 0

                    </h4>

                </div>

                <!-- TOMBOL SIMPAN -->

                <button
                    type="submit"
                    id="simpanTransaksi"
                    class="w-full bg-blue-600 hover:bg-blue-700
                           disabled:bg-gray-400
                           disabled:cursor-not-allowed
                           text-white py-3 rounded-xl
                           font-bold shadow transition">

                    💾 Simpan Transaksi

                </button>

            </form>

        </div>

        <!-- RIWAYAT TRANSAKSI -->

        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <div class="p-6 border-b flex flex-wrap
                        justify-between gap-3 items-center">

                <h3 class="text-xl font-bold text-slate-800">

                    📋 Riwayat Transaksi

                </h3>

                <span class="text-sm text-gray-500">

                    {{ $transactions->count() }} Transaksi

                </span>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-100 text-slate-700">

                        <tr>

                            <th class="p-4 text-left">No</th>

                            <th class="p-4 text-left">
                                Nama Kamera
                            </th>

                            <th class="p-4 text-left">
                                Jumlah
                            </th>

                            <th class="p-4 text-left">
                                Harga Satuan
                            </th>

                            <th class="p-4 text-left">
                                Total Harga
                            </th>

                            <th class="p-4 text-left">
                                Tanggal
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($transactions as $transaction)

                            <tr class="border-t hover:bg-gray-50">

                                <td class="p-4">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="p-4 font-medium">

                                    {{ $transaction->nama_kamera }}

                                </td>

                                <td class="p-4">

                                    <span class="bg-blue-100 text-blue-700
                                                 px-3 py-1 rounded-full">

                                        {{ $transaction->jumlah }} Unit

                                    </span>

                                </td>

                                <td class="p-4">

                                    Rp {{ number_format(
                                        $transaction->harga_satuan,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>

                                <td class="p-4 font-semibold text-green-700">

                                    Rp {{ number_format(
                                        $transaction->total_harga,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>

                                <td class="p-4 text-gray-500">

                                    {{ $transaction->created_at->format(
                                        'd-m-Y H:i'
                                    ) }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center p-10 text-gray-500">

                                    Belum ada transaksi penjualan kamera.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </main>

    <!-- JAVASCRIPT -->

    <script>

        const productSelect = document.getElementById('product_id');
        const jumlahInput = document.getElementById('jumlah');
        const stokInfo = document.getElementById('stokInfo');
        const totalHarga = document.getElementById('totalHarga');
        const form = document.getElementById('transactionForm');
        const simpanButton = document.getElementById('simpanTransaksi');

        const rupiah = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        });

        function updateTotal() {

            const selected = productSelect.selectedOptions[0];

            const harga = Number(selected?.dataset.harga || 0);
            const stok = Number(selected?.dataset.stok || 0);
            const jumlah = Number(jumlahInput.value);

            if (!productSelect.value) {

                stokInfo.textContent =
                    'Pilih kamera untuk melihat stok tersedia.';

                totalHarga.textContent = 'Rp 0';

                simpanButton.disabled = true;

                return;
            }

            if (
                !Number.isInteger(jumlah) ||
                jumlah < 1 ||
                jumlah > stok
            ) {

                stokInfo.textContent =
                    'Jumlah harus antara 1 dan ' + stok + ' unit.';

                stokInfo.className = 'text-sm text-red-600 mt-2';

                totalHarga.textContent = 'Rp 0';

                simpanButton.disabled = true;

                return;
            }

            stokInfo.textContent =
                'Stok tersedia: ' + stok + ' unit';

            stokInfo.className = 'text-sm text-green-600 mt-2';

            totalHarga.textContent = rupiah.format(harga * jumlah);

            simpanButton.disabled = false;
        }

        productSelect.addEventListener('change', updateTotal);

        jumlahInput.addEventListener('input', updateTotal);

        form.addEventListener('submit', function(event) {

            updateTotal();

            if (simpanButton.disabled) {
                event.preventDefault();
                return;
            }

            const yakin = confirm(
                'Yakin ingin menyimpan transaksi penjualan kamera ini?'
            );

            if (!yakin) {
                event.preventDefault();
            } else {
                simpanButton.disabled = true;
                simpanButton.textContent = 'Menyimpan...';
            }
        });

        updateTotal();

    </script>

</body>

</html>