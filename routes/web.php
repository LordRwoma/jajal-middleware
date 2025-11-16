<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\DetailJasaController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Models\Order;


/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

// 🏠 Landing page / home
Route::get('/', function () {
    return view('home');
})->name('home');

// 📦 Dashboard utama pengguna
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| KATALOG (PRODUK & JASA)
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard/katalog')->group(function () {

    // Halaman utama katalog (produk + jasa) → KatalogController@index
    Route::get('/', [KatalogController::class, 'index'])
        ->name('dashboard.katalog');

    // Halaman semua produk
    Route::get('/produk', [KatalogController::class, 'produk'])
        ->name('dashboard.katalog.produk');

    // Halaman semua produk di dashboard (lihat semua)
    Route::get('/dashboard/produk', [KatalogController::class, 'produk'])
        ->name('dashboard.produk');

    // DETAIL JASA
    Route::get('/jasa/{id}', [KatalogController::class, 'detailJasa'])
        ->name('dashboard.katalog.jasa.detail');

    // DETAIL PRODUK (kalau ada di KatalogController)
    Route::get('/produk/{id}', [KatalogController::class, 'produkDetail'])
        ->name('dashboard.katalog.produk.detail');

    // Tombol beli (opsional)
    Route::get('/beli/{id?}', [KatalogController::class, 'beli'])
        ->name('dashboard.katalog.beli');
});


/*
|--------------------------------------------------------------------------
| KERANJANG
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/keranjang', function () {
    return view('dashboard.keranjang');
})->name('dashboard.keranjang');

Route::post('/dashboard/keranjang/tambah', [KeranjangController::class, 'tambah'])
    ->name('dashboard.keranjang.tambah');

// Tambah item ke keranjang (dipakai JS fetch addToCart)
Route::post('/keranjang/add', [KeranjangController::class, 'add'])
    ->name('keranjang.add');


/*
|--------------------------------------------------------------------------
| CHECKOUT & PESANAN
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/checkout', [CheckoutController::class, 'show'])
    ->name('dashboard.checkout');

Route::post('/orders', [CheckoutController::class, 'store'])
    ->name('orders.store');

// 🧾 Invoice (tampil & download PDF)
Route::get('/invoice/{id}', [InvoiceController::class, 'show'])
    ->name('invoice.show');

Route::get('/invoice/{id}/download', [InvoiceController::class, 'download'])
    ->name('invoice.download');


/*
|--------------------------------------------------------------------------
| FITUR LAIN DASHBOARD
|--------------------------------------------------------------------------
*/

Route::get('/dashboard/si-bot', function () {
    return view('dashboard.si-bot');
})->name('dashboard.si-bot');

Route::get('/dashboard/lacak-pesanan', function () {
    // ambil semua pesanan, urutkan dari terbaru
    $orders = Order::orderBy('created_at', 'desc')->get();

    return view('dashboard.lacak-pesanan', compact('orders'));
})->name('dashboard.lacak-pesanan');




/*
|--------------------------------------------------------------------------
| PRODUK (CRUD – kemungkinan buat admin)
|--------------------------------------------------------------------------
*/

Route::resource('/produk', ProductController::class);


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin/dashboard')->group(function () {

    Route::get('/kelola-pesanan', [OrderController::class, 'index'])
        ->name('admin.kelolapesanan');

    Route::get('/kelola-pesanan/{id}', [OrderController::class, 'show'])
        ->name('order.show');

    Route::post('/kelola-pesanan/{id}/status', [OrderController::class, 'updateStatus'])
        ->name('order.updateStatus');

    Route::delete('/kelola-pesanan/{id}', [OrderController::class, 'destroy'])
        ->name('order.destroy');
});

Route::controller(AdminController::class)->group(function () {
    Route::get('/admin/login', 'login')->name('admin.login');
    Route::get('/admin/dashboard', 'index')->name('admin.dashboard');
    Route::get('/admin/dashboard/kelola-jasa', 'kelolaJasa')->name('admin.kelolajasa');
    Route::get('/admin/dashboard/kelola-produk', 'kelolaProduk')->name('admin.kelolaproduk');
    Route::get('/admin/dashboard/kelola-keuangan', [App\Http\Controllers\KeuanganController::class, 'index'])
     ->name('admin.kelolakeuangan');
});


