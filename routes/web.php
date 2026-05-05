<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\Admin\BeritaController;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    });

    Route::resource('berita', BeritaController::class);
});

Route::resource('/guru', SekolahController::class);
Route::resource('/siswa', SiswaController::class);
Route::resource('/sekolah', SekolahController::class);

Route::get('/guruDelete/{id}', [SekolahController::class, 'guruDelete']) ->name ('guru.delete');
Route::get('/editGuru/{id}', [SekolahController::class, 'editGuru']) ->name ('guru.edit');
Route::post('/updateGuru/{id}', [SekolahController::class, 'updateGuru']) ->name ('guru.update');


Route::get('/siswaDelete/{id}', [SiswaController::class, 'siswaDelete'])->name('siswa.delete');
Route::get('/editSiswa/{id}', [SiswaController::class, 'editSiswa'])->name('siswa.edit');
Route::post('/updateSiswa/{id}', [SiswaController::class, 'updateSiswa'])->name('siswa.update');