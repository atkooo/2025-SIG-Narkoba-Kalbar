<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard')</title>

    {{-- Main CSS & JS dari Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- SweetAlert2 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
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
                    <div class="d-flex flex-column align-items-end">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-user me-1"></i>{{ Auth::user()->full_name }} ({{ ucfirst(Auth::user()->role) }})
                        </div>
                        <small class="text-white-50" style="font-size: 0.7rem;">
                            <i class="fas fa-clock me-1"></i>
                            <span id="current-time">{{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i:s') }} WIB</span>
                        </small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-user-circle me-2"></i>Profile</a></li>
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
            <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard*') ? 'active' : '' }}">
                <i class="fas fa-home"></i>Dashboard
            </a>
            <a href="{{ url('/map') }}" class="{{ request()->is('map*') || request()->is('export*') ? 'active' : '' }}">
                <i class="fas fa-map-marked-alt"></i>Peta Cluster
            </a>
            <a href="{{ url('/cases') }}" class="{{ request()->is('cases*') || request()->is('wizard*') || request()->is('suspects*') || request()->is('evidences*') || request()->is('tkp*') ? 'active' : '' }}">
                <i class="fas fa-plus-circle"></i>Tambah Data Kasus
            </a>
            <a href="{{ url('/laporan') }}" class="{{ request()->is('laporan*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>Laporan
            </a>
            <a href="{{ url('/lihat-data') }}" class="{{ request()->is('lihat-data*') ? 'active' : '' }}">
                <i class="fas fa-database"></i>Lihat Data
            </a>
            <a href="{{ url('/lihat-laporan') }}" class="{{ request()->is('lihat-laporan*') ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>Lihat Laporan
            </a>
            <a href="{{ route('profile') }}" class="{{ request()->is('profile*') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i>Profile
            </a>
        </nav>
    </div>
    <main class="content">
        {{-- Breadcrumb Section --}}
        @hasSection('breadcrumb')
            <nav aria-label="breadcrumb" class="breadcrumb-nav">
                <div class="container-fluid">
                    <ol class="breadcrumb">
                        @yield('breadcrumb')
                    </ol>
                </div>
            </nav>
        @endif
        
        @yield('content')
    </main>

    {{-- SweetAlert2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    {{-- Global SweetAlert Utilities --}}
    <script src="{{ asset('js/sweetalert-global.js') }}"></script>
    
    {{-- Additional scripts before closing body --}}
    @stack('scripts')
    
    <script>
    // Update current time every second
    function updateCurrentTime() {
        const now = new Date();
        const options = {
            timeZone: 'Asia/Jakarta',
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };
        
        const timeString = now.toLocaleString('id-ID', options) + ' WIB';
        const timeElement = document.getElementById('current-time');
        if (timeElement) {
            timeElement.textContent = timeString;
        }
    }

    // Update time immediately and then every second
    document.addEventListener('DOMContentLoaded', function() {
        updateCurrentTime();
        setInterval(updateCurrentTime, 1000);
    });
    </script>
</body>

</html>