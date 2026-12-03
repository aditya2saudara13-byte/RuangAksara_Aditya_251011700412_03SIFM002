<?php

use App\Http\Controllers\BookController;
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