@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')

<div class="mb-4 text-center">
    <h2 class="fw-bold">Katalog Buku</h2>
    <p class="text-muted">Koleksi novel serial Bumi karya Tere Liye</p>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <form action="{{ route('book.index') }}" method="GET" class="d-flex gap-2 mb-3">
            @if ($genre !== '')
                <input type="hidden" name="genre" value="{{ $genre }}">
            @endif
            <input type="text" name="q" value="{{ $search }}" class="form-control form-control-lg"
                placeholder="Cari judul, penulis, atau penerbit...">
            <button type="submit" class="btn btn-dark px-4">Cari</button>
        </form>

        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('book.index', array_filter(['q' => $search])) }}"
                class="btn rounded-pill {{ $genre === '' ? 'btn-dark' : 'btn-outline-dark' }}">Semua</a>
            @foreach ($genres as $g)
                <a href="{{ route('book.index', array_filter(['q' => $search, 'genre' => $g])) }}"
                    class="btn rounded-pill {{ $genre === $g ? 'btn-dark' : 'btn-outline-dark' }}">{{ $g }}</a>
            @endforeach
        </div>

        <div class="text-muted">
            Menampilkan {{ $books->total() }} buku
            @if ($search !== '' || $genre !== '')
                &middot; <a href="{{ route('book.index') }}" class="text-decoration-none">Reset</a>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    @foreach ($books as $book)
    <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="card h-100 shadow-sm border-0">
            <img src="{{ Str::startsWith($book->image, 'http') ? $book->image : asset('images/' . $book->image) }}"
                alt="{{ $book->title }}" class="card-img-top"
                style="aspect-ratio: 2 / 3; object-fit: cover;">
            <div class="card-body">
                <span class="badge bg-success mb-2">{{ $book->genre }}</span>
                <h5 class="card-title">{{ $book->title }}</h5>
                <p class="card-text mb-1"><small class="text-muted">{{ $book->author }}</small></p>
                <p class="card-text"><small class="text-muted">{{ $book->publisher }}</small></p>
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <div class="fw-bold btn-outline-dark mb-2">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                <a href="{{ route('book.show', $book->id) }}" class="btn btn-outline-dark w-100">Lihat Detail</a>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="d-flex justify-content-center mt-5">
    {{ $books->links('pagination::bootstrap-5') }}
</div>

@if ($books->isEmpty())
    @if ($search !== '' || $genre !== '')
        <p class="text-center text-muted mt-4">Buku yang Anda cari tidak ditemukan.</p>
    @else
        <p class="text-center text-muted mt-4">Data buku belum tersedia. Jalankan seeder terlebih dahulu.</p>
    @endif
@endif
@endsection