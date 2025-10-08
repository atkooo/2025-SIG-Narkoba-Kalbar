<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - SIG NARKOBA KALBAR</title>

    {{-- Main CSS & JS dari Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Font Awesome CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    {{-- SweetAlert2 CSS --}}
    <link rel="stylesheet" href="{{ asset('css/cdn/sweetalert2.min.css') }}">
    
    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="{{ asset('css/cdn/leaflet.css') }}">
    
    {{-- Leaflet MarkerCluster CSS --}}
    <link rel="stylesheet" href="{{ asset('css/cdn/markercluster.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cdn/markercluster-default.css') }}">

    {{-- CSS tambahan per halaman (opsional) --}}
    @stack('styles')
</head>
<body class="public-page {{ $pageClass ?? '' }}">

    <!-- Header -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('img/logo-bnn.png') }}" alt="BNN">
                SIG Narkoba Kalbar
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    {{-- Important menu items visible --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('map') ? 'active' : '' }}" href="{{ route('public.map') }}">
                            <i class="fas fa-map-marked-alt me-1"></i> Peta
                        </a>
                    </li>
                    
                    {{-- Additional menu dropdown --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-h me-1"></i> Lainnya
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item {{ request()->is('statistics') ? 'active' : '' }}" href="{{ route('public.statistics') }}">
                                <i class="fas fa-chart-bar me-2"></i> Statistik
                            </a></li>
                            <li><a class="dropdown-item {{ request()->is('about') ? 'active' : '' }}" href="{{ route('public.about') }}">
                                <i class="fas fa-info-circle me-2"></i> Tentang
                            </a></li>
                            <li><a class="dropdown-item {{ request()->is('contact') ? 'active' : '' }}" href="{{ route('public.contact') }}">
                                <i class="fas fa-phone me-2"></i> Kontak
                            </a></li>
                            @auth
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item {{ request()->is('reports/create') ? 'active' : '' }}" href="{{ route('public.reports.create') }}">
                                    <i class="fas fa-exclamation-triangle me-2"></i> Laporkan Kasus
                                </a></li>
                                @if(in_array(Auth::user()->role, ['admin', 'investigator', 'reporter']))
                                    <li><a class="dropdown-item {{ request()->is('dashboard*') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                                    </a></li>
                                @endif
                            @endauth
                        </ul>
                    </li>

                    {{-- Authentication Dropdown --}}
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-1"></i> {{ Auth::user()->full_name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(in_array(Auth::user()->role, ['admin', 'investigator', 'reporter']))
                                    <li><a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="fas fa-user-cog me-2"></i> Profil
                                    </a></li>
                                @else
                                    <li><a class="dropdown-item" href="{{ route('public.profile') }}">
                                        <i class="fas fa-user-cog me-2"></i> Profil
                                    </a></li>
                                    @if(Auth::user()->role === 'masyarakat')
                                        <li><a class="dropdown-item" href="{{ route('public.reports.my-reports') }}">
                                            <i class="fas fa-file-alt me-2"></i> Laporan Saya
                                        </a></li>
                                    @endif
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-1"></i> Akun
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item {{ request()->is('login') ? 'active' : '' }}" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt me-2"></i> Login
                                </a></li>
                                <li><a class="dropdown-item {{ request()->is('register') ? 'active' : '' }}" href="{{ route('register') }}">
                                    <i class="fas fa-user-plus me-2"></i> Register
                                </a></li>
                            </ul>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="footer-info">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">
                        <i class="fas fa-shield-alt me-2"></i>
                        Sistem Informasi Geografis Narkoba Kalimantan Barat
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0">
                        <i class="fas fa-phone me-2"></i>
                        Hotline: 119 atau hubungi BNN terdekat
                    </p>
                </div>
            </div>
            
            <hr class="my-3" style="border-color: rgba(255, 255, 255, 0.2);">
            
            <div class="row">
                <div class="col-md-4">
                    <h6 class="text-white mb-3">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Alamat
                    </h6>
                    <p class="mb-0" style="font-size: 0.9rem; color: rgba(255, 255, 255, 0.8);">
                        Jl. Parit H. Husin II, Bangka Belitung Darat,<br>
                        Kec. Pontianak Tenggara, Kota Pontianak,<br>
                        Kalimantan Barat 78116
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="text-white mb-3">
                        <i class="fas fa-phone me-2"></i>
                        Kontak
                    </h6>
                    <p class="mb-1" style="font-size: 0.9rem; color: rgba(255, 255, 255, 0.8);">
                        <strong>Call Center:</strong> 184
                    </p>
                    <p class="mb-0" style="font-size: 0.9rem; color: rgba(255, 255, 255, 0.8);">
                        <strong>Hotline:</strong> 119
                    </p>
                </div>
                <div class="col-md-4">
                    <h6 class="text-white mb-3">
                        <i class="fas fa-share-alt me-2"></i>
                        Media Sosial
                    </h6>
                    <div class="social-links">
                        <a href="https://instagram.com/bnn_kalbar" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://facebook.com/bnnkalbar" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="https://twitter.com/bnn_kalbar" target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://bnn.go.id" target="_blank" rel="noopener noreferrer">
                            <i class="fas fa-globe"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <hr class="my-3" style="border-color: rgba(255, 255, 255, 0.2);">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0" style="font-size: 0.85rem; color: rgba(255, 255, 255, 0.7);">
                        © 2025 NarcWatch
                    </p>
                </div>
                <div class="col-md-6 text-end">
                    <p class="mb-0" style="font-size: 0.85rem; color: rgba(255, 255, 255, 0.7);">
                        BNN Kalimantan Barat
                    </p>
                </div>
            </div>
        </div>
    </footer>

    {{-- SweetAlert2 JS --}}
    <script src="{{ asset('js/cdn/sweetalert2.min.js') }}"></script>
    
    {{-- Leaflet JS --}}
    <script src="{{ asset('js/cdn/leaflet.js') }}"></script>
    
    {{-- Leaflet MarkerCluster JS --}}
    <script src="{{ asset('js/cdn/leaflet.markercluster.js') }}"></script>
    
    {{-- Global SweetAlert Utilities --}}
    <script src="{{ asset('js/sweetalert-global.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
