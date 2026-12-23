<?php

use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OpsiMenuController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\StokKeluarController;
use App\Http\Controllers\BahanMakananController;
use App\Http\Controllers\OrderController;
use App\Http\Middleware\CekLogin;
use Illuminate\Support\Facades\Route;

// Halaman login (mendukung URL / dan /login dengan method GET)
Route::get('/', [LoginController::class, 'index'])->name('login');
Route::get('/login', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');


// Halaman untuk yang sudah login
Route::middleware(CekLogin::class)->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/admin-panel', [AdminPanelController::class, 'index'])->name('dashboard');

    // Kategori Menu
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // Menu
    Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');
    Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
    Route::put('/menu/{id}', [MenuController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');

    // Supplier
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
    Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
    Route::put('/supplier/{id}', [SupplierController::class, 'update'])->name('supplier.update');
    Route::delete('/supplier/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

    // Opsi Menu
    Route::get('/opsi-menu', [OpsiMenuController::class, 'index'])->name('opsi.index');
    Route::post('/opsi-menu', [OpsiMenuController::class, 'store'])->name('opsi.store');
    Route::put('/opsi-menu/{id}', [OpsiMenuController::class, 'update'])->name('opsi.update');
    Route::delete('/opsi-menu/{id}', [OpsiMenuController::class, 'destroy'])->name('opsi.destroy');
    // Supaya link lama di sidebar tetap jalan
    Route::redirect('/opsi_menu', '/opsi-menu')->name('opsi_menu.index');

    // Lainnya
    Route::get('/stok_masuk', [StokMasukController::class, 'index'])->name('stok_masuk.index');
    Route::get('/stok_keluar', [StokKeluarController::class, 'index'])->name('stok_keluar.index');
    Route::get('/bahan_makanan', [BahanMakananController::class, 'index'])->name('bahan_makanan.index');
    Route::get('/order', [OrderController::class, 'index'])->name('order.index');
});