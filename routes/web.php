<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;


// HALAMAN UTAMA

Route::get('/', function () {

    if (Auth::check()) {
        return redirect()->route('products.index');
    }

    return redirect()->route('login');

});


// LOGIN

Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ]);

});


// LOGOUT

Route::post('/logout', [
    AuthController::class,
    'logout'
])->middleware('auth')->name('logout');


// HALAMAN YANG WAJIB LOGIN

Route::middleware('auth')->group(function () {

    // DASHBOARD KAMERA

    Route::get('/products', [
        ProductController::class,
        'index'
    ])->name('products.index');


    // TAMBAH KAMERA

    Route::post('/products', [
        ProductController::class,
        'store'
    ])->name('products.store');


    // EDIT KAMERA

    Route::put('/products/{id}', [
        ProductController::class,
        'update'
    ])->name('products.update');


    // HAPUS KAMERA

    Route::delete('/products/{id}', [
        ProductController::class,
        'destroy'
    ])->name('products.destroy');


    // PDF INVENTARIS

    Route::get('/products/pdf', [
        ProductController::class,
        'pdf'
    ])->name('products.pdf');


    // HALAMAN TRANSAKSI

    Route::get('/transactions', [
        TransactionController::class,
        'index'
    ])->name('transactions.index');


    // SIMPAN TRANSAKSI MULTIPLE

    Route::post('/transactions', [
        TransactionController::class,
        'store'
    ])->name('transactions.store');


    // PDF TRANSAKSI

    Route::get('/transactions/pdf', [
        TransactionController::class,
        'pdf'
    ])->name('transactions.pdf');

});