@extends('layouts.guest')

@php
    $pageClass = 'contact-page';
@endphp

@section('title', 'Kontak - SIG Narkoba Kalbar')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="page-header text-center mb-5">
                <h1 class="page-title">Kontak</h1>
                <p class="page-subtitle">Hubungi kami untuk informasi lebih lanjut</p>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="contact-info">
                <h3 class="mb-4">BNN Kalimantan Barat</h3>
                <div class="contact-item mb-3">
                    <i class="fas fa-map-marker-alt me-3"></i>
                    <div>
                        <strong>Alamat:</strong><br>
                        Jl. Parit H. Husin II, Bangka Belitung Darat,<br>
                        Kec. Pontianak Tenggara, Kota Pontianak,<br>
                        Kalimantan Barat 78116
                    </div>
                </div>
                <div class="contact-item mb-3">
                    <i class="fas fa-phone me-3"></i>
                    <div>
                        <strong>Telepon:</strong><br>
                        Call Center: 184<br>
                        Hotline: 119
                    </div>
                </div>
                <div class="contact-item mb-3">
                    <i class="fas fa-envelope me-3"></i>
                    <div>
                        <strong>Email:</strong><br>
                        info@bnn-kalbar.go.id
                    </div>
                </div>
                <div class="contact-item">
                    <i class="fas fa-clock me-3"></i>
                    <div>
                        <strong>Jam Operasional:</strong><br>
                        Senin - Jumat: 08:00 - 16:00 WIB<br>
                        Hotline: 24/7
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="contact-card">
                <h4 class="mb-3">Layanan Darurat</h4>
                <div class="emergency-item">
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                    <div>
                        <strong>Hotline Narkoba</strong><br>
                        <span class="text-danger">119</span>
                    </div>
                </div>
                <div class="emergency-item mt-3">
                    <i class="fas fa-phone text-success"></i>
                    <div>
                        <strong>Call Center</strong><br>
                        <span class="text-success">184</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
