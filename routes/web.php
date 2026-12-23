<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\QrCardController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

/*
| Mode profil: dibuka lewat tautan biasa (Instagram, Google, ketik alamat).
| Mode pesan: scan QR meja/umum di /t/{qr_token}.
*/
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/menu', [ShopController::class, 'menu'])->name('menu');

Route::get('/t/{token}', [OrderController::class, 'enter'])->where('token', '[A-Za-z0-9]{24}')->name('order.enter');
Route::get('/pesan', [OrderController::class, 'menu'])->name('order.menu');
Route::post('/pesan', [OrderController::class, 'store'])->middleware('throttle:8,1')->name('order.store');
Route::get('/pesanan/{code}', [OrderController::class, 'show'])->name('order.show');

Route::get('/admin/qr/print', QrCardController::class)->middleware('auth')->name('qr.print');
