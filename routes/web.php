
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PegawaiController;

// Halaman utama / daftar pegawai
Route::get('/pegawai', [PegawaiController::class, 'index']);

// Halaman tambah pegawai
Route::get('/pegawai/create', [PegawaiController::class, 'createView']);

// Proses menyimpan data pegawai
Route::post('/pegawai', [PegawaiController::class, 'create']);
