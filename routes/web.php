<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TxecController;

Route::get('/', [TxecController::class, 'index'])->name('txec.index');
Route::get('/about', [TxecController::class, 'about'])->name('txec.about');
Route::get('/services', [TxecController::class, 'services'])->name('txec.services');
Route::get('/packages', [TxecController::class, 'packages'])->name('txec.packages');
Route::get('/register', [TxecController::class, 'register'])->name('txec.register');
Route::post('/contact/submit', [TxecController::class, 'submitContact'])->name('txec.contact.submit');
Route::post('/register/submit', [TxecController::class, 'submitRegister'])->name('txec.register.submit');
