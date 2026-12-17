<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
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

        $transactions = Transaction::latest()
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
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1'
        ]);

        DB::transaction(function () use ($validated) {

            $product = Product::where(
                'id',
                $validated['product_id']
            )->lockForUpdate()->firstOrFail();

            $jumlah = (int) $validated['jumlah'];

            if ($product->stok < $jumlah) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok kamera tidak mencukupi. Stok tersedia: '
                        . $product->stok
                ]);
            }

            $hargaSatuan = (int) $product->harga;

            $totalHarga = $hargaSatuan * $jumlah;

            Transaction::create([
                'product_id' => $product->id,
                'nama_kamera' => $product->nama_barang,
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'total_harga' => $totalHarga
            ]);

            $product->decrement('stok', $jumlah);

        });

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi kamera berhasil disimpan!');
    }
}