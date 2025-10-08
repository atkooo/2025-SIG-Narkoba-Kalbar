@extends('layouts.guest')

@php
    $pageClass = 'contact-page';
@endphp

@section('title', 'Kontak - SIG Narkoba Kalbar')

@section('content')
<!-- Hero Section -->
<section class="contact-hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge">
                        <i class="fas fa-phone me-2"></i>
                        Hubungi Kami
                    </div>
                    <h1 class="hero-title">
                        <span class="text-gradient">Kontak</span><br>
                        BNN Kalimantan Barat
                    </h1>
                    <p class="hero-description">
                        Kami siap membantu Anda 24/7. Hubungi kami untuk melaporkan kasus narkoba, 
                        mendapatkan informasi, atau bantuan darurat.
                    </p>
                    <div class="hero-highlights">
                        <div class="highlight-item">
                            <i class="fas fa-clock"></i>
                            <span>24/7 Hotline</span>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Responsif</span>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-user-shield"></i>
                            <span>Terpercaya</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="hero-visual">
                    <div class="contact-visual">
                        <div class="contact-icon-large">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="floating-elements">
                            <div class="floating-icon floating-icon-1">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="floating-icon floating-icon-2">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="floating-icon floating-icon-3">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="floating-icon floating-icon-4">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Information Section -->
<section class="contact-info-section">
    <div class="container">
        <div class="row g-4">
            <!-- Main Contact Info -->
            <div class="col-lg-8">
                <div class="contact-info-card">
                    <div class="card-header-custom">
                        <div class="header-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="header-content">
                            <h3>BNN Kalimantan Barat</h3>
                            <p>Kantor Pusat Badan Narkotika Nasional</p>
                        </div>
                    </div>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="contact-content">
                                <h5>Alamat</h5>
                                <p>
                                    Jl. Parit H. Husin II, Bangka Belitung Darat,<br>
                                    Kec. Pontianak Tenggara, Kota Pontianak,<br>
                                    Kalimantan Barat 78116
                                </p>
                                <a href="#" class="contact-link">
                                    <i class="fas fa-directions me-1"></i>
                                    Lihat di Peta
                                </a>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="contact-content">
                                <h5>Telepon</h5>
                                <div class="phone-numbers">
                                    <div class="phone-item">
                                        <span class="phone-label">Call Center:</span>
                                        <a href="tel:184" class="phone-number">184</a>
                                    </div>
                                    <div class="phone-item">
                                        <span class="phone-label">Hotline:</span>
                                        <a href="tel:119" class="phone-number emergency">119</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="contact-content">
                                <h5>Email</h5>
                                <a href="mailto:info@bnn-kalbar.go.id" class="email-link">
                                    info@bnn-kalbar.go.id
                                </a>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="contact-content">
                                <h5>Jam Operasional</h5>
                                <div class="hours-info">
                                    <div class="hours-item">
                                        <span class="hours-label">Kantor:</span>
                                        <span class="hours-time">Senin - Jumat: 08:00 - 16:00 WIB</span>
                                    </div>
                                    <div class="hours-item emergency-hours">
                                        <span class="hours-label">Hotline:</span>
                                        <span class="hours-time">24/7</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Emergency Contact -->
            <div class="col-lg-4">
                <div class="emergency-card">
                    <div class="emergency-header">
                        <div class="emergency-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h4>Layanan Darurat</h4>
                        <p>Hubungi segera untuk situasi darurat</p>
                    </div>
                    
                    <div class="emergency-contacts">
                        <div class="emergency-item">
                            <div class="emergency-item-icon">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <div class="emergency-item-content">
                                <h6>Hotline Narkoba</h6>
                                <a href="tel:119" class="emergency-number">119</a>
                                <span class="emergency-status">24/7</span>
                            </div>
                        </div>
                        
                        <div class="emergency-item">
                            <div class="emergency-item-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <div class="emergency-item-content">
                                <h6>Call Center</h6>
                                <a href="tel:184" class="emergency-number">184</a>
                                <span class="emergency-status">24/7</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="emergency-notice">
                        <i class="fas fa-info-circle me-2"></i>
                        <span>Gratis dari semua operator</span>
                    </div>
                </div>
                
                <!-- Quick Actions -->
                <div class="quick-actions-card">
                    <h5>Layanan Cepat</h5>
                    <div class="quick-actions">
                        <a href="{{ route('public.reports.create') }}" class="quick-action-btn">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Laporkan Kasus</span>
                        </a>
                        <a href="{{ route('public.map') }}" class="quick-action-btn">
                            <i class="fas fa-map-marked-alt"></i>
                            <span>Lihat Peta</span>
                        </a>
                        <a href="{{ route('public.statistics') }}" class="quick-action-btn">
                            <i class="fas fa-chart-bar"></i>
                            <span>Statistik</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="map-section">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="map-card">
                    <div class="map-header">
                        <h4>
                            <i class="fas fa-map-marker-alt me-2"></i>
                            Lokasi BNN Kalimantan Barat
                        </h4>
                        <p>Klik untuk melihat lokasi di Google Maps</p>
                    </div>
                    <div class="map-container">
                        <div class="map-placeholder">
                            <i class="fas fa-map-marked-alt"></i>
                            <p>Peta Interaktif</p>
                            <a href="https://maps.google.com/?q=Jl.+Parit+H.+Husin+II,+Bangka+Belitung+Darat,+Pontianak+Tenggara,+Pontianak,+Kalimantan+Barat" 
                               target="_blank" class="btn btn-primary">
                                <i class="fas fa-external-link-alt me-2"></i>
                                Buka di Google Maps
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
/* Contact Page Specific Styles */
.contact-page {
    background: #f8f9fa;
}

