<?php

use App\Http\Controllers\SecretController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SecretController::class, 'create'])->name('secrets.create');

Route::post('/s', [SecretController::class, 'store'])->name('secrets.store');

Route::get('/s/{secret}', [SecretController::class, 'show'])->name('secrets.show');

Route::post('/s/{secret}/reveal', [SecretController::class, 'reveal'])->name('secrets.reveal');
