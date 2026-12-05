<?php

namespace App\Http\Controllers;

use App\Models\Book;

class BookController extends Controller
{
    //
    public function index()
    {
        $books = Book::paginate(8);
        return view('page.book', compact('books'));
    }

    public function show($id)
    {
        $book = Book::findOrFail($id);
        return view('page.book-detail', compact('book'));
    }
}