/* Hero Section */
.contact-hero {
    background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
    padding: 6rem 0 4rem;
    position: relative;
    overflow: hidden;
}

.contact-hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(30, 58, 138, 0.02) 0%, rgba(59, 130, 246, 0.02) 100%);
    opacity: 1;
}

.contact-hero .hero-content {
    position: relative;
    z-index: 2;
}

.contact-hero .hero-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.contact-hero .hero-description {
    font-size: 1.125rem;
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 2rem;
}

.contact-hero .hero-highlights {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
}

.contact-hero .highlight-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.25rem;
    background: rgba(30, 58, 138, 0.1);
    border-radius: 25px;
    color: #1e3a8a;
    font-weight: 500;
    transition: all 0.3s ease;
}

.contact-hero .highlight-item:hover {
    background: rgba(30, 58, 138, 0.15);
    transform: translateY(-2px);
}

.contact-hero .highlight-item i {
    font-size: 1.1rem;
}

/* Contact Visual */
.contact-visual {
    position: relative;
    text-align: center;
}

.contact-icon-large {
    width: 200px;
    height: 200px;
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
    color: white;
    font-size: 4rem;
    box-shadow: 0 20px 40px rgba(30, 58, 138, 0.3);
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

/* Contact Info Section */
.contact-info-section {
    padding: 4rem 0;
    background: white;
}

.contact-info-card {
    background: white;
    border-radius: 20px;
    padding: 2.5rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid rgba(30, 58, 138, 0.1);
    transition: all 0.3s ease;
}

.contact-info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

.card-header-custom {
    display: flex;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid #f1f5f9;
}

.header-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    border-radius: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin-right: 1rem;
}

.header-content h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e3a8a;
    margin-bottom: 0.25rem;
}

.header-content p {
    color: #6b7280;
    margin: 0;
}

.contact-details {
    display: grid;
    gap: 1.5rem;
}

.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.5rem;
    background: #f8fafc;
    border-radius: 15px;
    transition: all 0.3s ease;
}

.contact-item:hover {
    background: #f1f5f9;
    transform: translateX(5px);
}

.contact-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.contact-content h5 {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1e3a8a;
    margin-bottom: 0.5rem;
}

.contact-content p {
    color: #6b7280;
    line-height: 1.5;
    margin-bottom: 0.75rem;
}

