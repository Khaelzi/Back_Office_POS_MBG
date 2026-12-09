<?php

// MODUL: Biaya Operasional (Issue #8)
// Route AKTIF.

use App\Http\Controllers\BiayaController;
use Illuminate\Support\Facades\Route;

Route::get('/biaya', [BiayaController::class, 'index'])->name('biaya.index');
Route::get('/biaya/{id}/edit', [BiayaController::class, 'edit'])->name('biaya.edit');
