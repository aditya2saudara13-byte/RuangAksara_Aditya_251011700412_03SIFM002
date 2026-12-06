@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

    <!-- Hero Banner Section -->
    <div class="hero-section mb-5 position-relative rounded shadow-sm overflow-hidden" style="background-image: url('{{ asset('images/backround.jpg') }}'); background-size: cover; background-position: center; height: 400px;">
        
        <!-- Efek Gelap (Overlay) agar tulisan putih terbaca -->
        <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark" style="opacity: 0.6;"></div>
        
        <!-- Konten Tulisan di Tengah Banner -->
        <div class="position-relative w-100 h-100 d-flex flex-column justify-content-center align-items-center text-center text-white p-4">
            <h1 class="fw-bold display-5 mb-3">Temukan Buku Favoritmu<br>di RuangAksara</h1>
            <p class="lead mb-4">Ruang untuk menemukan bacaan favoritmu, kapan saja dan di mana saja.</p>
            <a class="btn btn-outline-light btn-lg px-4 rounded-pill" href="{{ url('/katalog') }}">Lihat Katalog Buku</a>
        </div>
    </div>

    <!-- Tiga Kartu Layanan (Kode Asli Anda yang Dirapikan) -->
    <div class="row g-4 mt-2 text-center">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 bg-light">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3">Koleksi Pilihan</h5>
                    <p class="card-text text-muted">Beragam novel dan buku bacaan, termasuk koleksi lengkap serial Bumi karya Tere Liye.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 bg-light">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3">Belanja Online</h5>
                    <p class="card-text text-muted">Lihat katalog, bandingkan harga, dan pilih buku yang kamu suka langsung dari rumah.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0 bg-light">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3">Layanan Ramah</h5>
                    <p class="card-text text-muted">Tim kami siap membantu merekomendasikan bacaan yang sesuai dengan minatmu.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="row align-items-center mt-5 mb-5 bg-white p-4 rounded shadow-sm border">
        <div class="col-md-4 text-center">
            <img src="{{ asset('images/bumi.jpg') }}" alt="Rekomendasi Buku" class="img-fluid rounded shadow" style="max-height: 300px;">
        </div>
        <div class="col-md-8 mt-4 mt-md-0 px-md-4">
            <span class="badge bg-success mb-2 px-3 py-2 rounded-pill">Pilihan Editor Minggu Ini</span>
            <h2 class="fw-bold mt-2">Bumi (Serial Dunia Paralel)</h2>
            <h5 class="text-muted mb-4">Karya Tere Liye</h5>
            <p class="text-dark" style="line-height: 1.8;">
                "Namaku Raib, umurku 15 tahun, murid kelas sepuluh. Aku sama seperti remaja kebanyakan, kecuali satu hal... Aku bisa menghilang."
            </p>
            <p class="text-muted">
                Sebuah novel petualangan dunia paralel yang akan membawa imajinasimu berkelana. Kisah Raib, Seli, dan Ali yang penuh kejutan, misteri, dan makna persahabatan. Sangat cocok untuk kamu yang menyukai fantasi lokal.
            </p>
            <a href="{{ url('/katalog') }}" class="btn btn-outline-dark mt-3 px-4 rounded-pill">Lihat Katalog Buku - Rp 98.000</a>
        </div>
    </div>
        @if ($articles->isNotEmpty())
    <div class="mt-5 mb-5">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <h3 class="fw-bold mb-0">Artikel Terbaru</h3>
            <a href="{{ route('article.index') }}" class="text-decoration-none">Lihat semua &rarr;</a>
        </div>
        <div class="row g-4">
            @foreach ($articles as $article)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    @if ($article->image)
                        <img src="{{ asset('uploads/articles/' . $article->image) }}" alt="{{ $article->title }}"
                            class="card-img-top" style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($article->content, 100) }}</p>
                    </div>
                    <div class="card-footer bg-white border-0 pb-3">
                        <small class="text-muted d-block mb-2">{{ $article->author }} &middot; {{ $article->created_at->format('d M Y') }}</small>
                        <a href="{{ route('article.show', $article->id) }}" class="btn btn-outline-dark w-100">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
@endsection