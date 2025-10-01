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
                        @auth
                            <a href="{{ route('public.reports.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Laporkan Kasus
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Login untuk Melaporkan
                            </a>
                        @endauth
                        <a href="{{ route('public.about') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-info-circle me-2"></i>
                            Pelajari Lebih Lanjut
                        </a>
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

<!-- Features Section -->
<section class="features-section">
    <div class="container">
        <div class="section-header text-center mb-5">
            <div class="section-badge">
                <i class="fas fa-star me-2"></i>
                <span>Fitur Unggulan</span>
            </div>
            <h2 class="section-title">Platform Terintegrasi</h2>
            <p class="section-subtitle">
                Sistem komprehensif untuk pengelolaan data kasus narkoba dengan teknologi terkini
            </p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-icon">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Pemetaan Interaktif</h4>
                        <p>Visualisasi kasus narkoba dalam peta digital yang mudah dipahami dan dapat diakses secara real-time dengan teknologi GIS.</p>
                        <div class="feature-highlights">
                            <span class="highlight-item">Real-time Updates</span>
                            <span class="highlight-item">Interactive Maps</span>
                            <span class="highlight-item">Location Tracking</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Manajemen Data Terpusat</h4>
                        <p>Sistem pengelolaan data kasus, tersangka, dan barang bukti yang terstruktur, aman, dan mudah diakses.</p>
                        <div class="feature-highlights">
                            <span class="highlight-item">Secure Storage</span>
                            <span class="highlight-item">Data Integration</span>
                            <span class="highlight-item">Backup System</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Analisis & Laporan</h4>
                        <p>Generasi laporan otomatis dan analisis statistik untuk mendukung pengambilan keputusan strategis.</p>
                        <div class="feature-highlights">
                            <span class="highlight-item">Auto Reports</span>
                            <span class="highlight-item">Data Analytics</span>
                            <span class="highlight-item">Trend Analysis</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Keamanan Data</h4>
                        <p>Sistem keamanan berlapis untuk melindungi informasi sensitif dan privasi pelapor dengan standar internasional.</p>
                        <div class="feature-highlights">
                            <span class="highlight-item">Data Encryption</span>
                            <span class="highlight-item">Access Control</span>
                            <span class="highlight-item">Audit Trail</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Responsive Design</h4>
                        <p>Antarmuka yang responsif dan mudah digunakan di berbagai perangkat, dari desktop hingga mobile.</p>
                        <div class="feature-highlights">
                            <span class="highlight-item">Mobile Friendly</span>
                            <span class="highlight-item">Cross Platform</span>
                            <span class="highlight-item">Touch Optimized</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="feature-card" data-aos="fade-up" data-aos-delay="600">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Kolaborasi Tim</h4>
                        <p>Platform kolaboratif yang memungkinkan berbagai instansi bekerja sama dalam penanganan kasus.</p>
                        <div class="feature-highlights">
                            <span class="highlight-item">Team Collaboration</span>
                            <span class="highlight-item">Role Management</span>
                            <span class="highlight-item">Workflow</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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
                            <a href="{{ route('public.reports.create') }}" class="btn btn-primary btn-lg mb-3 pulse-btn">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Laporkan Sekarang
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg mb-3 pulse-btn">
                                <i class="fas fa-sign-in-alt me-2"></i>
                                Login untuk Melaporkan
                            </a>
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

