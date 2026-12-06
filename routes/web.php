<?php

use App\Http\Controllers\AdminArticleController;
use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AdminCompanyProfileController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Models\Article;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Route;

// ===== Halaman publik =====
Route::get('/', function () {
    return view('page.home', [
        'articles' => Article::latest()->take(3)->get(),
    ]);
});

Route::get('/about', function () {
    return view('page.about', ['profile' => CompanyProfile::current()]);
});

Route::get('/katalog', [BookController::class, 'index'])->name('book.index');
Route::get('/katalog/{id}', [BookController::class, 'show'])->name('book.show');

Route::get('/artikel', [ArticleController::class, 'index'])->name('article.index');
Route::get('/artikel/{id}', [ArticleController::class, 'show'])->name('article.show');

Route::get('/contact', function () {
    return view('page.contact', ['profile' => CompanyProfile::current()]);
});

// ===== Authentication (manual, session) =====
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.action');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ===== Halaman admin (middleware auth) =====
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');

    Route::get('/books/pdf', [AdminBookController::class, 'exportPDF'])->name('books.pdf');
    Route::resource('books', AdminBookController::class)->except('show');

    Route::resource('articles', AdminArticleController::class)->except('show');
    Route::resource('users', AdminUserController::class)->except('show');

    Route::get('/profile', [AdminCompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AdminCompanyProfileController::class, 'update'])->name('profile.update');
});