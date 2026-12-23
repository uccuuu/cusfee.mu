<?php

use App\Http\Controllers\QrCardController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

/*
| Mode profil: dibuka lewat tautan biasa (Instagram, Google, ketik alamat).
| Mode pesan: scan QR meja/umum di /t/{qr_token}.
*/
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/menu', [ShopController::class, 'menu'])->name('menu');

Route::get('/admin/qr/print', QrCardController::class)->middleware('auth')->name('qr.print');
