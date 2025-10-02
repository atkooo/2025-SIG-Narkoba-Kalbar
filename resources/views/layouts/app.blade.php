<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard')</title>

    {{-- Main CSS & JS dari Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    {{-- Font Awesome CSS --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    {{-- SweetAlert2 CSS --}}
    <link rel="stylesheet" href="{{ asset('css/cdn/sweetalert2.min.css') }}">
    
    {{-- Leaflet CSS --}}
    <link rel="stylesheet" href="{{ asset('css/cdn/leaflet.css') }}">
    
    {{-- Leaflet MarkerCluster CSS --}}
    <link rel="stylesheet" href="{{ asset('css/cdn/markercluster.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cdn/markercluster-default.css') }}">
    
    {{-- DataTables CSS --}}
    <link rel="stylesheet" href="{{ asset('css/datatables/dataTables.dataTables.min.css') }}">
    
    {{-- Additional CSS --}}
    @stack('styles')
    
    <style>
    /* Profile image styles for navbar */
    .profile-nav-image {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }
    
    .profile-nav-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 16px;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }
    </style>
    
    {{-- Additional head scripts --}}
    @stack('head-scripts')
</head>

<body class="dashboard-page">
    <div class="sidebar-overlay" id="sidebar-overlay"></div>
    <nav class="navbar navbar-expand-lg">
        <button class="navbar-toggler sidebar-toggle" type="button" title="Toggle Sidebar">
            <i class="fas fa-bars"></i>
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
            <span class="sidebar-header-text">SIG Narkoba Kalbar</span>
        </div>
        <nav class="mt-3">
            <a href="{{ url('/dashboard') }}" data-tooltip="Dashboard" class="{{ request()->is('dashboard') && !request()->is('dashboard/cases*') ? 'active' : '' }}">
                <i class="fas fa-home"></i><span>Dashboard</span>
            </a>
            
            <a href="{{ route('dashboard.cases.index') }}" data-tooltip="Kasus" class="{{ request()->is('dashboard/cases*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-list"></i><span>Kasus</span>
            </a>
            
            <a href="{{ route('dashboard.suspects.index') }}" data-tooltip="Tersangka" class="{{ request()->is('dashboard/suspects*') ? 'active' : '' }}">
                <i class="fas fa-user-times"></i><span>Tersangka</span>
            </a>
            
            <a href="{{ route('dashboard.evidence.index') }}" data-tooltip="Barang Bukti" class="{{ request()->is('dashboard/evidence*') ? 'active' : '' }}">
                <i class="fas fa-boxes"></i><span>Barang Bukti</span>
            </a>
            
            <a href="{{ route('dashboard.locations.index') }}" data-tooltip="Lokasi" class="{{ request()->is('dashboard/locations*') ? 'active' : '' }}">
                <i class="fas fa-map-marker-alt"></i><span>Lokasi</span>
            </a>
            
            <a href="{{ route('dashboard.reports.index') }}" data-tooltip="Laporan" class="{{ request()->is('dashboard/reports*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i><span>Laporan</span>
            </a>
           
            <a href="{{ route('profile') }}" data-tooltip="Profile" class="{{ request()->is('profile*') ? 'active' : '' }}">
                <i class="fas fa-user-circle"></i><span>Profile</span>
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
    <script src="{{ asset('js/cdn/sweetalert2.min.js') }}"></script>
    
    {{-- Leaflet JS --}}
    <script src="{{ asset('js/cdn/leaflet.js') }}"></script>
    
    {{-- Leaflet MarkerCluster JS --}}
    <script src="{{ asset('js/cdn/leaflet.markercluster.js') }}"></script>
    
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