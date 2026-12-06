<?php

use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\RekapController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/penilaian');

Route::get('/rubrik', function () {
    return view('rubrik.index', [
        'kriteria' => config('rubrik.kriteria'),
    ]);
})->name('rubrik.index');

Route::get('/penilaian', [PenilaianController::class, 'create'])
    ->name('penilaian.create');

Route::post('/penilaian', [PenilaianController::class, 'store'])
    ->name('penilaian.store');

Route::get('/rekap', [RekapController::class, 'index'])
    ->name('rekap.index');