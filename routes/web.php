<?php

use App\Http\Controllers\QrCardController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
| Mode profil: dibuka lewat tautan biasa (Instagram, Google, ketik alamat).
| Mode pesan: scan QR meja/umum di /t/{qr_token}.
*/
Route::get('/', fn () => Inertia::render('Welcome'))->name('home');

Route::get('/admin/qr/print', QrCardController::class)->middleware('auth')->name('qr.print');
