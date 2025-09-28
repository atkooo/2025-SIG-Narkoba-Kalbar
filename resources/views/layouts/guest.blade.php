<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIG NARKOBA KALBAR</title>

    {{-- Main CSS & JS dari Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CSS tambahan per halaman (opsional) --}}
    @yield('styles')
</head>
<body class="public-page">
    <!-- Decorative elements -->
    {{-- <div class="blue-decoration blue-decoration-1"></div>
    <div class="blue-decoration blue-decoration-2"></div>
    <div class="blue-decoration blue-decoration-3"></div> --}}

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
                    <li class="nav-item">
                        <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#searchModal">
                            <i class="fas fa-search"></i>
                        </a>
                    </li>
                    <li class="nav-item px-2">
                        <div class="vr bg-light opacity-75 h-100"></div>
                    </li>
                    {{-- Public pages --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="fas fa-home me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('map') ? 'active' : '' }}" href="{{ url('map') }}">
                            <i class="fas fa-map me-1"></i> Peta
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="#">
                            <i class="fas fa-list me-1"></i> Kontak
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('report') ? 'active' : '' }}" href="#">
                            <i class="fas fa-chart-bar me-1"></i> Lapor
                        </a>
                    </li>

                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" 
                            href="{{ route('cases.index') }}">
                                <i class="fas fa-home me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link btn btn-link">
                                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('login') ? 'active' : '' }}" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i> Login
                            </a>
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
                <a href="https://www.instagram.com/infobnn_prov_kalbar/" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://www.facebook.com/bnnpkalimantanbarat/" target="_blank"><i class="fab fa-facebook"></i></a>
                <a href="https://twitter.com/info_bnnpkalbar" target="_blank"><i class="fab fa-twitter"></i></a>
                <a href="https://kalbar.bnn.go.id" target="_blank"><i class="fas fa-globe"></i></a>
            </div>

            <!-- Search Modal -->
            {{-- <div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="searchModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header border-0">
                            <h5 class="modal-title" id="searchModalLabel">Pencarian</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="input-group">
                                <input type="text" class="form-control" id="searchInput" placeholder="Cari informasi..." aria-label="Search">
                                <button class="btn btn-primary" type="button" onclick="performSearch()">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>

    {{-- Script tambahan per halaman (opsional) --}}
    @yield('scripts')
</body>
</html>
