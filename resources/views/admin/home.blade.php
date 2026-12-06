@extends('admin.template')
@section('title', 'Dashboard')
@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-primary text-white h-100">
            <div class="card-body">
                <div class="small">Produk (Buku)</div>
                <div class="display-6 fw-bold">{{ $totalBooks }}</div>
                <a href="{{ route('admin.books.index') }}" class="stretched-link text-white small">Kelola produk</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-success text-white h-100">
            <div class="card-body">
                <div class="small">Artikel</div>
                <div class="display-6 fw-bold">{{ $totalArticles }}</div>
                <a href="{{ route('admin.articles.index') }}" class="stretched-link text-white small">Kelola artikel</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm bg-dark text-white h-100">
            <div class="card-body">
                <div class="small">Users</div>
                <div class="display-6 fw-bold">{{ $totalUsers }}</div>
                <a href="{{ route('admin.users.index') }}" class="stretched-link text-white small">Kelola user</a>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="mb-3">Menu Pengelolaan</h5>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-outline-primary">Profil Perusahaan</a>
            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-primary">Produk (Buku)</a>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-primary">Artikel</a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">Users</a>
            <a href="{{ route('admin.books.pdf') }}" class="btn btn-danger" target="_blank">Cetak Laporan Buku (PDF)</a>
        </div>
    </div>
</div>
@endsection