<?php

use App\Http\Controllers\PesertaController;
use Illuminate\Support\Facades\Route;

// Menampilkan halaman utama
Route::get('/', [PesertaController::class, 'index']);

// Menyimpan atau mengupdate data
Route::post('/simpan', [PesertaController::class, 'store']);

// AJAX Kabupaten
Route::post('/get-kabupaten', [PesertaController::class, 'getKabupaten']);