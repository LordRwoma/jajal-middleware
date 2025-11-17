<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiBotController;
use App\Http\Controllers\DetailJasaController;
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
| SIBOT (CHATBOT)
|--------------------------------------------------------------------------
*/

// Halaman SiBot di dashboard
Route::get('/dashboard/si-bot', [SiBotController::class, 'index'])
    ->name('dashboard.si-bot');

// Endpoint Ajax untuk kirim pesan dari SiBot (dipakai fetch di Blade)
Route::post('/dashboard/si-bot/send', [SiBotController::class, 'send'])
    ->name('sibot.send');

// (Opsional) kalau mau URL pendek /si-bot redirect ke /dashboard/si-bot:
// Route::redirect('/si-bot', '/dashboard/si-bot');


/*
|--------------------------------------------------------------------------
| KATALOG (PRODUK & JASA)
|--------------------------------------------------------------------------
*/

Route::prefix('dashboard/katalog')->group(function () {

    // Halaman utama katalog (produk + jasa)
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

// Kalau kamu memang butuh route ini sebagai alias terpisah, boleh taruh di luar prefix:
/*
Route::get('/dashboard/produk', [KatalogController::class, 'produk'])
    ->name('dashboard.produk');
*/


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

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {

    // LOGIN ADMIN
    Route::get('/login', [AdminController::class, 'login'])
        ->name('admin.login');

    // DASHBOARD
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    // KELOLA JASA
    Route::get('/dashboard/kelola-jasa', [AdminController::class, 'kelolaJasa'])
        ->name('admin.kelolajasa');

    // KELOLA PRODUK
    Route::get('/dashboard/kelola-produk', [AdminController::class, 'kelolaProduk'])
        ->name('admin.kelolaproduk');

    // KELOLA KEUANGAN
    Route::get('/dashboard/kelola-keuangan', [App\Http\Controllers\KeuanganController::class, 'index'])
        ->name('admin.kelolakeuangan');

    // KELOLA PESANAN (OrderController)
    Route::get('/dashboard/kelola-pesanan', [OrderController::class, 'index'])
        ->name('admin.kelolapesanan');

    Route::get('/dashboard/kelola-pesanan/{id}', [OrderController::class, 'show'])
        ->name('order.show');

    Route::post('/dashboard/kelola-pesanan/{id}/status', [OrderController::class, 'updateStatus'])
        ->name('order.updateStatus');

    Route::delete('/dashboard/kelola-pesanan/{id}', [OrderController::class, 'destroy'])
        ->name('order.destroy');
});
