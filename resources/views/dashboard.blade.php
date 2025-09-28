<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SIG NARKOBA KALBAR</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #1e3a8a;
            --secondary-blue: #3b82f6;
            --light-blue: #dbeafe;
            --lighter-blue: #eff6ff;
            --white: #ffffff;
            --light-gray: #f8fafc;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--white);
            min-height: 100vh;
            color: var(--primary-blue);
        }

        /* Background Semua */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 0;
        }

        /* Header */
        .navbar {
            background: rgba(30, 58, 138, 0.9) !important;
            backdrop-filter: blur(15px);
            border: none;
            box-shadow: 0 2px 20px rgba(30, 58, 138, 0.3);
            z-index: 1000;
            position: relative;
        }

        .navbar-brand {
            font-weight: 500;
            font-size: 1 rem;
            color: white !important;
        }

        .navbar-brand img {
            width: 40px;
            height: auto;
            margin-right: 10px;
        }

        .navbar-brand i {
            color: #60a5fa;
        }

        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            margin: 0 10px;
            transition: all 0.3s ease;
            border-radius: 8px;
            padding: 8px 16px !important;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white !important;
            transform: translateY(-2px);
        }

        .navbar-toggler {
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .navbar-toggler i {
            color: white;
        }

        /* Isi */
        .main-content {
            position: relative;
            z-index: 1;
            min-height: calc(100vh - 140px);
            padding-top: 30px;
            padding-bottom: 140px;
        }

        .welcome-section {
            text-align: center;
            color: var(--primary-blue);
            padding: 60px 0;
        }

        .welcome-title {
            font-size: 3.5 rem;
            font-weight: 750;
            margin-bottom: 30px;
            color: var(--primary-blue);
            text-shadow: 0 2px 4px rgba(30,58,138,0.1);
        }

        .welcome-description {
            font-size: 1.3rem;
            line-height: 1.7;
            margin-bottom: 50px;
            max-width: 900px;
            margin-left: auto;
            margin-right: auto;
            color: #4b5563;
        }

        /* Semua Button */
        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 60px;
        }

        .action-btn {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30,58,138,0.2);
        }

        .action-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(30,58,138,0.3);
            color: white;
            background: var(--secondary-blue);
        }

        .action-btn i {
            font-size: 1.2rem;
        }

        .action-btn.secondary {
            background: white;
            color: var(--primary-blue);
            border: 2px solid var(--primary-blue);
            box-shadow: 0 4px 15px rgba(30,58,138,0.1);
        }

        .action-btn.secondary:hover {
            background: var(--primary-blue);
            color: white;
        }

        /* Kotak Info */
        .quick-info {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            margin-top: 40px;
        }

        .info-card {
            background: white;
            border: 2px solid var(--light-blue);
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            color: var(--primary-blue);
            min-width: 200px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30,58,138,0.05);
        }

        .info-card:hover {
            transform: translateY(-5px);
            border-color: var(--secondary-blue);
            box-shadow: 0 8px 25px rgba(30,58,138,0.15);
            background: var(--lighter-blue);
        }

        .info-card i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--secondary-blue);
        }

        .info-card h5 {
            font-weight: 600;
            margin-bottom: 10px;
            color: var(--primary-blue);
        }

        .info-card p {
            color: #6b7280;
            margin: 0;
        }

        /* Footer */
        .footer-info {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(14, 26, 59, 0.8);
            backdrop-filter: blur(10px);
            color: white;
            text-align: center;
            padding: 25px 0;
            z-index: 1000;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-info p {
            margin: 0;
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.95rem;
        }

        .social-links {
            margin-top: 15px;
        }

        .social-links a {
            color: rgba(255, 255, 255, 0.8);
            font-size: 1.5rem;
            margin: 0 10px;
            transition: all 0.3s ease;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.1);
        }

        .social-links a:hover {
            color: white;
            background: rgba(96, 165, 250, 0.3);
            transform: scale(1.1) translateY(-2px);
        }

        /* Element */
        .blue-decoration {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--lighter-blue), rgba(30, 58, 138, 0.1));
            z-index: 0;
        }

        .blue-decoration-1 {
            top: 15%;
            right: 10%;
            width: 150px;
            height: 150px;
            animation: float 8s ease-in-out infinite;
        }

        .blue-decoration-2 {
            bottom: 20%;
            left: 5%;
            width: 100px;
            height: 100px;
            animation: float 6s ease-in-out infinite reverse;
        }

        .blue-decoration-3 {
            top: 50%;
            left: 15%;
            width: 80px;
            height: 80px;
            animation: float 10s ease-in-out infinite;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .welcome-title {
                font-size: 2.5rem;
            }
            
            .welcome-description {
                font-size: 1.1rem;
                padding: 0 20px;
            }
            
            .action-buttons {
                flex-direction: column;
                align-items: center;
            }
            
            .action-btn {
                width: 80%;
                max-width: 300px;
                justify-content: center;
            }
            
            .quick-info {
                flex-direction: column;
                align-items: center;
            }
            
            .info-card {
                width: 90%;
                max-width: 300px;
            }

            .welcome-section {
                padding: 40px 0;
            }

            .main-content {
                padding-top: 80px;
                padding-bottom: 160px;
            }

            .footer-info {
                padding: 20px 10px;
            }

            .footer-info p {
                font-size: 0.85rem;
                margin-bottom: 5px;
            }
        }

        @media (max-width: 576px) {
            .welcome-title {
                font-size: 2rem;
            }
            
            .navbar-nav {
                text-align: center;
            }
            
            .navbar-nav .nav-link {
                margin: 5px 0;
            }

            .welcome-section {
                padding: 30px 0;
            }

            .main-content {
                padding-top: 70px;
                padding-bottom: 180px;
            }
        }

        /* Animasi */
        .fade-in {
            animation: fadeIn 1s ease-out;
        }

        .slide-up {
            animation: slideUp 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { 
                opacity: 0; 
                transform: translateY(30px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        @keyframes slideUp {
            from { 
                opacity: 0; 
                transform: translateY(50px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        @keyframes float {
            0%, 100% { 
                transform: translateY(0px) rotate(0deg); 
                opacity: 0.3;
            }
            50% { 
                transform: translateY(-20px) rotate(10deg); 
                opacity: 0.5;
            }
        }
    </style>
</head>
<body>
    <!-- Decorative elements -->
    <div class="blue-decoration blue-decoration-1"></div>
    <div class="blue-decoration blue-decoration-2"></div>
    <div class="blue-decoration blue-decoration-3"></div>

    <!-- Header  -->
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
                        <a class="nav-link active" href="dashboard">
                            <i class="fas fa-home me-1"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="map">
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
                <!-- Title -->
                <h1 class="welcome-title fade-in">
                    Selamat Datang di SIG Narkoba Kalbar
                </h1>
                
                <!-- Description -->
                <p class="welcome-description fade-in">
                    Sistem Informasi Geografis Pemetaan Kasus Narkoba Berdasarkan Kabupaten/Kota di wilayah Provinsi Kalimantan Barat untuk membantu memantau dan mencegah peredaran 
                    narkoba di wilayah Pontianak. Kami berkomitmen untuk menciptakan lingkungan 
                    yang lebih aman dengan menggunakan teknologi pemetaan interaktif dan deteksi 
                    kasus terkini. Dalam upaya mencapai misi ini, NarcWatch Pontianak bekerja sama 
                    dengan BNN Provinsi Kalimantan Barat untuk memberikan data yang akurat dan 
                    terbaru serta meningkatkan efektivitas penindakan terhadap kasus narkoba di 
                    wilayah ini.
                </p>

                <!-- Action Buttons -->
                <div class="action-buttons slide-up">
                    <a href="cases" class="action-btn">
                        <i class="fas fa-plus"></i>
                        Tambah Kasus Baru
                    </a>
                    <a href="map" class="action-btn secondary">
                        <i class="fas fa-map-marked-alt"></i>
                        Lihat Peta Kasus
                    </a>
                </div>

                <!-- Quick Info Cards -->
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

    <!-- Footer dengan background rgba(14, 26, 59, 0.8) -->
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple animations on load
        document.addEventListener('DOMContentLoaded', function() {
            const fadeElements = document.querySelectorAll('.fade-in');
            const slideElements = document.querySelectorAll('.slide-up');
            
            fadeElements.forEach((element, index) => {
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, index * 200);
            });

            slideElements.forEach((element, index) => {
                setTimeout(() => {
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                }, (fadeElements.length + index) * 200);
            });
        });

        // Button hover effects
        document.querySelectorAll('.action-btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px) scale(1.02)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0) scale(1)';
            });
        });

        // Card hover effects
        document.querySelectorAll('.info-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-8px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>
</body>
</html>