.contact-link {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.contact-link:hover {
    color: #1e3a8a;
}

.phone-numbers {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.phone-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.phone-label {
    font-weight: 500;
    color: #6b7280;
    min-width: 100px;
}

.phone-number {
    color: #1e3a8a;
    font-weight: 600;
    text-decoration: none;
    transition: color 0.3s ease;
}

.phone-number:hover {
    color: #3b82f6;
}

.phone-number.emergency {
    color: #dc2626;
}

.email-link {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s ease;
}

.email-link:hover {
    color: #1e3a8a;
}

.hours-info {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.hours-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.hours-label {
    font-weight: 500;
    color: #6b7280;
    min-width: 80px;
}

.hours-time {
    color: #1e3a8a;
    font-weight: 500;
}

.hours-item.emergency-hours .hours-time {
    color: #dc2626;
    font-weight: 600;
}

/* Emergency Card */
.emergency-card {
    background: linear-gradient(135deg, #dc2626, #ef4444);
    border-radius: 20px;
    padding: 2rem;
    color: white;
    margin-bottom: 1.5rem;
    box-shadow: 0 10px 30px rgba(220, 38, 38, 0.3);
    transition: all 0.3s ease;
}

.emergency-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 20px 50px rgba(220, 38, 38, 0.4);
}

.emergency-header {
    text-align: center;
    margin-bottom: 1.5rem;
}

.emergency-icon {
    width: 60px;
    height: 60px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    font-size: 1.5rem;
}

.emergency-header h4 {
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.emergency-header p {
    opacity: 0.9;
    margin: 0;
}

.emergency-contacts {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.emergency-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 12px;
    transition: all 0.3s ease;
}

.emergency-item:hover {
    background: rgba(255, 255, 255, 0.15);
}

.emergency-item-icon {
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
}

.emergency-item-content h6 {
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
    opacity: 0.9;
}

.emergency-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: white;
    text-decoration: none;
    display: block;
    margin-bottom: 0.25rem;
}

.emergency-status {
    font-size: 0.8rem;
    opacity: 0.8;
}

.emergency-notice {
    text-align: center;
    margin-top: 1rem;
    padding: 0.75rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    font-size: 0.9rem;
    opacity: 0.9;
}

/* Quick Actions Card */
.quick-actions-card {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid rgba(30, 58, 138, 0.1);
}

.quick-actions-card h5 {
    font-size: 1.2rem;
    font-weight: 600;
    color: #1e3a8a;
    margin-bottom: 1.5rem;
    text-align: center;
}

.quick-actions {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.quick-action-btn {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 1rem;
    background: #f8fafc;
    border-radius: 12px;
    color: #1e3a8a;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    border: 1px solid transparent;
}

.quick-action-btn:hover {
    background: #f1f5f9;
    color: #1e3a8a;
    transform: translateX(5px);
    border-color: rgba(30, 58, 138, 0.2);
}

.quick-action-btn i {
    font-size: 1.1rem;
    width: 20px;
    text-align: center;
}

/* Map Section */
.map-section {
    padding: 4rem 0;
    background: #f8f9fa;
}

.map-card {
    background: white;
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    border: 1px solid rgba(30, 58, 138, 0.1);
}

.map-header {
    text-align: center;
    margin-bottom: 2rem;
}

.map-header h4 {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1e3a8a;
    margin-bottom: 0.5rem;
}

.map-header p {
    color: #6b7280;
    margin: 0;
}

.map-container {
    border-radius: 15px;
    overflow: hidden;
    background: #f8fafc;
    min-height: 300px;
}

.map-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 300px;
    color: #6b7280;
}

.map-placeholder i {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: #1e3a8a;
}

.map-placeholder p {
    font-size: 1.1rem;
    font-weight: 500;
    margin-bottom: 1.5rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .contact-hero {
        padding: 4rem 0 3rem;
    }
    
    .contact-hero .hero-title {
        font-size: 2.25rem;
    }
    
    .contact-hero .hero-description {
        font-size: 1rem;
    }
    
    .contact-hero .hero-highlights {
        gap: 1rem;
        justify-content: center;
    }
    
    .contact-icon-large {
        width: 150px;
        height: 150px;
        font-size: 3rem;
    }
    
    .contact-info-card {
        padding: 2rem;
    }
    
    .card-header-custom {
        flex-direction: column;
        text-align: center;
    }
    
    .header-icon {
        margin-right: 0;
        margin-bottom: 1rem;
    }
    
    .contact-item {
        flex-direction: column;
        text-align: center;
    }
    
    .contact-icon {
        margin: 0 auto;
    }
    
    .phone-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.25rem;
    }
    
    .phone-label {
        min-width: auto;
    }
    
    .hours-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.25rem;
    }
    
    .hours-label {
        min-width: auto;
    }
    
    .emergency-card {
        padding: 1.5rem;
    }
    
    .quick-actions-card {
        padding: 1.5rem;
    }
    
    .map-card {
        padding: 1.5rem;
    }
}

@media (max-width: 576px) {
    .contact-hero .hero-title {
        font-size: 1.875rem;
    }
    
    .contact-hero .hero-description {
        font-size: 0.875rem;
    }
    
    .contact-hero .highlight-item {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
    }
    
    .contact-icon-large {
        width: 120px;
        height: 120px;
        font-size: 2.5rem;
    }
    
    .contact-info-card {
        padding: 1.5rem;
    }
    
    .contact-item {
        padding: 1rem;
    }
    
    .emergency-card {
        padding: 1.25rem;
    }
    
    .quick-actions-card {
        padding: 1.25rem;
    }
    
    .map-card {
        padding: 1.25rem;
    }
    
    .map-placeholder {
        height: 250px;
    }
    
    .map-placeholder i {
        font-size: 2.5rem;
    }
    
    .map-placeholder p {
        font-size: 1rem;
    }
}
</style>
@endpush
