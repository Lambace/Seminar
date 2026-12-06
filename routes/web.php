<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeminarDashboardController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\GuruPengujiController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\RekapController;

Route::get('/', [SeminarDashboardController::class, 'index'])->name('home');
Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
Route::get('/pengajuan/baru', [PengajuanController::class, 'create'])->name('pengajuan.create');
Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
Route::get('/penilaian/{id}', [PenilaianController::class, 'show'])->name('penilaian.show');
Route::post('/penilaian/{id}', [PenilaianController::class, 'store'])->name('penilaian.store');
Route::get('/hasil', [HasilController::class, 'index'])->name('hasil.index');
Route::get('/guru-penguji', [GuruPengujiController::class, 'index'])->name('guru.index');
Route::get('/dosen', [DosenController::class, 'index'])->name('dosen.index');
Route::get('/rekap', [RekapController::class, 'index'])->name('rekap.index');
Route::get('/arsip', [SeminarDashboardController::class, 'arsip'])->name('arsip.index');
Route::get('/panduan', [SeminarDashboardController::class, 'panduan'])->name('panduan.index');
Route::get('/profil', [SeminarDashboardController::class, 'profil'])->name('profil.index');
Route::get('/pembelian', fn() => view('pembelian.index'))->name('pembelian.index');
Route::get('/pengaturan', fn() => view('pengaturan.index'))->name('pengaturan.index');
Route::get('/rubrik', function () {
    return view('rubrik.index', ['kriteria' => config('rubrik.kriteria')]);
})->name('rubrik.index');

