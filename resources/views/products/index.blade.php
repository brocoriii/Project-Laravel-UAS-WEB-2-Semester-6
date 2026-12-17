<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MakmurJaya Camera Pro</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #0b1120;
            color: #e2e8f0;
        }

        .glass {
            background: rgba(30, 41, 59, 0.75);
            border: 1px solid rgba(148, 163, 184, 0.12);
            backdrop-filter: blur(12px);
        }

        .stat-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.25);
        }

        .btn {
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .input-modern {
            width: 100%;
            background: #0f172a;
            border: 1px solid #334155;
            color: white;
            border-radius: 12px;
            padding: 12px 14px;
            outline: none;
        }

        .input-modern:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .input-modern::placeholder {
            color: #64748b;
        }

        .modal-card {
            background: #1e293b;
            border: 1px solid #334155;
        }

        .product-row {
            transition: background 0.2s ease;
        }

        .product-row:hover {
            background: #1e293b;
        }

        .nav-link {
            color: #94a3b8;
            transition: color 0.2s;
        }

        .nav-link:hover {
            color: #60a5fa;
        }

        .nav-active {
            color: #60a5fa;
            border-bottom: 2px solid #3b82f6;
        }
    </style>
</head>

<body class="min-h-screen">

    <!-- NAVBAR -->

    <nav class="glass sticky top-0 z-40 shadow-xl">

        <div class="max-w-7xl mx-auto px-5 py-4
                    flex flex-wrap justify-between items-center gap-5">

            <div class="flex items-center gap-4">

                <div class="bg-gradient-to-br from-blue-500 to-indigo-600
                            p-3 rounded-2xl shadow-lg text-2xl">

                    📷

                </div>

                <div>

                    <h1 class="text-xl md:text-2xl font-bold text-white">
                        MakmurJaya
                        <span class="text-blue-400">Camera</span>
                    </h1>

                    <p class="text-xs text-slate-400 tracking-wider">
                        PROFESSIONAL CAMERA STORE
                    </p>

                </div>

            </div>

            <div class="flex flex-wrap items-center gap-5">

                <a href="{{ route('products.index') }}"
                   class="nav-active font-semibold pb-2">

                    Kamera

                </a>

                <a href="{{ route('transactions.index') }}"
                   class="nav-link font-medium pb-2">

                    Transaksi

                </a>

                <div class="hidden sm:flex items-center gap-3
                            border-l border-slate-600 pl-5">

                    <div class="w-9 h-9 bg-blue-600
                                rounded-full flex items-center
                                justify-center font-bold">

                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                    </div>

                    <span class="text-sm text-slate-300">
                        {{ auth()->user()->name }}
                    </span>

                </div>

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                            class="btn bg-red-500/15 text-red-400
                                   border border-red-500/30
                                   hover:bg-red-500 hover:text-white
                                   px-4 py-2 rounded-xl font-semibold">

                        Logout

                    </button>

                </form>

            </div>

        </div>

    </nav>

    <!-- KONTEN UTAMA -->

    <main class="max-w-7xl mx-auto px-5 py-10">

        <!-- JUDUL -->

        <div class="mb-9">

            <div class="inline-block bg-blue-500/10
                        text-blue-400 px-4 py-2
                        rounded-full text-sm mb-4">

                ● Inventory Management System

            </div>

            <h2 class="text-3xl md:text-4xl font-bold text-white">

                Dashboard
                <span class="text-blue-400">Kamera</span>

            </h2>

            <p class="text-slate-400 mt-3">

                Kelola stok, produk, dan inventaris kamera
                MakmurJaya dalam satu tempat.

            </p>

        </div>

        <!-- NOTIFIKASI -->

        @if(session('success'))

            <div class="bg-green-500/10 border border-green-500/30
                        text-green-400 p-4 rounded-xl mb-6">

                ✅ {{ session('success') }}

            </div>

        @endif

        @if($errors->any())

            <div class="bg-red-500/10 border border-red-500/30
                        text-red-400 p-4 rounded-xl mb-6">

                <p class="font-bold mb-2">
                    Periksa kembali data kamera:
                </p>

                @foreach($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach

            </div>

        @endif

        <!-- STATISTIK -->

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-9">

            <!-- TOTAL KAMERA -->

            <div class="stat-card rounded-2xl p-6
                        bg-gradient-to-br from-blue-600 to-blue-800
                        shadow-lg">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-blue-100 text-sm">
                            Total Jenis Kamera
                        </p>

                        <h3 class="text-4xl font-bold mt-3">
                            {{ $products->count() }}
                        </h3>

                        <p class="text-blue-200 text-xs mt-3">
                            Produk terdaftar
                        </p>

                    </div>

                    <div class="bg-white/15 p-4 rounded-2xl text-3xl">
                        📷
                    </div>

                </div>

            </div>

            <!-- TOTAL STOK -->

            <div class="stat-card rounded-2xl p-6
                        bg-gradient-to-br from-emerald-600 to-teal-800
                        shadow-lg">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-emerald-100 text-sm">
                            Total Unit Tersedia
                        </p>

                        <h3 class="text-4xl font-bold mt-3">
                            {{ $products->sum('stok') }}
                        </h3>

                        <p class="text-emerald-200 text-xs mt-3">
                            Unit dalam inventaris
                        </p>

                    </div>

                    <div class="bg-white/15 p-4 rounded-2xl text-3xl">
                        📦
                    </div>

                </div>

            </div>

            <!-- NILAI INVENTARIS -->

            <div class="stat-card rounded-2xl p-6
                        bg-gradient-to-br from-violet-600 to-indigo-800
                        shadow-lg">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-violet-100 text-sm">
                            Nilai Inventaris
                        </p>

                        <h3 class="text-2xl md:text-3xl font-bold mt-3">

                            Rp {{ number_format(
                                $products->sum(
                                    fn($p) => $p->harga * $p->stok
                                ),
                                0,
                                ',',
                                '.'
                            ) }}

                        </h3>

                        <p class="text-violet-200 text-xs mt-3">
                            Total nilai stok kamera
                        </p>

                    </div>

                    <div class="bg-white/15 p-4 rounded-2xl text-3xl">
                        💎
                    </div>

                </div>

            </div>

        </div>

        <!-- SEARCH DAN TOMBOL -->

        <div class="glass rounded-2xl p-5 mb-7 shadow-lg">

            <div class="flex flex-col lg:flex-row
                        justify-between gap-4">

                <div class="relative w-full lg:w-80">

                    <span class="absolute left-4 top-1/2
                                 -translate-y-1/2 text-slate-400">

                        🔍

                    </span>

                    <input
                        type="search"
                        id="search"
                        placeholder="Cari nama kamera..."
                        aria-label="Cari kamera"
                        class="input-modern pl-12">

                </div>

                <div class="flex flex-wrap gap-3">

                    <button
                        type="button"
                        onclick="openModal()"
                        class="btn bg-blue-600 hover:bg-blue-500
                               text-white px-5 py-3 rounded-xl
                               font-semibold shadow-lg">

                        + Tambah Kamera

                    </button>

                    <a href="{{ route('products.pdf') }}"
                       class="btn bg-rose-600 hover:bg-rose-500
                              text-white px-5 py-3 rounded-xl
                              font-semibold">

                        📄 Export PDF

                    </a>

                    <a href="{{ route('transactions.index') }}"
                       class="btn bg-emerald-600 hover:bg-emerald-500
                              text-white px-5 py-3 rounded-xl
                              font-semibold">

                        🛒 Transaksi

                    </a>

                </div>

            </div>

        </div>

        <!-- TABEL -->

        <div class="glass rounded-2xl overflow-hidden shadow-xl">

            <div class="p-6 border-b border-slate-700
                        flex justify-between items-center">

                <div>

                    <h3 class="text-xl font-bold text-white">
                        Daftar Kamera
                    </h3>

                    <p class="text-sm text-slate-400 mt-1">
                        Semua produk kamera MakmurJaya
                    </p>

                </div>

                <span class="bg-blue-500/15 text-blue-400
                             px-4 py-2 rounded-full text-sm">

                    {{ $products->count() }} Produk

                </span>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    <thead class="bg-slate-800/80">

                        <tr class="text-slate-400 uppercase text-xs">

                            <th class="p-5 text-left">
                                Nama Kamera
                            </th>

                            <th class="p-5 text-left">
                                Harga
                            </th>

                            <th class="p-5 text-left">
                                Status Stok
                            </th>

                            <th class="p-5 text-left">
                                Deskripsi
                            </th>

                            <th class="p-5 text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($products as $product)

                            <tr class="product-row border-t border-slate-700/50">

                                <td class="p-5">

                                    <div class="flex items-center gap-3">

                                        <div class="bg-blue-500/10
                                                    text-blue-400
                                                    w-11 h-11 rounded-xl
                                                    flex items-center
                                                    justify-center text-xl">

                                            📷

                                        </div>

                                        <div>

                                            <p class="font-semibold text-white">

                                                {{ $product->nama_barang }}

                                            </p>

                                            <p class="text-xs text-slate-500">
                                                ID: #{{ $product->id }}
                                            </p>

                                        </div>

                                    </div>

                                </td>

                                <td class="p-5 font-semibold text-slate-200">

                                    Rp {{ number_format(
                                        $product->harga,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>

                                <td class="p-5">

                                    @if($product->stok > 10)

                                        <span class="inline-flex items-center
                                                     bg-green-500/10
                                                     text-green-400
                                                     border border-green-500/20
                                                     px-3 py-2 rounded-full">

                                            ● {{ $product->stok }} Tersedia

                                        </span>

                                    @elseif($product->stok > 0)

                                        <span class="inline-flex items-center
                                                     bg-yellow-500/10
                                                     text-yellow-400
                                                     border border-yellow-500/20
                                                     px-3 py-2 rounded-full">

                                            ● {{ $product->stok }} Menipis

                                        </span>

                                    @else

                                        <span class="inline-flex items-center
                                                     bg-red-500/10
                                                     text-red-400
                                                     border border-red-500/20
                                                     px-3 py-2 rounded-full">

                                            ● Stok Habis

                                        </span>

                                    @endif

                                </td>

                                <td class="p-5 text-slate-400 max-w-xs">

                                    {{ $product->deskripsi ?: 'Tidak ada deskripsi' }}

                                </td>

                                <td class="p-5">

                                    <div class="flex justify-center gap-2">

                                        <button
                                            type="button"
                                            class="edit-button btn
                                                   bg-amber-500/15
                                                   text-amber-400
                                                   hover:bg-amber-500
                                                   hover:text-white
                                                   px-4 py-2 rounded-lg
                                                   font-semibold"
                                            data-id="{{ $product->id }}"
                                            data-nama="{{ $product->nama_barang }}"
                                            data-harga="{{ $product->harga }}"
                                            data-stok="{{ $product->stok }}"
                                            data-deskripsi="{{ $product->deskripsi }}">

                                            ✏️ Edit

                                        </button>

                                        <form
                                            action="{{ route('products.destroy', $product->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus kamera ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn bg-red-500/15
                                                       text-red-400
                                                       hover:bg-red-500
                                                       hover:text-white
                                                       px-4 py-2 rounded-lg
                                                       font-semibold">

                                                Hapus

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="text-center py-16 text-slate-400">

                                    <div class="text-5xl mb-4">
                                        📷
                                    </div>

                                    <p class="text-lg font-semibold">
                                        Belum ada kamera
                                    </p>

                                    <p class="text-sm mt-2">
                                        Klik Tambah Kamera untuk memulai.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <p id="searchEmpty"
               class="hidden text-center text-slate-400 p-6">

                Kamera tidak ditemukan.

            </p>

        </div>

        <!-- FOOTER -->

        <footer class="mt-10 text-center text-slate-500 text-sm">

            © {{ date('Y') }} MakmurJaya Camera Store

            <p class="mt-1">
                Professional Camera Inventory Management
            </p>

        </footer>

    </main>

    <!-- MODAL TAMBAH -->

    <div id="modalTambah"
         class="hidden fixed inset-0 bg-black/75 backdrop-blur-sm
                z-50 items-center justify-center p-4">

        <div class="modal-card rounded-3xl p-7
                    w-full max-w-md max-h-[90vh]
                    overflow-y-auto shadow-2xl">

            <div class="mb-6">

                <h3 class="text-2xl font-bold text-white">
                    📷 Tambah Kamera
                </h3>

                <p class="text-slate-400 text-sm mt-2">
                    Masukkan informasi kamera baru.
                </p>

            </div>

            <form action="{{ route('products.store') }}"
                  method="POST">

                @csrf

                <div class="mb-4">

                    <label class="block mb-2 text-slate-300">
                        Nama Kamera
                    </label>

                    <input
                        type="text"
                        name="nama_barang"
                        class="input-modern"
                        placeholder="Contoh: Sony A6400"
                        required>

                </div>

                <div class="mb-4">

                    <label class="block mb-2 text-slate-300">
                        Harga Kamera
                    </label>

                    <input
                        type="number"
                        name="harga"
                        min="0"
                        step="1"
                        class="input-modern"
                        placeholder="10000000"
                        required>

                </div>

                <div class="mb-4">

                    <label class="block mb-2 text-slate-300">
                        Jumlah Stok
                    </label>

                    <input
                        type="number"
                        name="stok"
                        min="0"
                        step="1"
                        class="input-modern"
                        placeholder="10"
                        required>

                </div>

                <div class="mb-6">

                    <label class="block mb-2 text-slate-300">
                        Deskripsi
                    </label>

                    <textarea
                        name="deskripsi"
                        rows="3"
                        class="input-modern"
                        placeholder="Deskripsi kamera..."></textarea>

                </div>

                <div class="flex justify-end gap-3">

                    <button
                        type="button"
                        onclick="closeModal()"
                        class="bg-slate-700 hover:bg-slate-600
                               px-5 py-3 rounded-xl">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="btn bg-blue-600 hover:bg-blue-500
                               text-white px-5 py-3 rounded-xl
                               font-semibold">

                        Simpan Kamera

                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- MODAL EDIT -->

    <div id="modalEdit"
         class="hidden fixed inset-0 bg-black/75 backdrop-blur-sm
                z-50 items-center justify-center p-4">

        <div class="modal-card rounded-3xl p-7
                    w-full max-w-md max-h-[90vh]
                    overflow-y-auto shadow-2xl">

            <div class="mb-6">

                <h3 class="text-2xl font-bold text-white">
                    ✏️ Edit Kamera
                </h3>

                <p class="text-slate-400 text-sm mt-2">
                    Perbarui informasi produk kamera.
                </p>

            </div>

            <form id="formEdit" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label class="block mb-2 text-slate-300">
                        Nama Kamera
                    </label>

                    <input
                        type="text"
                        id="editNama"
                        name="nama_barang"
                        class="input-modern"
                        required>

                </div>

                <div class="mb-4">

                    <label class="block mb-2 text-slate-300">
                        Harga Kamera
                    </label>

                    <input
                        type="number"
                        id="editHarga"
                        name="harga"
                        min="0"
                        step="1"
                        class="input-modern"
                        required>

                </div>

                <div class="mb-4">

                    <label class="block mb-2 text-slate-300">
                        Jumlah Stok
                    </label>

                    <input
                        type="number"
                        id="editStok"
                        name="stok"
                        min="0"
                        step="1"
                        class="input-modern"
                        required>

                </div>

                <div class="mb-6">

                    <label class="block mb-2 text-slate-300">
                        Deskripsi
                    </label>

                    <textarea
                        id="editDeskripsi"
                        name="deskripsi"
                        rows="3"
                        class="input-modern"></textarea>

                </div>

                <div class="flex justify-end gap-3">

                    <button
                        type="button"
                        onclick="closeEditModal()"
                        class="bg-slate-700 hover:bg-slate-600
                               px-5 py-3 rounded-xl">

                        Batal

                    </button>

                    <button
                        type="submit"
                        class="btn bg-amber-500 hover:bg-amber-400
                               text-slate-900 px-5 py-3 rounded-xl
                               font-semibold">

                        Update Kamera

                    </button>

                </div>

            </form>

        </div>

    </div>

    <!-- JAVASCRIPT -->

    <script>

        const modalTambah = document.getElementById('modalTambah');
        const modalEdit = document.getElementById('modalEdit');

        // MODAL TAMBAH

        function openModal() {
            modalTambah.classList.remove('hidden');
            modalTambah.classList.add('flex');
        }

        function closeModal() {
            modalTambah.classList.add('hidden');
            modalTambah.classList.remove('flex');
        }

        // MODAL EDIT

        function openEditModal(id, nama, harga, stok, deskripsi) {

            document.getElementById('editNama').value = nama;
            document.getElementById('editHarga').value = harga;
            document.getElementById('editStok').value = stok;
            document.getElementById('editDeskripsi').value = deskripsi || '';

            document.getElementById('formEdit').action =
                '/products/' + encodeURIComponent(id);

            modalEdit.classList.remove('hidden');
            modalEdit.classList.add('flex');
        }

        function closeEditModal() {
            modalEdit.classList.add('hidden');
            modalEdit.classList.remove('flex');
        }

        // TOMBOL EDIT

        document.querySelectorAll('.edit-button').forEach(button => {

            button.addEventListener('click', function() {

                openEditModal(
                    this.dataset.id,
                    this.dataset.nama,
                    this.dataset.harga,
                    this.dataset.stok,
                    this.dataset.deskripsi
                );

            });

        });

        // KLIK DI LUAR MODAL

        modalTambah.addEventListener('click', function(event) {

            if (event.target === modalTambah) {
                closeModal();
            }

        });

        modalEdit.addEventListener('click', function(event) {

            if (event.target === modalEdit) {
                closeEditModal();
            }

        });

        // TUTUP DENGAN ESCAPE

        document.addEventListener('keydown', function(event) {

            if (event.key === 'Escape') {
                closeModal();
                closeEditModal();
            }

        });

        // SEARCH KAMERA

        const searchInput = document.getElementById('search');

        const productRows = document.querySelectorAll('.product-row');

        const searchEmpty = document.getElementById('searchEmpty');

        searchInput.addEventListener('input', function() {

            const keyword = this.value.toLowerCase().trim();

            let jumlahTampil = 0;

            productRows.forEach(function(row) {

                const cocok = row.innerText
                    .toLowerCase()
                    .includes(keyword);

                row.style.display = cocok ? '' : 'none';

                if (cocok) {
                    jumlahTampil++;
                }

            });

            if (productRows.length > 0) {

                searchEmpty.classList.toggle(
                    'hidden',
                    jumlahTampil > 0
                );

            }

        });

    </script>

</body>

</html>