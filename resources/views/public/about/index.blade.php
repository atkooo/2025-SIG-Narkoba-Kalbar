@extends('layouts.guest')

@php
    $pageClass = 'hero-page';
@endphp

@section('title', 'Tentang Kami - SIG Narkoba Kalbar')

@section('content')
<div class="about-page">
    <!-- Hero Section -->
    <section class="about-hero">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="hero-content">
                        <div class="hero-badge mb-4">
                            <i class="fas fa-info-circle me-2"></i>
                            <span>Tentang Kami</span>
                        </div>
                        <h1 class="hero-title">
                            <span class="title-main">SIG Narkoba Kalbar</span>
                            <span class="title-sub">Sistem Informasi Geografis</span>
            </h1>
                        <p class="hero-description">
                            Platform terintegrasi untuk pemetaan dan pengelolaan kasus narkoba 
                            di Kalimantan Barat. Membantu memantau, mencegah, dan memberantas 
                            peredaran narkoba secara efektif dan sistematis.
                        </p>
                        <div class="hero-highlights">
                            <div class="highlight-item">
                                <i class="fas fa-map-marked-alt"></i>
                                <span>Pemetaan Digital</span>
                            </div>
                            <div class="highlight-item">
                                <i class="fas fa-shield-alt"></i>
                                <span>Keamanan Data</span>
                            </div>
                            <div class="highlight-item">
                                <i class="fas fa-users"></i>
                                <span>Kolaborasi Tim</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hero-decoration">
            <div class="decoration-circle circle-1"></div>
            <div class="decoration-circle circle-2"></div>
            <div class="decoration-circle circle-3"></div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="mission-vision-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="mission-card">
                        <div class="card-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h3>Misi Kami</h3>
                        <p>Membangun sistem informasi geografis yang komprehensif untuk mendukung upaya pencegahan dan pemberantasan narkoba di Kalimantan Barat melalui teknologi digital yang terintegrasi.</p>
                        <ul class="mission-list">
                            <li><i class="fas fa-check"></i> Menyediakan platform pemetaan kasus narkoba yang akurat dan real-time</li>
                            <li><i class="fas fa-check"></i> Memfasilitasi koordinasi antar instansi dalam penanganan kasus</li>
                            <li><i class="fas fa-check"></i> Meningkatkan efektivitas pengawasan dan pencegahan</li>
                            <li><i class="fas fa-check"></i> Menyediakan data analisis untuk pengambilan keputusan strategis</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="vision-card">
                        <div class="card-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h3>Visi Kami</h3>
                        <p>Menjadi sistem informasi geografis terdepan dalam pencegahan dan pemberantasan narkoba di Indonesia, dengan teknologi yang inovatif dan kolaborasi yang efektif.</p>
                        <ul class="vision-list">
                            <li><i class="fas fa-star"></i> Zero tolerance terhadap peredaran narkoba</li>
                            <li><i class="fas fa-star"></i> Masyarakat Kalbar yang bebas dari ancaman narkoba</li>
                            <li><i class="fas fa-star"></i> Sistem yang terintegrasi dan mudah diakses</li>
                            <li><i class="fas fa-star"></i> Kolaborasi yang kuat antar stakeholder</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <div class="section-badge">
                    <i class="fas fa-heart me-2"></i>
                    <span>Nilai-Nilai Kami</span>
                </div>
                <h2 class="section-title">Prinsip yang Kami Pegang</h2>
                <p class="section-subtitle">
                    Nilai-nilai fundamental yang menjadi landasan dalam setiap aktivitas dan pengambilan keputusan kami
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Integritas</h4>
                        <p>Menjunjung tinggi kejujuran, transparansi, dan akuntabilitas dalam setiap tindakan dan keputusan.</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Kolaborasi</h4>
                        <p>Bekerja sama dengan berbagai pihak untuk mencapai tujuan bersama dalam memerangi narkoba.</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Inovasi</h4>
                        <p>Terus mengembangkan teknologi dan metode baru untuk meningkatkan efektivitas sistem.</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <h4>Kepedulian</h4>
                        <p>Peduli terhadap keselamatan dan kesejahteraan masyarakat Kalimantan Barat.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <div class="section-badge">
                    <i class="fas fa-users me-2"></i>
                    <span>Tim Kami</span>
                </div>
                <h2 class="section-title">Profesional Berdedikasi</h2>
                <p class="section-subtitle">
                    Tim ahli yang berkomitmen untuk memberikan layanan terbaik dalam memerangi narkoba
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ asset('images/team/team-1.jpg') }}" alt="Team Member" class="img-fluid">
                            <div class="team-overlay">
                                <div class="social-links">
                                    <a href="#"><i class="fab fa-linkedin"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-facebook"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="team-content">
                            <h4>Dr. Ahmad Wijaya</h4>
                            <p class="team-position">Kepala BNN Kalbar</p>
                            <p class="team-description">Memimpin strategi pencegahan dan pemberantasan narkoba dengan pengalaman 15 tahun di bidang penegakan hukum.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ asset('images/team/team-2.jpg') }}" alt="Team Member" class="img-fluid">
                            <div class="team-overlay">
                                <div class="social-links">
                                    <a href="#"><i class="fab fa-linkedin"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-facebook"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="team-content">
                            <h4>Ir. Siti Nurhaliza</h4>
                            <p class="team-position">Koordinator Teknologi</p>
                            <p class="team-description">Ahli teknologi informasi yang mengembangkan sistem SIG dengan fokus pada keamanan data dan user experience.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ asset('images/team/team-3.jpg') }}" alt="Team Member" class="img-fluid">
                            <div class="team-overlay">
                                <div class="social-links">
                                    <a href="#"><i class="fab fa-linkedin"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fab fa-facebook"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="team-content">
                            <h4>Budi Santoso, S.H.</h4>
                            <p class="team-position">Analis Hukum</p>
                            <p class="team-description">Spesialis hukum yang memastikan setiap tindakan sesuai dengan regulasi dan memberikan konsultasi hukum.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <div class="section-badge">
                    <i class="fas fa-phone me-2"></i>
                    <span>Hubungi Kami</span>
                </div>
                <h2 class="section-title">Siap Membantu Anda</h2>
                <p class="section-subtitle">
                    Tim kami siap membantu dan melayani masyarakat dalam upaya pencegahan narkoba
                </p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Alamat Kantor</h4>
                        <p>Jl. Ahmad Yani No. 123<br>
                        Pontianak, Kalimantan Barat<br>
                        78124</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Telepon</h4>
                        <p>Hotline: <strong>119</strong><br>
                        Telp: (0561) 123-4567<br>
                        Fax: (0561) 123-4568</p>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email</h4>
                        <p>info@sig-narkoba-kalbar.go.id<br>
                        laporan@sig-narkoba-kalbar.go.id<br>
                        support@sig-narkoba-kalbar.go.id</p>
                    </div>
        </div>
    </div>

            <div class="row mt-5">
                <div class="col-12">
                    <div class="contact-hours">
                        <h4 class="text-center mb-4">
                            <i class="fas fa-clock me-2"></i>
                            Jam Operasional
                        </h4>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="hours-item">
                                    <strong>Senin - Jumat:</strong> 08:00 - 17:00 WIB
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="hours-item">
                                    <strong>Sabtu:</strong> 08:00 - 12:00 WIB
                                </div>
                            </div>
                        </div>
                        <div class="emergency-notice">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Layanan Darurat:</strong> Hotline 119 tersedia 24/7 untuk laporan kasus narkoba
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
                            <a href="{{ route('public.reports.create') }}" class="btn btn-primary btn-lg mb-3 pulse-btn">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Laporkan Sekarang
                            </a>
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
</div>
@endsection

