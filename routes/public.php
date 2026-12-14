<?php

use App\Http\Controllers\Public\PublicRsvpController;
use App\Http\Controllers\Public\PublicWeddingController;
use Illuminate\Support\Facades\Route;

// Endpoint para guardar la confirmación general desde landing (sin token)
Route::post('/public/rsvp/submit', [PublicRsvpController::class, 'submitGeneral'])->middleware('throttle:15,1')->name('public.rsvp.general');

// Endpoint para guardar la confirmación personalizada con token (soporta PUT y POST)
Route::match(['put', 'post'], '/public/rsvp/{token}', [PublicRsvpController::class, 'update'])->middleware('throttle:20,1')->name('public.rsvp.update');

// Ruta para ver la landing page con el token de confirmación
Route::get('/public/rsvp/{token}', [PublicWeddingController::class, 'showWithToken'])->name('public.wedding.rsvp');

// Endpoint para guardar o abrir pase en Google Wallet
use App\Http\Controllers\Public\PublicPassController;

Route::get('/public/pass/{code}/google-wallet', [PublicPassController::class, 'googleWallet'])->name('public.pass.google-wallet');
