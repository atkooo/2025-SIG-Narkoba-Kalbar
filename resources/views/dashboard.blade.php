
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIG NARKOBA KALBAR</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <!-- Decorative elements -->
    <div class="blue-decoration blue-decoration-1"></div>
    <div class="blue-decoration blue-decoration-2"></div>
    <div class="blue-decoration blue-decoration-3"></div>

    <!-- Header -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="{{ asset('img/logo-bnn.png') }}" alt="BNN">
                SIG Narkoba Kalbar
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('dashboard') }}">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('map') }}">
                            <i class="fas fa-map me-1"></i> Peta
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-list me-1"></i> Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-chart-bar me-1"></i> Lapor
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Isi -->
    <div class="main-content">
        <div class="container">
            <div class="welcome-section position-relative">
                <h1 class="welcome-title fade-in">Selamat Datang di SIG Narkoba Kalbar</h1>
                
                <p class="welcome-description fade-in">
                    Sistem Informasi Geografis Pemetaan Kasus Narkoba Berdasarkan Kabupaten/Kota
                    di wilayah Provinsi Kalimantan Barat untuk membantu memantau dan mencegah
                    peredaran narkoba...
                </p>

                <div class="action-buttons slide-up">
                    <a href="{{ url('cases') }}" class="action-btn">
                        <i class="fas fa-plus"></i> Tambah Kasus Baru
                    </a>
                    <a href="{{ url('map') }}" class="action-btn secondary">
                        <i class="fas fa-map-marked-alt"></i> Lihat Peta Kasus
                    </a>
                </div>

                <div class="quick-info slide-up">
                    <div class="info-card">
                        <i class="fas fa-database"></i>
                        <h5>Manajemen Data</h5>
                        <p>Kelola data kasus dengan mudah dan terstruktur</p>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-map-marked-alt"></i>
                        <h5>Pemetaan Interaktif</h5>
                        <p>Visualisasi kasus dalam peta yang mudah dipahami</p>
                    </div>
                    <div class="info-card">
                        <i class="fas fa-chart-line"></i>
                        <h5>Analisis Real-time</h5>
                        <p>Monitoring dan analisis data secara langsung</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer-info">
        <div class="container">
            <p class="mb-2">
                <strong>Alamat:</strong> Jl. Parit H. Husin II, Bangka Belitung Darat,
                Kec. Pontianak Tenggara, Kota Pontianak, Kalimantan Barat 78116
            </p>
            <p class="mb-3">
                <strong>Call Center:</strong> 184 | 
                <strong>Nomor HP:</strong> 0561574579
            </p>
            <div class="social-links">
                <a href="https://www.instagram.com/infobnn_prov_kalbar/"><i class="fab fa-instagram"></i></a>
                <a href="https://www.facebook.com/bnnpkalimantanbarat/"><i class="fab fa-facebook"></i></a>
                <a href="https://twitter.com/info_bnnpkalbar"><i class="fab fa-twitter"></i></a>
                <a href="https://kalbar.bnn.go.id"><i class="fas fa-globe"></i></a>
            </div>
        </div>
    </div>
</body>
</html>
