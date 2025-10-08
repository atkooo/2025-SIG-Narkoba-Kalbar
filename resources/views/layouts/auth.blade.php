<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title') - NarcWatch | Sistem Informasi Geografis Narkoba Kalimantan Barat</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('img/logo-bnn.png') }}" type="image/png">
    
    <!-- Bootstrap CSS -->
    <link href="{{ asset('css/cdn/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="{{ asset('css/cdn/sweetalert2.min.css') }}">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @yield('content')

    <!-- Bootstrap JS -->
    <script src="{{ asset('js/cdn/bootstrap.bundle.min.js') }}"></script>
    
    <!-- SweetAlert2 JS -->
    <script src="{{ asset('js/cdn/sweetalert2.min.js') }}"></script>
    
    <!-- Global SweetAlert Utilities -->
    <script src="{{ asset('js/sweetalert-global.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
