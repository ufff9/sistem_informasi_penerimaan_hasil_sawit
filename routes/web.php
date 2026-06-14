<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetaniController;
use App\Http\Controllers\PanenController;
use App\Http\Controllers\TimbanganController;
use App\Http\Controllers\LaporanController; 

Route::get('/', function () {
    return view('landing');
});

/*
|--------------------------------------------------------------------------
| Dashboard & Admin Area
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // Petani
    Route::resource('petani', PetaniController::class);

    // Panen
    Route::resource('panen', PanenController::class);

    // Timbangan
    Route::resource('timbangan', TimbanganController::class);

    // Laporan
    Route::get('/laporan',
    [LaporanController::class,'index'])
    ->name('laporan.index');

Route::get('/laporan/pdf',
    [LaporanController::class,'pdf'])
    ->name('laporan.pdf');

    Route::get('/laporan/excel', [LaporanController::class,'excel'])
    ->name('laporan.excel');

});

/*
|--------------------------------------------------------------------------
| Auth Routes Breeze
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';