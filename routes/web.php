<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\DetailJasaController;
use App\Http\Controllers\KeranjangController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');


/*
|--------------------------------------------------------------------------
| KATALOG
|--------------------------------------------------------------------------
*/

Route::prefix('/dashboard/katalog')->group(function () {

    // Halaman utama katalog
    Route::get('/', [KatalogController::class, 'index'])
        ->name('dashboard.katalog');

    // Halaman semua produk
    Route::get('/produk', [KatalogController::class, 'produk'])
        ->name('dashboard.katalog.produk');

    // DETAIL JASA (PENTING!)
    Route::get('/jasa/{id}', [KatalogController::class, 'detailJasa'])
        ->name('dashboard.katalog.jasa.detail');

    // DETAIL PRODUK
    Route::get('/produk/{id}', [KatalogController::class, 'produkDetail'])
        ->name('dashboard.katalog.produk.detail');

    // Tombol beli (opsional)
    Route::get('/beli/{id?}', [KatalogController::class, 'beli'])
        ->name('dashboard.katalog.beli');
});

Route::get('/dashboard/katalog/jasa/{id}', [DetailJasaController::class, 'show'])
    ->name('dashboard.katalog.jasa.detail');

/*
|--------------------------------------------------------------------------
| KERANJANG
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/keranjang', function () {
    return view('dashboard.keranjang');
})->name('dashboard.keranjang');

// Tambah item ke keranjang
Route::post('/dashboard/keranjang/tambah', [KeranjangController::class, 'tambah'])
    ->name('dashboard.keranjang.tambah');


/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/checkout', function () {
    return view('dashboard.checkout');
})->name('dashboard.checkout');


/*
|--------------------------------------------------------------------------
| FITUR LAIN
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/si-bot', function () {
    return view('dashboard.si-bot');
})->name('dashboard.si-bot');

Route::get('/dashboard/lacak-pesanan', function () {
    return view('dashboard.lacak-pesanan');
})->name('dashboard.lacak-pesanan');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', function () {
    return view('admin.adminlogin');
})->name('admin.adminlogin');

Route::get('/admin/dashboard', function () {
    return view('admin.admindashboard');
})->name('admin.admindashboard');

Route::get('/admin/dashboard/kelola-jasa', function () {
    return view('admin.kelolajasa');
})->name('admin.kelolajasa');

Route::get('/admin/dashboard/kelola-produk', function () {
    return view('admin.kelolaproduk');
})->name('admin.kelolaproduk');

Route::get('/admin/dashboard/kelola-pesanan', function () {
    return view('admin.kelolapesanan');
})->name('admin.kelolapesanan');

Route::get('/admin/dashboard/kelola-keuangan', function () {
    return view('admin.kelolakeuangan');
})->name('admin.kelolakeuangan');
