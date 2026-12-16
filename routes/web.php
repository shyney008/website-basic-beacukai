
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TamuController;

Route::get('/', [TamuController::class, 'index'])->name('tamu.index');

Route::get('/tamu/create', function () {
    return view('tamu.create');
})->name('tamu.create');

Route::post('/tamu', [TamuController::class, 'store'])->name('tamu.store');

Route::patch('/tamu/{tamu}/status', [TamuController::class, 'updateStatus'])->name('tamu.updateStatus');

Route::delete('/tamu/{tamu}', [TamuController::class, 'destroy'])->name('tamu.destroy');
