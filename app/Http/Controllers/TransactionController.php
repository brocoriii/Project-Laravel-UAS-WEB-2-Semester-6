<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::where('stok', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        $transactions = Transaction::with('items')
            ->latest()
            ->get();

        $totalTransaksi = $transactions->count();

        $totalTerjual = $transactions->sum('jumlah');

        $totalPendapatan = $transactions->sum('total_harga');

        return view('transactions.index', compact(
            'products',
            'transactions',
            'totalTransaksi',
            'totalTerjual',
            'totalPendapatan'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id'
            ],
            'items.*.jumlah' => [
                'required',
                'integer',
                'min:1',
                'max:100000'
            ]
        ], [
            'items.required' => 'Tambahkan minimal satu kamera.',
            'items.*.product_id.distinct' =>
                'Kamera yang sama tidak boleh dipilih dua kali.'
        ]);

        DB::transaction(function () use ($validated) {

            $items = collect($validated['items']);

            $productIds = $items
                ->pluck('product_id')
                ->map(fn ($id) => (int) $id)
                ->sort()
                ->values();

            // Kunci produk untuk mencegah konflik stok.
            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $detailItems = [];

            $totalJumlah = 0;
            $totalHarga = 0;

            foreach ($items as $item) {

                $productId = (int) $item['product_id'];
                $jumlah = (int) $item['jumlah'];

                $product = $products->get($productId);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu kamera tidak ditemukan.'
                    ]);
                }

                if ($product->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'items' =>
                            'Stok ' . $product->nama_barang .
                            ' tidak mencukupi. Tersedia: ' .
                            $product->stok . ' unit.'
                    ]);
                }

                $hargaSatuan = (int) $product->harga;
                $subtotal = $hargaSatuan * $jumlah;

                $detailItems[] = [
                    'product_id' => $product->id,
                    'nama_kamera' => $product->nama_barang,
                    'jumlah' => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal' => $subtotal
                ];

                $totalJumlah += $jumlah;
                $totalHarga += $subtotal;
            }

            $first = $detailItems[0];

            // Header transaksi tetap menggunakan struktur lama.
            $transaction = Transaction::create([
                'product_id' => $first['product_id'],
                'nama_kamera' => count($detailItems) > 1
                    ? 'Transaksi Multiple Kamera'
                    : $first['nama_kamera'],
                'jumlah' => $totalJumlah,
                'harga_satuan' => $first['harga_satuan'],
                'total_harga' => $totalHarga
            ]);

            foreach ($detailItems as $detail) {

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    ...$detail
                ]);

                $products
                    ->get($detail['product_id'])
                    ->decrement('stok', $detail['jumlah']);
            }

        }, 3);

        return redirect()
            ->route('transactions.index')
            ->with(
                'success',
                'Transaksi multiple kamera berhasil disimpan!'
            );
    }
}