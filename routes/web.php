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
    return redirect('/myadmin');
});

// ══════════════════════════════════════════════
//  CUSTOM ADMIN PANEL — /myadmin
// ══════════════════════════════════════════════
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ArticleAdminController;
use App\Http\Controllers\Admin\BlogAdminController;
use App\Http\Controllers\Admin\TagAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;

Route::prefix('myadmin')->name('custom.admin.')->middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Theme toggle (AJAX)
    Route::post('/theme', [AdminController::class, 'themeToggle'])->name('theme');

    // Website (Placeholder pages)
    Route::prefix('website')->name('website.')->group(function () {
        Route::get('/pages',      [AdminController::class, 'websitePages'])->name('pages');
        Route::get('/navigation', [AdminController::class, 'websiteNavigation'])->name('navigation');
        Route::get('/banners',    [AdminController::class, 'websiteBanners'])->name('banners');
        Route::get('/cta',        [AdminController::class, 'websiteCta'])->name('cta');
        Route::get('/media',      [AdminController::class, 'websiteMedia'])->name('media');
    });

    // Articles CRUD
    Route::prefix('articles')->name('articles.')->group(function () {
        Route::get('/',                   [ArticleAdminController::class, 'index'])->name('index');
        Route::get('/create',             [ArticleAdminController::class, 'create'])->name('create');
        Route::post('/',                  [ArticleAdminController::class, 'store'])->name('store');
        Route::get('/{article}/edit',     [ArticleAdminController::class, 'edit'])->name('edit');
        Route::put('/{article}',          [ArticleAdminController::class, 'update'])->name('update');
        Route::delete('/{article}',       [ArticleAdminController::class, 'destroy'])->name('destroy');
    });

    // Blog CRUD
    Route::prefix('blog')->name('blog.')->group(function () {
        Route::get('/',                   [BlogAdminController::class, 'index'])->name('index');
        Route::get('/create',             [BlogAdminController::class, 'create'])->name('create');
        Route::post('/',                  [BlogAdminController::class, 'store'])->name('store');
        Route::get('/{blogPost}/edit',    [BlogAdminController::class, 'edit'])->name('edit');
        Route::put('/{blogPost}',         [BlogAdminController::class, 'update'])->name('update');
        Route::delete('/{blogPost}',      [BlogAdminController::class, 'destroy'])->name('destroy');
    });

    // Tags
    Route::resource('tags', TagAdminController::class)->except(['create', 'show', 'edit']);

    // Categories
    Route::resource('categories', CategoryAdminController::class)->except(['create', 'show', 'edit']);
});
