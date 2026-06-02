<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeasiswaController;

Route::get('/', function () {
    return redirect()->route('beasiswa.syarat');
});

Route::get('/syarat', [BeasiswaController::class, 'index'])->name('beasiswa.syarat');
Route::get('/daftar', [BeasiswaController::class, 'create'])->name('beasiswa.daftar');
Route::post('/daftar', [BeasiswaController::class, 'store'])->name('beasiswa.store');
Route::get('/hasil', [BeasiswaController::class, 'hasil'])->name('beasiswa.hasil');
