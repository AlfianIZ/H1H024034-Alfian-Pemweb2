<?php

use App\Http\Controllers\InfoController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\MahasiswaWebController;
use App\Http\Controllers\MatakuliahController;
use Illuminate\Support\Facades\Route;

Route::get('/', [InfoController::class, 'beranda']);
Route::get('/salam', [InfoController::class, 'salam']);
Route::get('/mahasiswa/{nim}', [InfoController::class, 'mahasiswa']);
Route::get('/matakuliah/{kode?}', [InfoController::class, 'matakuliah']);
Route::get('/semester/{angka}', [InfoController::class, 'semester'])->whereNumber('angka');

Route::get('/data-mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
Route::get('/data-mahasiswa/{nim}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');

Route::get('/cari-mahasiswa', [MahasiswaController::class, 'cari']);

// Route Matakuliah
Route::get('/data-matakuliah', [MatakuliahController::class, 'index'])->name('matakuliah.index');
Route::get('/data-matakuliah/{kode}', [MatakuliahController::class, 'show'])->name('matakuliah.show');
Route::get('/mahasiswa-data', [MahasiswaWebController::class, 'index'])->name('mahasiswa.data');
Route::get('/mahasiswa-data/top-tk', [MahasiswaWebController::class, 'topTeknikKomputer'])->name('mahasiswa.top_tk');
Route::get('/mahasiswa-data/{nim}', [MahasiswaWebController::class, 'show'])->name('mahasiswa.data.show');
