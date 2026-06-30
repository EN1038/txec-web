<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TxecController;

// Redirects for root paths to default locale (th)
Route::get('/', function () { return redirect('/th'); });
Route::get('/register', function () { return redirect('/th/register'); });
Route::get('/about', function () { return redirect('/th/about'); });
Route::get('/services', function () { return redirect('/th/services'); });
Route::get('/packages', function () { return redirect('/th/packages'); });
Route::get('/activity', function () { return redirect('/th/activity'); });
Route::get('/blog', function () { return redirect('/th/activity'); });
Route::get('/articles', function () { return redirect('/th/articles'); });
Route::get('/contact', function () { return redirect('/th/about#contact'); });
// Locale-prefixed routes
Route::prefix('{locale}')->middleware('set.locale')->where(['locale' => 'th|en'])->group(function () {
    Route::get('/', [TxecController::class, 'index'])->name('txec.index');
    Route::get('/privacy', function () { return view('txec.privacy'); })->name('txec.privacy');
    Route::get('/about', [TxecController::class, 'about'])->name('txec.about');
    Route::get('/services', [TxecController::class, 'services'])->name('txec.services');
    Route::get('/packages', [TxecController::class, 'packages'])->name('txec.packages');
    Route::get('/activity', [TxecController::class, 'blog'])->name('txec.blog');
    Route::get('/activity/{id}', [TxecController::class, 'blogDetail'])->name('txec.blog.detail');
    Route::get('/download-resource', [TxecController::class, 'downloadResource'])->name('txec.download');

    Route::get('/articles', [TxecController::class, 'articles'])->name('txec.articles');
    Route::get('/articles/{id}', [TxecController::class, 'articleDetail'])->name('txec.article.detail');
    
    Route::get('/news', [TxecController::class, 'news'])->name('txec.news');
    Route::get('/news/{id}', [TxecController::class, 'newsDetail'])->name('txec.news.detail');

    Route::get('/register', [TxecController::class, 'register'])->name('txec.register');
    Route::post('/register', [TxecController::class, 'submitRegister'])->name('txec.register.submit');
    Route::post('/register/verify-otp', [TxecController::class, 'verifyOtp'])->name('txec.register.verify-otp');
    Route::post('/register/resend-otp', [TxecController::class, 'resendOtp'])->name('txec.register.resend-otp');

    Route::post('/password/send-otp', [TxecController::class, 'sendResetOtp'])->name('txec.password.send-otp');
    Route::post('/password/reset-otp', [TxecController::class, 'resetPasswordWithOtp'])->name('txec.password.reset-otp');

    Route::post('/contact/submit', [TxecController::class, 'submitContact'])->name('txec.contact.submit');
    Route::post('/comment/submit/{type}/{id}', [TxecController::class, 'submitComment'])->name('txec.comment.submit');
    
    // Dynamic Pages
    Route::post('/{slug}/submit', [TxecController::class, 'submitPageForm'])->name('txec.page.submit');
    Route::get('/{slug}', [TxecController::class, 'showPage'])->name('txec.page');
});

// Member Profile (auth protected)
Route::middleware(['auth', 'set.locale'])->group(function () {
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
use App\Http\Controllers\Admin\ActivityAdminController;
use App\Http\Controllers\Admin\NewsAdminController;
use App\Http\Controllers\Admin\TagAdminController;
use App\Http\Controllers\Admin\CategoryAdminController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\MemberAdminController;
use App\Http\Controllers\Admin\FormAdminController;
use App\Http\Controllers\Admin\CustomFieldAdminController;

Route::prefix('myadmin')->name('custom.admin.')->group(function () {
    // Admin Authentication Routes
    Route::get('/login', [\App\Http\Controllers\Admin\AdminLoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Admin\AdminLoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [\App\Http\Controllers\Admin\AdminLoginController::class, 'logout'])->name('logout');
});

Route::prefix('myadmin')->name('custom.admin.')->middleware(['auth', 'admin'])->group(function () {
    // Dashboard
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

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

    // News CRUD
    Route::prefix('news')->name('news.')->group(function () {
        Route::get('/',                   [NewsAdminController::class, 'index'])->name('index');
        Route::get('/create',             [NewsAdminController::class, 'create'])->name('create');
        Route::post('/',                  [NewsAdminController::class, 'store'])->name('store');
        Route::get('/{news}/edit',        [NewsAdminController::class, 'edit'])->name('edit');
        Route::put('/{news}',             [NewsAdminController::class, 'update'])->name('update');
        Route::delete('/{news}',          [NewsAdminController::class, 'destroy'])->name('destroy');
    });

    // Activity CRUD
    Route::prefix('activity')->name('blog.')->group(function () {
        Route::get('/',                   [ActivityAdminController::class, 'index'])->name('index');
        Route::get('/create',             [ActivityAdminController::class, 'create'])->name('create');
        Route::post('/',                  [ActivityAdminController::class, 'store'])->name('store');
        Route::post('/{blogPost}/toggle-featured', [ActivityAdminController::class, 'toggleFeatured'])->name('toggle-featured');
        Route::get('/{blogPost}/edit',    [ActivityAdminController::class, 'edit'])->name('edit');
        Route::put('/{blogPost}',         [ActivityAdminController::class, 'update'])->name('update');
        Route::delete('/{blogPost}',      [ActivityAdminController::class, 'destroy'])->name('destroy');
    });

    // Tags
    Route::resource('tags', TagAdminController::class)->except(['create', 'show', 'edit']);

    // Categories
    Route::resource('categories', CategoryAdminController::class)->except(['create', 'show', 'edit']);

    // Authors
    Route::resource('authors', App\Http\Controllers\Admin\AuthorAdminController::class)->except(['show']);

    // Members
    Route::prefix('members')->name('members.')->group(function () {
        Route::get('/history', [MemberAdminController::class, 'history'])->name('history');
    });
    // Site Settings
    Route::get('/settings', [App\Http\Controllers\Admin\SiteSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\Admin\SiteSettingController::class, 'update'])->name('settings.update');

    // Users
    Route::resource('users', UserAdminController::class)->except(['show']);

    Route::resource('members', MemberAdminController::class)->except(['show']);

    // Packages
    Route::resource('packages', App\Http\Controllers\Admin\PackageAdminController::class)->except(['show']);

    // Forms & Custom Fields
    Route::get('forms/{form}/builder', [FormAdminController::class, 'builder'])->name('forms.builder');
    Route::resource('forms', FormAdminController::class)->except(['create', 'show', 'edit']);
    
    // Pages
    Route::resource('pages', App\Http\Controllers\Admin\PageAdminController::class)->except(['show']);
    
    // Menus
    Route::get('menus/{menu}/builder', [App\Http\Controllers\Admin\MenuAdminController::class, 'builder'])->name('menus.builder');
    Route::post('menus/{menu}/update-items', [App\Http\Controllers\Admin\MenuAdminController::class, 'updateItems'])->name('menus.update_items');
    Route::resource('menus', App\Http\Controllers\Admin\MenuAdminController::class)->except(['create', 'show', 'edit']);
    
    // Form Submissions
    Route::resource('form_submissions', App\Http\Controllers\Admin\FormSubmissionAdminController::class)->only(['index', 'show', 'destroy']);
    Route::resource('forms.custom-fields', CustomFieldAdminController::class)->only(['store', 'update', 'destroy']);
});
