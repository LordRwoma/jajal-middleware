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
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\SiBotController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JasaController;
use App\Http\Controllers\LacakPesananController;

/*
|--------------------------------------------------------------------------
| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/
Route::get('/', fn() => view('home'))->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| SIBOT (CHATBOT)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard/si-bot', [SiBotController::class, 'index'])->name('dashboard.si-bot');
Route::post('/dashboard/si-bot/send', [SiBotController::class, 'send'])->name('sibot.send');

/*
|--------------------------------------------------------------------------
| KATALOG (PRODUK & JASA)
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard/katalog')->group(function () {
    Route::get('/', [KatalogController::class, 'index'])->name('dashboard.katalog');
    Route::get('/produk', [KatalogController::class, 'produk'])->name('dashboard.katalog.produk');
    Route::get('/jasa/{id}', [DetailJasaController::class, 'show'])->name('dashboard.katalog.jasa.detail');

    Route::get('/beli/{id?}', [KatalogController::class, 'beli'])
        ->name('dashboard.katalog.beli');

    Route::post('/beli-jasa/{id}', [KeranjangController::class, 'beliJasa'])
        ->name('dashboard.katalog.beli.jasa');

});

/*
|--------------------------------------------------------------------------
| KERANJANG
|--------------------------------------------------------------------------
*/
Route::prefix('dashboard/keranjang')->group(function () {
    Route::get('/', [KeranjangController::class, 'index'])->name('dashboard.keranjang');
    Route::post('/tambah', [KeranjangController::class, 'tambah'])->name('dashboard.keranjang.tambah');
    Route::post('/update/{id}', [KeranjangController::class, 'updateQty'])->name('dashboard.keranjang.update');
    Route::delete('/hapus/{id}', [KeranjangController::class, 'hapus'])->name('dashboard.keranjang.hapus');
});

Route::post('/keranjang/tambah-produk', [KeranjangController::class, 'addProduk'])->name('keranjang.addProduk');


/*
|--------------------------------------------------------------------------
| CHECKOUT
|--------------------------------------------------------------------------
*/
Route::get('/dashboard/checkout', [CheckoutController::class, 'show'])
    ->name('dashboard.checkout');

Route::post('/orders', [CheckoutController::class, 'store'])
    ->name('orders.store');

/*
|--------------------------------------------------------------------------
| INVOICE
|--------------------------------------------------------------------------
*/
Route::get('/invoice/{id}', [InvoiceController::class, 'show'])->name('invoice.show');
Route::get('/invoice/{id}/download', [InvoiceController::class, 'download'])->name('invoice.download');

/*
|--------------------------------------------------------------------------
| LACAK PESANAN
|--------------------------------------------------------------------------
*/
Route::get('dashboard/lacak-pesanan', [KatalogController::class, 'lacak'])->name('dashboard.lacak-pesanan');
Route::post('/lacak/cari', [KatalogController::class, 'lacakCari'])->name('lacak.cari');

/*
|--------------------------------------------------------------------------
| PRODUK (CRUD)
|--------------------------------------------------------------------------
*/
Route::resource('/produk', ProductController::class);

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/dashboard/kelola-jasa', [JasaController::class, 'index'])->name('admin.kelolajasa');
    Route::put('/dashboard/kelola-jasa/{id}', [JasaController::class, 'update'])->name('admin.jasa.update');
    Route::post('/dashboard/kelola-jasa/toggle/{id}', [JasaController::class, 'toggleTersedia'])->name('admin.jasa.toggle');

    Route::post('/admin/produk/toggle/{id}', [ProductController::class, 'toggle'])->name('admin.produk.toggle');

    Route::get('/dashboard/kelola-produk', [AdminController::class, 'kelolaProduk'])->name('admin.kelolaproduk');
    Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('produk.destroy');

    Route::get('/dashboard/kelola-keuangan', [KeuanganController::class, 'index'])->name('admin.kelolakeuangan');

    Route::prefix('/dashboard')->group(function () {
        Route::get('/kelola-pesanan', [OrderController::class, 'index'])->name('admin.kelolapesanan');
        Route::get('/kelola-pesanan/{id}', [OrderController::class, 'show'])->name('order.show');
        Route::post('/kelola-pesanan/{id}/status', [OrderController::class, 'updateStatus'])->name('order.updateStatus');
        Route::delete('/kelola-pesanan/{id}', [OrderController::class, 'destroy'])->name('order.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::view('/register', 'auth.register')->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| UTILITIES
|--------------------------------------------------------------------------
*/
Route::get('/product/varian/{id}', function ($id) {
    return \App\Models\VarianProduk::where('produk_id', $id)->get();
});
Route::get('/lacak-pesanan', [LacakPesananController::class, 'index'])->name('lacak.index');
Route::post('/lacak-pesanan/cari', [LacakPesananController::class, 'cari'])->name('lacak.cari');