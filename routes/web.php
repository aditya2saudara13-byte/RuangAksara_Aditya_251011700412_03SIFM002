<?php

use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.home');
});

Route::get('/about', function () {
    return view('page.about');
});

Route::get('/katalog', [BookController::class, 'index'])->name('book.index');
Route::get('/katalog/{id}', [BookController::class, 'show'])->name('book.show');

Route::get('/contact', function () {
    return view('page.contact');
});

route::get('/login', [LoginController::class, 'index'])->name('login');
route::post('/login', [LoginController::class, 'login'])->name('login.action');
route::get('/logout', [LoginController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('admin.home');
    })->name('home');

    Route::get('/users', [UserController::class, 'index'])->name('user.index');
    Route::get('/books/pdf', [AdminBookController::class, 'exportPDF'])->name('books.pdf');

    Route::resource('books', AdminBookController::class);
});
Route::get('/gas-seed', function () {
    \Illuminate\Support\Facades\Artisan::call('migrate:fresh --seed');
    \Illuminate\Support\Facades\Artisan::call('db:seed --class=BookSeeder --force');
    \Illuminate\Support\Facades\Artisan::call('db:seed --class=DatabaseSeeder --force');
    return 'Berhasil diisi semua!';
});