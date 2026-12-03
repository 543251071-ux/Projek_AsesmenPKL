<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\KunjunganController;

Route::resource('siswa', SiswaController::class);
Route::resource('obat', ObatController::class);
Route::resource('kunjungan', KunjunganController::class);

Route::get('/', function () {
    return view('welcome');
});
