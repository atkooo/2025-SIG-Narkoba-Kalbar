@extends('layouts.guest')

@php
    $pageClass = 'hero-page';
@endphp

@section('title', 'SIG Narkoba Kalbar - Sistem Informasi Geografis')

@section('content')
<!-- Hero Section -->
<div class="hero-section">
    <div class="container h-100">
        <div class="row align-items-center h-100">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge mb-3">
                        <i class="fas fa-shield-alt me-2"></i>
                        <span>Sistem Resmi BNN Kalbar</span>
                    </div>
                    
                    <h1 class="hero-title">
                        <span class="text-gradient">SIG Narkoba Kalbar</span>
                        <br><span class="hero-subtitle-text">Sistem Informasi Geografis</span>
                    </h1>
                    
                    <p class="hero-description">
                        Platform terintegrasi untuk pemetaan dan pengelolaan kasus narkoba 
                        di Kalimantan Barat. Membantu memantau, mencegah, dan memberantas 
                        peredaran narkoba secara efektif dan sistematis.
                    </p>
                    
                    <div class="hero-stats mb-4">
                        <div class="stat-item">
                            <div class="stat-number">{{ $stats['total_cases'] ?? 0 }}</div>
                            <div class="stat-label">Kasus Terdata</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $stats['total_suspects'] ?? 0 }}</div>
                            <div class="stat-label">Tersangka</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">{{ $stats['this_month_cases'] ?? 0 }}</div>
                            <div class="stat-label">Bulan Ini</div>
                        </div>
                    </div>
                    
                    <div class="hero-actions d-flex flex-wrap gap-3">
                        <x-modern-button href="{{ route('public.map') }}" variant="success" size="lg" icon="fas fa-map-marked-alt">
                            Lihat Peta Interaktif
                        </x-modern-button>
                        @auth
                            <x-modern-button href="{{ route('public.reports.create') }}" variant="primary" size="lg" icon="fas fa-exclamation-triangle">
                                Laporkan Kasus
                            </x-modern-button>
                        @else
                            <x-modern-button href="{{ route('login') }}" variant="primary" size="lg" icon="fas fa-sign-in-alt">
                                Login untuk Melaporkan
                            </x-modern-button>
                        @endauth
                        <x-modern-button href="{{ route('public.about') }}" variant="outline" size="lg" icon="fas fa-info-circle">
                            Pelajari Lebih Lanjut
                        </x-modern-button>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-image text-center position-relative">
                    <!-- Background decorative elements -->
                    <div class="hero-decorations">
                        <div class="decoration-circle decoration-1"></div>
                        <div class="decoration-circle decoration-2"></div>
                        <div class="decoration-circle decoration-3"></div>
                    </div>
                    
                    <!-- Main logo with animation -->
                    <div class="hero-logo-container">
                        <img src="{{ asset('img/logo-bnn.png') }}" alt="Logo BNN Kalbar" class="img-fluid hero-logo" style="max-width: 350px; height: auto;">
                        
                        <!-- Floating elements around logo -->
                        <div class="floating-elements">
                            <div class="floating-icon floating-icon-1">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div class="floating-icon floating-icon-2">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="floating-icon floating-icon-3">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="floating-icon floating-icon-4">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Trust indicators -->
                    <div class="hero-trust-indicators mt-4">
                        <div class="trust-item">
                            <i class="fas fa-check-circle text-success"></i>
                            <span>Sistem Resmi</span>
                        </div>
                        <div class="trust-item">
                            <i class="fas fa-lock text-primary"></i>
                            <span>Data Aman</span>
                        </div>
                        <div class="trust-item">
                            <i class="fas fa-clock text-info"></i>
                            <span>24/7 Online</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Statistics Section -->
<section class="stats-section">
    <div class="container">
        <div class="section-header text-center mb-5">
            <div class="section-badge">
                <i class="fas fa-chart-bar me-2"></i>
                <span>Statistik Real-time</span>
            </div>
            <h2 class="section-title">Data Terkini</h2>
            <p class="section-subtitle">
                Monitoring real-time kasus narkoba di Kalimantan Barat
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="stat-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $stats['total_cases'] ?? 0 }}</div>
                        <div class="stat-label">Total Kasus</div>
                        <div class="stat-trend">
                            <i class="fas fa-arrow-up text-success"></i>
                            <span class="text-success">+12%</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="stat-icon">
                        <i class="fas fa-user-times"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $stats['total_suspects'] ?? 0 }}</div>
                        <div class="stat-label">Tersangka</div>
                        <div class="stat-trend">
                            <i class="fas fa-arrow-up text-warning"></i>
                            <span class="text-warning">+8%</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $stats['this_month_cases'] ?? 0 }}</div>
                        <div class="stat-label">Kasus Bulan Ini</div>
                        <div class="stat-trend">
                            <i class="fas fa-arrow-down text-danger"></i>
                            <span class="text-danger">-5%</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6">
                <div class="stat-card" data-aos="zoom-in" data-aos-delay="400">
                    <div class="stat-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="stat-content">
                        <div class="stat-number">{{ $stats['active_locations'] ?? 0 }}</div>
                        <div class="stat-label">Lokasi Aktif</div>
                        <div class="stat-trend">
                            <i class="fas fa-arrow-up text-info"></i>
                            <span class="text-info">+3%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="cta-text">
                        <h3 class="cta-title">
                            <i class="fas fa-hands-helping me-3"></i>
                            Bergabung dalam Upaya Pencegahan Narkoba
                        </h3>
                        <p class="cta-description">
                            Setiap laporan yang Anda berikan membantu kami dalam memerangi peredaran narkoba 
                            di Kalimantan Barat. Laporkan secara anonim atau dengan identitas Anda untuk 
                            mendukung penegakan hukum yang lebih efektif.
                        </p>
                        <div class="cta-features">
                            <div class="cta-feature">
                                <i class="fas fa-shield-alt text-primary"></i>
                                <span>100% Anonim</span>
                            </div>
                            <div class="cta-feature">
                                <i class="fas fa-clock text-success"></i>
                                <span>24/7 Available</span>
                            </div>
                            <div class="cta-feature">
                                <i class="fas fa-lock text-warning"></i>
                                <span>Data Terlindungi</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cta-actions text-center">
                        @auth
                            <x-modern-button href="{{ route('public.reports.create') }}" variant="success" size="lg" icon="fas fa-exclamation-triangle" class="mb-3 pulse-btn">
                                Laporkan Sekarang
                            </x-modern-button>
                        @else
                            <x-modern-button href="{{ route('login') }}" variant="warning" size="lg" icon="fas fa-sign-in-alt" class="mb-3 pulse-btn">
                                Login untuk Melaporkan
                            </x-modern-button>
                        @endauth
                        <p class="cta-note">
                            <i class="fas fa-info-circle me-1"></i>
                            Hotline: <strong>119</strong> atau hubungi BNN terdekat
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

