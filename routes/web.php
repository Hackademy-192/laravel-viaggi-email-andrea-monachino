<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// homepage
Route::get('/', [PublicController::class, 'homepage'])->name('homepage');
// articoli homepage
Route::get('/article/{id}', [PublicController::class, 'show'])->name('article.show');
// index viaggi
Route::get('index', [PublicController::class, 'index'])->name('travels.index');
Route::get('/travels/{id}', [PublicController::class, 'trip'])->name('travels.trip');
// prenota il viaggio
Route::get('info', [PublicController::class, 'info'])->name('info');

// mail
Route::post('/send-email', [PublicController::class, 'send_email'])->name('send_email');
// thankyou mail
Route::get('/thank-you', [PublicController::class, 'thank_you'])->name('thank_you');
