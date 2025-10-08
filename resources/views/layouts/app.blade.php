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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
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
    
    /* Navigation Group Styles */
    .nav-group {
        margin: 8px 0;
    }
    
    .nav-group-header {
        display: flex;
        align-items: center;
        padding: 12px 16px;
        color: rgba(255, 255, 255, 0.8);
        cursor: pointer;
        transition: all 0.3s ease;
        border-radius: 8px;
        margin: 4px 8px;
        position: relative;
    }
    
    .nav-group-header:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: white;
    }
    
    .nav-group-header i:first-child {
        margin-right: 12px;
        width: 20px;
        text-align: center;
    }
    
    .nav-group-header span {
        flex: 1;
        font-weight: 500;
    }
    
    .nav-group-arrow {
        transition: transform 0.3s ease;
        font-size: 12px;
    }
    
    .nav-group-content {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        background-color: rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        margin: 4px 8px;
    }
    
    .nav-group-content.expanded {
        max-height: 300px;
    }
    
    .nav-group-content a {
        display: flex;
        align-items: center;
        padding: 10px 16px 10px 48px;
        color: rgba(255, 255, 255, 0.7);
        text-decoration: none;
        transition: all 0.3s ease;
        border-radius: 6px;
        margin: 2px 8px;
    }
    
    .nav-group-content a:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: white;
    }
    
    .nav-group-content a.active {
        background-color: rgba(255, 255, 255, 0.15);
        color: white;
        font-weight: 500;
    }
    
    .nav-group-content a i {
        margin-right: 12px;
        width: 16px;
        text-align: center;
        font-size: 14px;
    }
    
    /* Auto-expand if any child is active */
    .nav-group:has(.nav-group-content a.active) .nav-group-content {
        max-height: 300px;
    }
    
    .nav-group:has(.nav-group-content a.active) .nav-group-arrow {
        transform: rotate(180deg);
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
        
            
            <a href="{{ route('dashboard.reports.index') }}" data-tooltip="Laporan" class="{{ request()->is('dashboard/reports*') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i><span>Laporan</span>
            </a>
               
            {{-- Master Data Group --}}
            <div class="nav-group">
                <div class="nav-group-header" onclick="toggleNavGroup('master-data')">
                    <i class="fas fa-database"></i><span>Master Data</span>
                    <i class="fas fa-chevron-down nav-group-arrow" id="master-data-arrow"></i>
                </div>
                <div class="nav-group-content" id="master-data-content">
                    <a href="{{ route('dashboard.suspects.index') }}" data-tooltip="Tersangka" class="{{ request()->is('dashboard/suspects*') ? 'active' : '' }}">
                        <i class="fas fa-user-times"></i><span>Tersangka</span>
                    </a>
                    
                    <a href="{{ route('dashboard.evidence.index') }}" data-tooltip="Barang Bukti" class="{{ request()->is('dashboard/evidence*') ? 'active' : '' }}">
                        <i class="fas fa-boxes"></i><span>Barang Bukti</span>
                    </a>
                    
                    <a href="{{ route('dashboard.locations.index') }}" data-tooltip="Lokasi" class="{{ request()->is('dashboard/locations*') ? 'active' : '' }}">
                        <i class="fas fa-map-marker-alt"></i><span>Lokasi</span>
                    </a>
                </div>
            </div>
            
            {{-- Admin Management Group --}}
            @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('super_admin'))
            <div class="nav-group">
                <div class="nav-group-header" onclick="toggleNavGroup('admin-management')">
                    <i class="fas fa-cogs"></i><span>Admin Management</span>
                    <i class="fas fa-chevron-down nav-group-arrow" id="admin-management-arrow"></i>
                </div>
                <div class="nav-group-content" id="admin-management-content">
                    <a href="{{ route('dashboard.roles.index') }}" data-tooltip="Role Management" class="{{ request()->is('dashboard/roles*') ? 'active' : '' }}">
                        <i class="fas fa-user-shield"></i><span>Role Management</span>
                    </a>
                    
                    <a href="{{ route('dashboard.permissions.index') }}" data-tooltip="Permission Management" class="{{ request()->is('dashboard/permissions*') ? 'active' : '' }}">
                        <i class="fas fa-key"></i><span>Permission Management</span>
                    </a>
                </div>
            </div>
            @endif
            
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
    <script src="{{ asset('js/datatables/dataTables.js') }}"></script>
    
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
    
    {{-- Session Flash Messages Handler --}}
    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showSuccess('Berhasil!', '{{ session('success') }}');
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showError('Terjadi Kesalahan', '{{ session('error') }}');
            });
        </script>
    @endif

    @if(session('warning'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showWarning('Peringatan', '{{ session('warning') }}');
            });
        </script>
    @endif

    @if(session('info'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                showInfo('Informasi', '{{ session('info') }}');
            });
        </script>
    @endif

    @if($errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const errors = @json($errors->all());
                showValidationError(errors);
            });
        </script>
    @endif
    
    <script>
    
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

    
    function toggleNavGroup(groupId) {
        const content = document.getElementById(groupId + '-content');
        const arrow = document.getElementById(groupId + '-arrow');
        
        if (content.classList.contains('expanded')) {
            content.classList.remove('expanded');
            arrow.style.transform = 'rotate(0deg)';
        } else {
            content.classList.add('expanded');
            arrow.style.transform = 'rotate(180deg)';
        }
    }

    
    document.addEventListener('DOMContentLoaded', function() {
        updateCurrentTime();
        setInterval(updateCurrentTime, 1000);
        
        
        const masterDataGroup = document.querySelector('.nav-group');
        const activeChild = masterDataGroup.querySelector('.nav-group-content a.active');
        if (activeChild) {
            const content = document.getElementById('master-data-content');
            const arrow = document.getElementById('master-data-arrow');
            content.classList.add('expanded');
            arrow.style.transform = 'rotate(180deg)';
        }
    });
    </script>
</body>

</html>
