<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\KatalogController;
use App\Http\Controllers\DetailJasaController;
=======
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\InvoiceController;

use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;


/*
|--------------------------------------------------------------------------

| HALAMAN UTAMA
|--------------------------------------------------------------------------
*/

=======
| Web Routes
|--------------------------------------------------------------------------
| Semua route utama SiRoma
|--------------------------------------------------------------------------
*/

// 🏠 Halaman utama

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
=======
// 📦 Dashboard Pengguna
Route::controller(DashboardController::class)->group(function () {
    Route::get('/dashboard', 'index')->name('dashboard');
    Route::get('/dashboard/katalog', 'katalog')->name('dashboard.katalog');
    Route::get('/dashboard/produk', 'produk')->name('dashboard.produk');
    Route::get('/dashboard/keranjang', 'keranjang')->name('dashboard.keranjang');
    Route::get('/dashboard/lacak-pesanan', 'lacakPesanan')->name('dashboard.lacak-pesanan');
    Route::get('/dashboard/si-bot', 'siBot')->name('dashboard.si-bot');
});

// 💳 Checkout (halaman & aksi submit)
Route::get('/dashboard/checkout', [CheckoutController::class, 'show'])->name('dashboard.checkout');
Route::post('/orders', [CheckoutController::class, 'store'])->name('orders.store');

// 🧾 Invoice (tampil & download PDF)
Route::get('/invoice/{id}', [InvoiceController::class, 'show'])->name('invoice.show');
Route::get('/invoice/{id}/download', [InvoiceController::class, 'download'])->name('invoice.download');

// 🛒 Keranjang (aksi menambahkan produk)
Route::post('/keranjang/add', [KeranjangController::class, 'add'])->name('keranjang.add');


// Kelola Produk
Route::resource('/produk', ProductController::class);

// Kelola Pesanan
// Kelola Pesanan (Admin)
Route::prefix('admin/dashboard')->group(function () {

    // Halaman utama kelola pesanan
    Route::get('/kelola-pesanan', [OrderController::class, 'index'])
        ->name('admin.kelolapesanan');

    // Detail pesanan
    Route::get('/kelola-pesanan/{id}', [OrderController::class, 'show'])
        ->name('order.show');

    // Update status pesanan
    Route::post('/kelola-pesanan/{id}/status', [OrderController::class, 'updateStatus'])
        ->name('order.updateStatus');

    // Hapus pesanan
    Route::delete('/kelola-pesanan/{id}', [OrderController::class, 'destroy'])
        ->name('order.destroy');
});




// 🔐 Admin
Route::controller(AdminController::class)->group(function () {
    Route::get('/admin/login', 'login')->name('admin.login');
    Route::get('/admin/dashboard', 'index')->name('admin.dashboard');
    Route::get('/admin/dashboard/kelola-jasa', 'kelolaJasa')->name('admin.kelolajasa');
    Route::get('/admin/dashboard/kelola-produk', 'kelolaProduk')->name('admin.kelolaproduk');
    Route::get('/admin/dashboard/kelola-keuangan', 'kelolaKeuangan')->name('admin.kelolakeuangan');
});

