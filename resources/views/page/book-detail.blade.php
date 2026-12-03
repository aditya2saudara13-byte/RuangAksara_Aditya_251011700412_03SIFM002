@extends('layouts.app')

@section('title', 'Detail Buku - ' . $book->title)

@section('content')
<div class="mb-4">
    <a href="{{ route('book.index') }}" class="btn btn-outline-dark btn-sm">
        &larr; Kembali ke Katalog Buku
    </a>
</div>
<div class="row justify-content-center g-4">

    <div class="col-md-5 col-lg-4">
        <div class="card shadow-sm border-0">
            <img src="{{ Str::startsWith($book->image, 'http') ? $book->image : asset('images/' . $book->image) }}"
                alt="{{ $book->title }}" class="img-fluid w-100"
                style="aspect-ratio: 2 / 3; object-fit: cover;">
        </div>
    </div>
    <div class="col-md-7 col-lg-6">
        <div class="card-body p-4">
            <div class="mb-2">
                <span class="badge bg-success mb-2">{{ $book->genre }}</span>
            </div>
            <div class="mb-2">
                <h2 class="card-title">{{ $book->title }}</h2>
                <p class="card-text">{{ $book->description }}</p>
            </div>

            <div class="mb-1">
                <small class="text-muted">Penulis : {{ $book->author }}</small>
            </div>
            <div class="mb-3">
                <small class="text-muted">Penerbit : {{ $book->publisher }}</small>
            </div>
            <h4 class="fw-bold btn-outline-dark">Rp {{ number_format($book->price, 0, ',', '.') }}</h4>
        </div>
    </div>
</div>
@endsection