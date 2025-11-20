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
use App\Http\Controllers\KeuanganController;
    use App\Http\Controllers\AuthController;
    use App\Http\Controllers\JasaController;
    use App\Models\Order;

    /*
    |--------------------------------------------------------------------------
    | HALAMAN UTAMA
    |--------------------------------------------------------------------------
    */
    Route::get('/', fn() => view('home'))->name('home');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | KATALOG
    |--------------------------------------------------------------------------
    */
    Route::prefix('dashboard/katalog')->group(function () {

        Route::get('/', [KatalogController::class, 'index'])
            ->name('dashboard.katalog');

        Route::get('/produk', [KatalogController::class, 'produk'])
            ->name('dashboard.katalog.produk');

        Route::get('/produk/detail/{id}', [KatalogController::class, 'produkDetail'])
            ->name('dashboard.katalog.produk.detail');

        Route::get('/jasa/{id}', [DetailJasaController::class, 'show'])
            ->name('dashboard.katalog.jasa.detail');

            Route::post('/beli/{id}', [KatalogController::class, 'beli'])
            ->middleware('auth')
            ->name('dashboard.katalog.beli');

            Route::post('/beli-jasa/{id}', [KeranjangController::class, 'beliJasa'])
            ->middleware('auth')
            ->name('dashboard.katalog.beli.jasa');


    });

    /*
    |--------------------------------------------------------------------------
    | KERANJANG
    |--------------------------------------------------------------------------
    */
    Route::prefix('dashboard/keranjang')->group(function () {

        Route::get('/', [KeranjangController::class, 'index'])
            ->name('dashboard.keranjang');

        Route::post('/tambah', [KeranjangController::class, 'tambah'])
            ->name('dashboard.keranjang.tambah');

        Route::post('/update/{id}', [KeranjangController::class, 'updateQty'])
            ->name('dashboard.keranjang.update');

        Route::delete('/hapus/{id}', [KeranjangController::class, 'hapus'])
            ->name('dashboard.keranjang.hapus');
    });

    /*
    |--------------------------------------------------------------------------
    | CHECKOUT
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard/checkout', [CheckoutController::class, 'show'])
        ->middleware('auth')
        ->name('dashboard.checkout');

    Route::post('/orders', [CheckoutController::class, 'store'])
        ->name('orders.store');

    Route::post('/dashboard/checkout/submit', [CheckoutController::class, 'submit'])
        ->name('dashboard.checkout.submit');

    /*
    |--------------------------------------------------------------------------
    | INVOICE
    |--------------------------------------------------------------------------
    */
    Route::get('/invoice/{id}', [InvoiceController::class, 'show'])
        ->name('invoice.show');

    Route::get('/invoice/{id}/download', [InvoiceController::class, 'download'])
        ->name('invoice.download');

    /*
    |--------------------------------------------------------------------------
    | FITUR LAIN
    |--------------------------------------------------------------------------
    */
    Route::get('dashboard/si-bot', fn() => view('dashboard.si-bot'))
        ->name('dashboard.si-bot');

    // Route::get('/dashboard/lacak-pesanan', function () {
    //     $orders = Order::orderBy('created_at', 'desc')->get();
    //     return view('dashboard.lacak-pesanan', compact('orders'));
    // })->name('dashboard.lacak-pesanan');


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

        // Route::get('/login', [AdminController::class, 'login'])
        //     ->name('admin.login');

        // Dashboard Admin harus pakai DashboardController agar data statistik masuk
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('admin.dashboard');



            // Kelola Jasa (INDEX + UPDATE ONLY)
        Route::get('/dashboard/kelola-jasa', [JasaController::class, 'index'])->name('admin.kelolajasa');

        // Update jasa
        Route::put('/dashboard/kelola-jasa/{id}', [JasaController::class, 'update'])->name('admin.jasa.update');

        // Toggle tersedia
        Route::post('/dashboard/kelola-jasa/toggle/{id}', [JasaController::class, 'toggleTersedia'])->name('admin.jasa.toggle');

        Route::post('/admin/produk/toggle/{id}', [ProductController::class, 'toggle'])->name('admin.produk.toggle');

        
        Route::get('/dashboard/kelola-produk', [AdminController::class, 'kelolaProduk'])
            ->name('admin.kelolaproduk');

        Route::delete('/produk/{id}', [ProductController::class, 'destroy'])
        ->name('produk.destroy');


        Route::get('/dashboard/kelola-keuangan', [KeuanganController::class, 'index'])
            ->name('admin.kelolakeuangan');

        Route::prefix('/dashboard')->group(function () {
            Route::get('/kelola-pesanan', [OrderController::class, 'index'])
                ->name('admin.kelolapesanan');

            Route::get('/kelola-pesanan/{id}', [OrderController::class, 'show'])
                ->name('order.show');

            Route::post('/kelola-pesanan/{id}/status', [OrderController::class, 'updateStatus'])
                ->name('order.updateStatus');

            Route::delete('/kelola-pesanan/{id}', [OrderController::class, 'destroy'])
                ->name('order.destroy');
        });

    });


    Route::middleware('auth')->group(function () {
        Route::post('/keranjang/tambah-produk', [KeranjangController::class, 'addProduk'])
            ->name('keranjang.addProduk');
    });




    // Halaman login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    // Proses login
    Route::post('/login', [AuthController::class, 'login']);

    // REGISTER PAGE
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard

    Route::get('/dashboard', [DashboardController::class,'index'])
        ->name('dashboard');

    Route::get('/product/varian/{id}', function($id) {
        return \App\Models\VarianProduk::where('produk_id', $id)->get();
    });

    Route::post('/keranjang/add', [KeranjangController::class, 'addProduk'])
        ->middleware('auth')
        ->name('keranjang.add');

