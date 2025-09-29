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
    
    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="{{ asset('css/datatables/dataTables.dataTables.min.css') }}">
    
    {{-- Additional CSS --}}
    @stack('styles')
    
    <style>
    /* Profile image styles for navbar - Fixed constant sizes */
    .profile-nav-image {
        width: 40px !important;
        height: 40px !important;
        min-width: 40px;
        min-height: 40px;
        max-width: 40px;
        max-height: 40px;
        border-radius: 50%;
        object-fit: cover;
        object-position: center;
        border: 2px solid rgba(255, 255, 255, 0.3);
        flex-shrink: 0;
        display: block;
    }
    
    .profile-nav-avatar {
        width: 40px !important;
        height: 40px !important;
        min-width: 40px;
        min-height: 40px;
        max-width: 40px;
        max-height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 16px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        flex-shrink: 0;
    }
    
    /* Ensure navbar profile container doesn't expand */
    .navbar-nav .nav-item .nav-link .d-flex {
        max-width: 100%;
        overflow: hidden;
    }
    
    .navbar-nav .nav-item .nav-link .d-flex .profile-nav-image,
    .navbar-nav .nav-item .nav-link .d-flex .profile-nav-avatar {
        flex-shrink: 0;
    }
    </style>
    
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
                    <div class="d-flex align-items-center">
                        @if(Auth::user()->profile_image)
                            <img src="{{ Auth::user()->profile_image_url }}" alt="Profile" class="profile-nav-image me-2">
                        @else
                            <div class="profile-nav-avatar me-2">{{ strtoupper(substr(Auth::user()->full_name, 0, 1)) }}</div>
                        @endif
                        <div class="d-flex flex-column align-items-start">
                            <div class="d-flex align-items-center">
                                {{ Auth::user()->full_name }} ({{ ucfirst(Auth::user()->role) }})
                            </div>
                            <small class="text-white-50" style="font-size: 0.7rem;">
                                <i class="fas fa-clock me-1"></i>
                                <span id="current-time">{{ now()->setTimezone('Asia/Jakarta')->format('d M Y, H:i:s') }} WIB</span>
                            </small>
                        </div>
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
            <a href="{{ url('/dashboard') }}" class="{{ request()->is('dashboard') && !request()->is('dashboard/cases*') ? 'active' : '' }}">
                <i class="fas fa-home"></i>Dashboard
            </a>
            
            <a href="{{ route('dashboard.cases.index') }}" class="{{ request()->is('dashboard/cases*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i>Kasus
            </a>
            
            <a href="{{ route('dashboard.suspects.index') }}" class="{{ request()->is('dashboard/suspects*') ? 'active' : '' }}">
                <i class="fas fa-user-times"></i>Tersangka
            </a>
            
            <a href="{{ route('dashboard.evidence.index') }}" class="{{ request()->is('dashboard/evidence*') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i>Barang Bukti
            </a>
            
            <a href="{{ route('dashboard.locations.index') }}" class="{{ request()->is('dashboard/locations*') ? 'active' : '' }}">
                <i class="fas fa-map-marker-alt"></i>Lokasi
            </a>
            
            <a href="{{ route('dashboard.reports.index') }}" class="{{ request()->is('dashboard/reports*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>Laporan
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

    {{-- jQuery --}}
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    
    {{-- DataTables JS --}}
    <script src="{{ asset('js/datatables/dataTables.min.js') }}"></script>
    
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