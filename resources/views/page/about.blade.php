@extends('layouts.app')
@section('title', 'Tentang Toko')

@section('content')
    <div class="container my-5">
        
        <div class="card border-0 bg-light rounded-4 shadow-sm mb-5">
            <div class="card-body p-4 p-md-5">
                <div class="row align-items-center">
                    <div class="col-md-6 pe-md-5">
                        <h2 class="fw-bold mb-4">Mengenal RuangAksara</h2>
                        <p class="text-muted" style="line-height: 1.8;">
                            RuangAksara lahir dari sebuah keyakinan sederhana: setiap buku selalu punya cara untuk menyediakan ruang bagi aksara agar bisa tumbuh dan menginspirasi pembacanya. 
                        </p>
                        <p class="text-muted" style="line-height: 1.8;">
                            Kami hadir bukan sekadar sebagai toko buku online biasa, tapi sebagai teman yang membantumu menemukan bacaan-bacaan berkualitas. Di mana pun kamu berada, akses ke buku favoritmu kini cuma sejauh layar smartphone.
                        </p>
                    </div>
                    
                    <div class="col-md-6 mt-4 mt-md-0 text-center">
                        <img src="{{ asset('images/toko.jpg') }}" alt="Tentang RuangAksara" class="img-fluid rounded-4 shadow-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 bg-light rounded-4 shadow-sm">
            <div class="card-body p-4 p-md-5">
                <h5 class="fw-bold mt-2">Visi</h5>
                <p class="text-muted mb-4">
                    Menjadi toko buku online yang menjadi rujukan pembaca dalam menemukan bacaan yang bermanfaat dan menyenangkan.
                </p>

                <h5 class="fw-bold">Misi</h5>
                <ul class="text-muted mb-2">
                    <li class="mb-2">Menyediakan koleksi buku yang beragam dan terkurasi.</li>
                    <li class="mb-2">Memberikan kemudahan akses katalog buku secara online.</li>
                    <li class="mb-0">Menumbuhkan minat baca di kalangan masyarakat.</li>
                </ul>
            </div>
        </div>

    </div>
@endsection