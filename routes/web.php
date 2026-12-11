<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', [MahasiswaController::class, 'index']);

Route::post('/simpan', [MahasiswaController::class, 'simpan']);

Route::get('/hasil', [MahasiswaController::class, 'hasil']);