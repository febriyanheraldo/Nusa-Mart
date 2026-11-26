<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisteredController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Seller\StoreController;
use App\Http\Controllers\Seller\ProductController as SellerProductController;
use App\Http\Controllers\CustomerController;
use App\Models\Product;

// ==========================================
// 1. PUBLIC / FRONTEND ROUTES
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/flash-sale', [HomeController::class, 'flashSale'])->name('flash-sale');
Route::get('/gratis-ongkir', [HomeController::class, 'gratisOngkir'])->name('gratis-ongkir');
Route::get('/lacak-pesanan', [CustomerController::class, 'lacak'])->name('lacak-pesanan');
Route::get('/kategori', [HomeController::class, 'kategori'])->name('kategori');
Route::post('/checkout', [CustomerController::class, 'checkout'])->name('customer.checkout');

// ==========================================
// 2. GUEST ROUTES (LOGIN & REGISTER)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredController::class, 'create'])->name('register');
    Route::post('register', [RegisteredController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// ==========================================
// 3. AUTHENTICATED ROUTES
// ==========================================
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/profil', [CustomerController::class, 'profil'])->name('profil');
    Route::put('/profil/update', [CustomerController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/password', [CustomerController::class, 'updatePassword'])->name('profile.password');

    // Central Redirect berdasarkan Role Pengguna
    Route::get('/dashboard', function () {
        $role = auth()->user()->role;

        return match ($role) {
            'admin'  => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.dashboard'),
            default  => redirect()->route('home'),
        };
    })->name('dashboard');

    // ==========================================
    // RUTE ADMIN DASHBOARD & KELOLA ESCROW / RESI
    // ==========================================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        Route::get('/toko', [AdminDashboardController::class, 'toko'])->name('toko');
        Route::post('/toko/{store}/toggle-status', [AdminDashboardController::class, 'toggleStoreStatus'])->name('toko.toggle');
        Route::post('/user/{user}/toggle-status', [AdminDashboardController::class, 'toggleUserStatus'])->name('user.toggle');

        Route::get('/resi', [AdminDashboardController::class, 'resi'])->name('resi');
        Route::post('/resi/{order}/update', [AdminDashboardController::class, 'updateResiAdmin'])->name('resi.update');

        Route::get('/val', [AdminDashboardController::class, 'val'])->name('val');
        Route::post('/val/{order}/approve', [AdminDashboardController::class, 'approvePayment'])->name('val.approve');
        Route::post('/val/{order}/reject', [AdminDashboardController::class, 'rejectPayment'])->name('val.reject');
        Route::post('/order/{order}/disburse', [AdminDashboardController::class, 'disburseEscrow'])->name('order.disburse');
    });

    // ==========================================
    // RUTE SELLER DASHBOARD & LOGIKA TOKO
    // ==========================================
    Route::middleware('role:seller')->prefix('seller')->name('seller.')->group(function () {

        // 1. Pendaftaran Toko (Bisa diakses jika seller belum punya toko)
        Route::get('/store/create', [StoreController::class, 'create'])->name('store.create');
        Route::post('/store', [StoreController::class, 'store'])->name('store.store');

        // 2. Rute Khusus Seller yang SUDAH memiliki Toko (Protected by has_store middleware)
        Route::middleware('has_store')->group(function () {
            // Dashboard Seller
            Route::get('/dashboard', [StoreController::class, 'dashboard'])->name('dashboard');

            // Pengaturan Profil Toko
            Route::get('/toko/edit', [StoreController::class, 'edit'])->name('toko.edit');
            Route::put('/toko/update', [StoreController::class, 'update'])->name('toko.update');

            // Fitur Export & Import Excel Produk Toko
            Route::get('/produk1/export-excel', [SellerProductController::class, 'exportExcel'])->name('produk1.export-excel');
            Route::get('/produk1/template-excel', [SellerProductController::class, 'templateExcel'])->name('produk1.template-excel');
            Route::post('/produk1/import-excel', [SellerProductController::class, 'importExcel'])->name('produk1.import-excel');

            // Fitur Export PDF & Cetak Label QR Produk Toko
            Route::get('/produk1/export-pdf', [SellerProductController::class, 'exportPdf'])->name('produk1.export-pdf');
            Route::get('/produk1/{product}/label-pdf', [SellerProductController::class, 'printLabel'])->name('produk1.label-pdf');

            // Aliases for export/import without '1'
            Route::get('/produk/export-excel', [SellerProductController::class, 'exportExcel'])->name('produk.export-excel');
            Route::get('/produk/template-excel', [SellerProductController::class, 'templateExcel'])->name('produk.template-excel');
            Route::post('/produk/import-excel', [SellerProductController::class, 'importExcel'])->name('produk.import-excel');
            Route::get('/produk/export-pdf', [SellerProductController::class, 'exportPdf'])->name('produk.export-pdf');
            Route::get('/produk/{product}/label-pdf', [SellerProductController::class, 'printLabel'])->name('produk.label-pdf');

            // CRUD Katalog Produk Seller
            Route::get('/produk1', [SellerProductController::class, 'index'])->name('produk1');
            Route::get('/produk1/create', [SellerProductController::class, 'create'])->name('produk1.create');
            Route::get('/produk1/{product}', [SellerProductController::class, 'show'])->name('produk1.show');
            Route::post('/produk1', [SellerProductController::class, 'store'])->name('produk1.store');
            Route::get('/produk1/{product}/edit', [SellerProductController::class, 'edit'])->name('produk1.edit');
            Route::put('/produk1/{product}', [SellerProductController::class, 'update'])->name('produk1.update');
            Route::delete('/produk1/{product}', [SellerProductController::class, 'destroy'])->name('produk1.destroy');

            // Alias fallback 'seller.produk.*'
            Route::get('/produk', [SellerProductController::class, 'index'])->name('produk');
            Route::get('/produk/create', [SellerProductController::class, 'create'])->name('produk.create');
            Route::get('/produk/{product}', [SellerProductController::class, 'show'])->name('produk.show');
            Route::post('/produk', [SellerProductController::class, 'store'])->name('produk.store');
            Route::get('/produk/{product}/edit', [SellerProductController::class, 'edit'])->name('produk.edit');
            Route::put('/produk/{product}', [SellerProductController::class, 'update'])->name('produk.update');
            Route::delete('/produk/{product}', [SellerProductController::class, 'destroy'])->name('produk.destroy');

            // Update Resi Pengiriman oleh Seller
            Route::post('/order/{order}/resi', [StoreController::class, 'updateResi'])->name('order.resi');

            // Fitur Dompet & Ulasan Toko
            Route::get('/dompet', [StoreController::class, 'dompet'])->name('dompet');
            Route::get('/ulasan', [StoreController::class, 'ulasan'])->name('ulasan');
        });
    });
});
