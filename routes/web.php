<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\PembelianController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\RoleMiddleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ====================================================
// 1. RUTE PUBLIK (Bisa Diakses Siapa Saja)
// ====================================================
Route::get('/', fn() => view('landing'))->name('landing');
Route::get('/produk', [ProdukController::class, 'index'])->name('user.produk.index');

// Rute Kontak (Dipindahkan ke sini agar rapi)
Route::get('/kontak', function () {
    return view('user.kontak.index');
})->name('kontak');


// ====================================================
// 2. RUTE OTENTIKASI (Login/Register)
// ====================================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotForm'])
    ->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
    ->name('password.email');


// ====================================================
// 3. RUTE ADMIN (Hanya Role Admin)
// ====================================================
Route::middleware(['auth', AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Produk
    Route::resource('produk', ProdukController::class)->names([
        'index' => 'produk.index',
        'create' => 'produk.create',
        'store' => 'produk.store',
        'show' => 'produk.show',
        'edit' => 'produk.edit',
        'update' => 'produk.update',
        'destroy' => 'produk.destroy',
    ]);

    // Kelola Transaksi
    Route::get('/pesanan', [PembelianController::class, 'adminPesanan'])->name('pesanan.index'); // Opsi 1
    Route::get('/transaksi', [PembelianController::class, 'adminIndex'])->name('transaksi.index'); // Opsi 2 (Utama)
    Route::get('/transaksi/{id}', [PembelianController::class, 'detailAdmin'])->name('transaksi.detail');
    Route::post('/transaksi/update-status/{id}', [PembelianController::class, 'updateStatus'])->name('transaksi.updateStatus');

    // Manajemen User
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.delete');
});


// ====================================================
// 4. RUTE USER (Hanya Role User Login)
// ====================================================
Route::middleware(['auth', RoleMiddleware::class . ':user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // Dashboard User
        Route::get('/dashboard', [ProdukController::class, 'userDashboard'])->name('dashboard');

        // Detail Produk
        Route::get('/produk/detail/{id}', [ProdukController::class, 'detail'])->name('produk.detail');

        // Keranjang Belanja
        Route::prefix('keranjang')->group(function () {
            Route::get('/', [KeranjangController::class, 'index'])->name('keranjang.index');
            Route::post('/add', [KeranjangController::class, 'store'])->name('keranjang.add');
            Route::post('/remove', [KeranjangController::class, 'remove'])->name('keranjang.remove');
            Route::post('/update', [KeranjangController::class, 'update'])->name('keranjang.update');
            Route::post('/store', [KeranjangController::class, 'store'])->name('keranjang.store');
        });

        // Checkout & Pembelian
        Route::get('/pembelian', [PembelianController::class, 'showPembelian'])->name('pembelian.index');
        Route::post('/pembelian', [PembelianController::class, 'store'])->name('pembelian.store');
        Route::get('/pembelian/{id}', [PembelianController::class, 'detail'])->name('pembelian.show');

        // Riwayat Transaksi
        Route::get('/riwayat-transaksi', [PembelianController::class, 'riwayat'])->name('transaksi.riwayat');

        // Upload Bukti Pembayaran
        Route::post('/pembayaran/upload/{id}', [PembelianController::class, 'uploadBukti'])->name('pembelian.upload');
});
