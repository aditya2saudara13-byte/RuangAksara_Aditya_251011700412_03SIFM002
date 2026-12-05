<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminBookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->get();
        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'required',
            'genre' => 'required',
            'price' => 'required|integer|min:0',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:10048',
        ]);

        $imagePath = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images'), $imagePath);

        Book::create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'publisher' => $validated['publisher'],
            'genre' => $validated['genre'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
        return view('admin.books.edit', compact('book'));
    }

    public function update(Request $request, string $id)
    {
        request()->validate([
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'required',
            'genre' => 'required',
            'price' => 'required|integer|min:0',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10048',
        ]);

        $book = Book::findOrFail($id);
        $imagePath = $book->image; // Default to existing image path

        if ($request->hasFile('image')) {
            $imagePath = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imagePath);
            $book->image = $imagePath;
        }
        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'genre' => $request->genre,
            'price' => $request->price,
            'description' => $request->description,
            "image" => $imagePath,
        ]);

        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil diubah.');
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        if ($book->image && file_exists(public_path('images/' . $book->image))) {
            unlink(public_path('images/' . $book->image));
        }
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil dihapus.');
    }

    public function exportPDF()
    {
        $books = Book::all();
        $pdf = \Pdf::loadView('admin.books.pdf', compact('books'))
        ->setPaper('a4', 'landscape')
        ->setOption([
            'chroot' => public_path(),
            'isRemoteEnabled' => true,
        ]);
        return $pdf->stream('books.pdf');
    }
}