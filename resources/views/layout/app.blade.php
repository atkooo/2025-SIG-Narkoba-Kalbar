<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <!-- Theme colors and styles -->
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
            background: linear-gradient(135deg, var(--bg-light) 0%, #bdc3c7 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        h1 {
            color: black;
            font-size: 30px;
        }

        .sidebar {
            background: var(--primary-blue);
            min-height: 100vh;
            color: #fff;
            padding-top: 0;
            width: 250px;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 10px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.1);
        }

        .sidebar-header img {
            width: 40px;
            height: auto;
            margin-right: 5px;
            font-weight: 500;
        }

        .sidebar a {
            color: #bdc3c7;
            display: block;
            padding: 12px 20px;
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
            position: relative;
        }

        .sidebar a:before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, var(--light-blue), var(--lighter-blue));
            transition: width 0.3s ease;
        }

        .sidebar a:hover:before,
        .sidebar a.active:before {
            width: 4px;
        }

        .sidebar a.active,
        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            transform: translateX(5px);
        }

        .sidebar a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .content {
            padding: 20px 30px;
            margin-left: 250px;
            min-height: 100vh;
        }

        .navbar {
            background: linear-gradient(90deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
            margin-left: 250px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .navbar-brand {
            color: var(--light-blue) !important;
            font-weight: 600;
            font-size: 1.3rem;
        }

        .navbar-nav .nav-link {
            color: #ecf0f1 !important;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        .btn-primary {
            background: var(--secondary-blue);
            border: none;
            border-radius: 15px;
            margin-top: 20px;
        }

        .btn-danger {
            border: none;
            border-radius: 15px;
            margin-top: 20px;
        }

        .btn-success {
            border: none;
            border-radius: 15px;
            margin-top: 20px;
        }
        .btn-secondary {
            border: none;
            border-radius: 15px;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
                transition: margin-left 0.3s ease;
            }

            .sidebar.show {
                margin-left: 0;
            }

            .content,
            .navbar {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block !important;
            }
        }

        .sidebar-toggle {
            display: none;
        }
    </style>
    @stack('styles')
    @yield('styles')
</head>

<body>

    <nav class="navbar navbar-expand-lg">
        <button class="navbar-toggler sidebar-toggle" type="button">
            <i class="fas fa-bars text-white"></i>
        </button>
        <a class="navbar-brand d-flex align-items-center" href="#">

        </a>
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="#">
                <i class="fas fa-user me-1"></i>Admin
            </a>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.querySelector('.sidebar-toggle');
            const sidebar = document.getElementById('sidebar');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                });
            }
        });
    </script>
    @stack('scripts')
    @yield('scripts')
</body>

</html>
