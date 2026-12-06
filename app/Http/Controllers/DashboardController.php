<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Book;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.home', [
            'totalBooks'    => Book::count(),
            'totalArticles' => Article::count(),
            'totalUsers'    => User::count(),
        ]);
    }
}