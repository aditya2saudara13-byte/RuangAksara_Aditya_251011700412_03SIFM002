@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')

<div class="mb-4 text-center">
    <h2 class="fw-bold">Katalog Buku</h2>
    <p class="text-muted">Koleksi novel serial Bumi karya Tere Liye</p>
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
    <div class="d-flex justify-content-center mt-5">
        {{ $books->links('pagination::bootstrap-5') }}
    </div>
</div>
@if ($books->isEmpty())
    <p class="text-center text-muted mt-4">Data buku belum tersedia. Jalankan seeder terlebih dahulu.</p>
@endif
@endsection