<?php

// MODUL: Kategori Menu (Issue #1)
// Route AKTIF.

use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])->name('kategori.edit');
