<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tamu/create', function () {
    return view('tamu.create');
})->name('tamu.create');

Route::get('/tamu', function () {
    return view('tamu.index');
})->name('tamu.index');

// Route sementara untuk form
Route::post('/tamu', function () {
    return redirect()
        ->route('tamu.create')
        ->with('success', 'Form berhasil dikirim (uji coba).');
})->name('tamu.store');