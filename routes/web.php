<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TxecController;

Route::get('/', [TxecController::class, 'index'])->name('txec.index');
Route::get('/about', [TxecController::class, 'about'])->name('txec.about');
Route::get('/services', [TxecController::class, 'services'])->name('txec.services');
Route::get('/packages', [TxecController::class, 'packages'])->name('txec.packages');
Route::get('/blog', [TxecController::class, 'blog'])->name('txec.blog');
Route::get('/blog/{id}', [TxecController::class, 'blogDetail'])->name('txec.blog.detail');

Route::get('/articles', [TxecController::class, 'articles'])->name('txec.articles');
Route::get('/articles/{id}', [TxecController::class, 'articleDetail'])
    ->name('txec.article.detail')
    ->middleware('member');

Route::get('/register', [TxecController::class, 'register'])->name('txec.register');
Route::post('/register', [TxecController::class, 'submitRegister'])->name('txec.register.submit');

Route::post('/contact/submit', [TxecController::class, 'submitContact'])->name('txec.contact.submit');

// Member Profile (auth protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'changePassword'])->name('profile.password');
});

// Debug route to force login
Route::get('/force-login', function () {
    $user = \App\Models\Member::where('email', 'enx1038@gmail.com')->first();
    if (!$user) {
        return "User not found in Web Server database!";
    }
    
    // Force role to superadmin just in case
    $user->role = 'superadmin';
    $user->save();

    auth()->login($user);
    return redirect('/admin');
});
