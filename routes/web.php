<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rute Autentikasi Kustom
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Grup Rute Admin (Terlindungi Middleware Admin)
Route::middleware(['admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');

    // CRUD Produk
    Route::get('/admin/produk', [ProdukController::class, 'index'])->name('admin.produk.index');
    Route::get('/admin/produk/create', [ProdukController::class, 'create'])->name('admin.produk.create');
    Route::post('/admin/produk', [ProdukController::class, 'store'])->name('admin.produk.store');
    Route::get('/admin/produk/{id_produk}/edit', [ProdukController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/admin/produk/{id_produk}', [ProdukController::class, 'update'])->name('admin.produk.update');
    Route::delete('/admin/produk/{id_produk}', [ProdukController::class, 'destroy'])->name('admin.produk.destroy');

    // Kelola Transaksi
    Route::get('/admin/transaksi', [TransaksiController::class, 'index'])->name('admin.transaksi.index');
    Route::get('/admin/transaksi/{id_transaksi}', [TransaksiController::class, 'show'])->name('admin.transaksi.show');
    Route::put('/admin/transaksi/{id_transaksi}/status', [TransaksiController::class, 'updateStatus'])->name('admin.transaksi.update_status');

    // Laporan Penjualan
    Route::get('/admin/laporan', [LaporanController::class, 'index'])->name('admin.laporan.index');
    Route::get('/admin/laporan/print', [LaporanController::class, 'print'])->name('admin.laporan.print');
});

// Grup Rute User (Terlindungi Middleware User)
Route::middleware(['user'])->group(function () {
    Route::get('/user', [UserController::class, 'index'])->name('user.dashboard');

    // Keranjang Belanja (Session Cart)
    Route::get('/user/cart', [CartController::class, 'index'])->name('user.cart.index');
    Route::post('/user/cart', [CartController::class, 'store'])->name('user.cart.store');
    Route::put('/user/cart/{id_produk}', [CartController::class, 'update'])->name('user.cart.update');
    Route::delete('/user/cart/{id_produk}', [CartController::class, 'destroy'])->name('user.cart.destroy');
    Route::post('/user/cart/clear', [CartController::class, 'clear'])->name('user.cart.clear');

    // Checkout Pemesanan
    Route::get('/user/checkout', [CheckoutController::class, 'showCheckout'])->name('user.checkout.show');
    Route::post('/user/checkout', [CheckoutController::class, 'processCheckout'])->name('user.checkout.process');
});
