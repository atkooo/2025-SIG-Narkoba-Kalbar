<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard')</title>

    {{-- Main CSS & JS dari Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Additional CSS --}}
    @stack('styles')
    
    {{-- Additional head scripts --}}
    @stack('head-scripts')
</head>

<body class="dashboard-page">
    <nav class="navbar navbar-expand-lg">
        <button class="navbar-toggler sidebar-toggle" type="button">
            <i class="fas fa-bars text-white"></i>
        </button>
        <a class="navbar-brand d-flex align-items-center" href="#">

        </a>
        <div class="navbar-nav ms-auto">
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user me-1"></i>{{ Auth::user()->full_name }} ({{ ucfirst(Auth::user()->role) }})
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="{{ route('dashboard.profile') }}"><i class="fas fa-user-circle me-2"></i>Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="{{ asset('img/logo-bnn.png') }}" alt="BNN">
            SIG Narkoba Kalbar
        </div>
        <nav class="mt-3">
            <a href="{{ url('/dashboard') }}">
                <i class="fas fa-home"></i>Dashboard
            </a>
            <a href="{{ url('/map') }}">
                <i class="fas fa-map-marked-alt"></i>Peta Cluster
            </a>
            <a href="{{ url('/cases') }}">
                <i class="fas fa-plus-circle"></i>Tambah Data Kasus
            </a>
            <a href="{{ url('/laporan') }}">
                <i class="fas fa-file-alt"></i>Laporan
            </a>
            <a href="{{ url('/lihat-data') }}">
                <i class="fas fa-database"></i>Lihat Data
            </a>
            <a href="{{ url('/lihat-laporan') }}">
                <i class="fas fa-chart-bar"></i>Lihat Laporan
            </a>
        </nav>
    </div>
    <main class="content">
        @yield('content')
    </main>

    {{-- Additional scripts before closing body --}}
    @stack('scripts')
</body>

</html>