@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white text-center py-4">
                    <img src="{{ asset('images/logo.ruangaksara.jpeg') }}" alt="Ikon Kontak" class="mb-3 rounded-circle shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                    <h4 class="mb-0 fw-bold">Hubungi Kami</h4>
                    <span class="badge bg-success mt-1">Buka Setiap Hari</span>
                </div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Alamat</span>
                        <span>Jl. Raya Serpong, Tangerang Selatan</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Telepon / WhatsApp</span>
                        <span>089525884615</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Email</span>
                        <span>aditya20070513@gmail.com</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Jam Operasional</span>
                        <span>Senin - Minggu, 09.00 - 21.00 WIB</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-muted">Instagram</span>
                    <span>
                        <a href="https://www.instagram.com/adityauu_" target="_blank" class="text-decoration-none text-dark">
                            @adityauu_
                        </a>
                    </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Shopee</span>
                        <span>
                            <a href="https://shopee.co.id/RuangAksara_offical" target="_blank" class="text-decoration-none text-dark">
                                RuangAksara_offical
                            </a>
                        </span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-muted">Tokopedia</span>
                        <span>
                            <a href="https://www.tokopedia.com/RuangAksaraOf" target="_blank" class="text-decoration-none text-dark">
                                RuangAksaraOf
                            </a>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection