<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\DetailJasaController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('home'))->name('home');

Route::get('/dashboard', fn() => view('dashboard.index'))
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| KATALOG
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard/katalog')->group(function () {

    // Halaman utama katalog
    Route::get('/', [KatalogController::class, 'index'])
        ->name('dashboard.katalog');

    // Halaman semua produk
    Route::get('/produk', [KatalogController::class, 'produk'])
        ->name('dashboard.katalog.produk');

    // DETAIL JASA
    Route::get('/jasa/{id}', [DetailJasaController::class, 'show'])
        ->name('dashboard.katalog.jasa.detail');

    // DETAIL PRODUK
    Route::get('/produk/detail/{id}', [KatalogController::class, 'produkDetail'])
        ->name('dashboard.katalog.produk.detail');

    // Tombol beli
    Route::get('/beli/{id?}', [KatalogController::class, 'beli'])
        ->name('dashboard.katalog.beli');
});


/*
|--------------------------------------------------------------------------
| KERANJANG
|--------------------------------------------------------------------------
*/

// KERANJANG
Route::prefix('dashboard/keranjang')->group(function () {

    Route::get('/', [KeranjangController::class, 'index'])
        ->name('dashboard.keranjang');

    Route::post('/tambah', [KeranjangController::class, 'tambah'])
        ->name('dashboard.keranjang.tambah');

    Route::post('/update/{id}', [KeranjangController::class, 'updateQty'])
        ->name('dashboard.keranjang.update');

    Route::delete('/hapus/{id}', [KeranjangController::class, 'hapus'])
        ->name('dashboard.keranjang.hapus'); // <-- FIX
});

/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/

Route::get('dashboard/checkout', [CheckoutController::class, 'index'])
    ->name('dashboard.checkout');
Route::post('dashboard/checkout/submit', [CheckoutController::class, 'submit'])
    ->name('dashboard.checkout.submit');


/*
|--------------------------------------------------------------------------
| FITUR LAIN
|--------------------------------------------------------------------------
*/

Route::get('dashboard/si-bot', fn() => view('dashboard.si-bot'))
    ->name('dashboard.si-bot');

Route::get('dashboard/lacak-pesanan', fn() => view('dashboard.lacak-pesanan'))
    ->name('dashboard.lacak-pesanan');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    Route::get('/login', fn() => view('admin.adminlogin'))
        ->name('admin.adminlogin');

    Route::get('/dashboard', fn() => view('admin.admindashboard'))
        ->name('admin.admindashboard');

    Route::get('/dashboard/kelola-jasa', fn() => view('admin.kelolajasa'))
        ->name('admin.kelolajasa');

    Route::get('/dashboard/kelola-produk', fn() => view('admin.kelolaproduk'))
        ->name('admin.kelolaproduk');

    Route::get('/dashboard/kelola-pesanan', fn() => view('admin.kelolapesanan'))
        ->name('admin.kelolapesanan');

    Route::get('/dashboard/kelola-keuangan', fn() => view('admin.kelolakeuangan'))
        ->name('admin.kelolakeuangan');
});
