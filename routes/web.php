<?php

use App\Http\Controllers\Front\ArticleController;
use App\Http\Controllers\Front\AuthController;
use App\Http\Controllers\Front\ForumController;
use App\Http\Controllers\Front\GameController;
use App\Http\Controllers\Front\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public Front Routes (Inertia + Vue.js)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/api/search', [HomeController::class, 'search'])->name('api.search');
Route::post('/newsletter', [HomeController::class, 'subscribeNewsletter'])->name('newsletter.subscribe');

// Editorial Sections (jeuxvideo.com structure)
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/news', fn () => app(ArticleController::class)->index(request(), 'news'))->name('articles.news');
Route::get('/tests', fn () => app(ArticleController::class)->index(request(), 'test'))->name('articles.tests');
Route::get('/soluces', fn () => app(ArticleController::class)->index(request(), 'astuce'))->name('articles.astuces');
Route::get('/videos', fn () => app(ArticleController::class)->index(request(), 'video'))->name('articles.videos');
Route::get('/tech', fn () => app(ArticleController::class)->index(request(), 'tech'))->name('articles.tech');
Route::get('/categorie/{slug}', [ArticleController::class, 'byCategory'])->name('categories.show');
Route::get('/plateforme/{slug}', [ArticleController::class, 'byPlatform'])->name('platforms.show');
Route::get('/article/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::post('/article/{slug}/comment', [ArticleController::class, 'postComment'])
    ->middleware('auth:web')
    ->name('articles.comment');

// Games
Route::get('/jeux', [GameController::class, 'index'])->name('games.index');
Route::get('/jeu/{slug}', [GameController::class, 'show'])->name('games.show');

// Forums
Route::get('/forums', [ForumController::class, 'index'])->name('forums.index');
Route::get('/forums/{slug}', [ForumController::class, 'show'])->name('forums.show');
Route::middleware('auth:web')->group(function () {
    Route::post('/forums', [ForumController::class, 'store'])->name('forums.store');
    Route::post('/forums/{slug}/reply', [ForumController::class, 'reply'])->name('forums.reply');
});

// Front Authentication
Route::middleware('guest:web')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:web')->name('logout');

// Admin Panel (Laravel Livewire)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', App\Livewire\Admin\Auth\Login::class)->name('login');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', App\Livewire\Admin\Dashboard::class)->name('dashboard');
        Route::get('/articles', App\Livewire\Admin\Articles\Index::class)->name('articles.index');
        Route::get('/games', App\Livewire\Admin\Games\Index::class)->name('games.index');
        Route::get('/categories', App\Livewire\Admin\Categories\Index::class)->name('categories.index');
        Route::get('/forums', App\Livewire\Admin\Forums\Index::class)->name('forums.index');
        Route::get('/settings', App\Livewire\Admin\Settings\Index::class)->name('settings.index');

        Route::post('/logout', function () {
            Auth::guard('admin')->logout();
            request()->session()->invalidate();
            request()->session()->regenerateToken();
            return redirect()->route('admin.login');
        })->name('logout');
    });
});
