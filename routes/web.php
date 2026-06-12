<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Articles
Route::get('/bai-viet/{slug}', [ArticleController::class, 'show'])->name('article.show');

// Categories
Route::get('/chu-de/{slug}', [CategoryController::class, 'show'])->name('category.show');

// Search
Route::get('/tim-kiem', [SearchController::class, 'index'])->name('search');

// Contact
Route::get('/lien-he', [ContactController::class, 'index'])->name('contact');
Route::post('/lien-he', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Admin Login (public)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware([AdminMiddleware::class])->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Articles CRUD
        Route::get('/bai-viet', [AdminArticleController::class, 'index'])->name('articles.index');
        Route::get('/bai-viet/them-moi', [AdminArticleController::class, 'create'])->name('articles.create');
        Route::post('/bai-viet', [AdminArticleController::class, 'store'])->name('articles.store');
        Route::get('/bai-viet/{article}/sua', [AdminArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/bai-viet/{article}', [AdminArticleController::class, 'update'])->name('articles.update');
        Route::delete('/bai-viet/{article}', [AdminArticleController::class, 'destroy'])->name('articles.destroy');

        // Categories CRUD
        Route::get('/chu-de', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/chu-de', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('/chu-de/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/chu-de/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');
    });
});
