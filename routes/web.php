<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
| Mode profil: dibuka lewat tautan biasa (Instagram, Google, ketik alamat).
| Mode pesan (scan QR meja/umum di /t/{qr_token}) menyusul di fase 1.
*/
Route::get('/', fn () => Inertia::render('Welcome'))->name('home');
