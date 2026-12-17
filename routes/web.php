<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RekapController;

// Halaman Form Pengisian Buku Tamu (Publik)
Route::get('/tamu/create', function () {
    return view('tamu.create');
})->name('tamu.create');

Route::post('/tamu', [TamuController::class, 'store'])->name('tamu.store');

// Autentikasi Petugas
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Khusus Petugas (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/', [TamuController::class, 'index'])->name('tamu.index');
    Route::get('/rekap', [RekapController::class, 'index'])->name('tamu.rekap');
    Route::get('/tamu/{tamu}/edit', [TamuController::class, 'edit'])->name('tamu.edit');
    Route::put('/tamu/{tamu}', [TamuController::class, 'update'])->name('tamu.update');
    Route::patch('/tamu/{tamu}/status', [TamuController::class, 'updateStatus'])->name('tamu.updateStatus');
    Route::delete('/tamu/{tamu}', [TamuController::class, 'destroy'])->name('tamu.destroy');
});