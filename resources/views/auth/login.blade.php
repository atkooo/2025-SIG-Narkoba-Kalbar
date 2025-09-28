@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-page">
    <div class="container">
        <div class="auth-container">
            <div class="auth-header">
                <div class="auth-logos">
                    <img src="{{ asset('img/logo-bnn.png') }}" alt="Logo BNN" class="logo-bnn">
                    <img src="{{ asset('img/logo-NarcWatch.png') }}" alt="Logo NarcWatch" class="logo-narcwatch">
                </div>
                <h1 class="auth-title">Selamat Datang</h1>
                <p class="auth-subtitle">Sistem Informasi Geografis Narkoba<br>Badan Narkotika Nasional Provinsi Kalimantan Barat</p>
            </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" 
                       id="username" name="username" value="{{ old('username') }}" required autofocus>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       id="password" name="password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem
            </button>

            <div class="auth-footer">
                <p>Belum memiliki akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
                <p class="mt-2"><a href="{{ url('/') }}" class="text-muted"><i class="fas fa-home me-1"></i>Kembali ke Beranda</a></p>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Handle form submission with SweetAlert
document.querySelector('form').addEventListener('submit', function(e) {
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    
    if (!username || !password) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Field Kosong',
            text: 'Silakan lengkapi username dan password',
            confirmButtonText: 'OK'
        });
        return;
    }
    
    // Show loading
    Swal.fire({
        title: 'Memproses Login...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
});

// Handle server-side validation errors
@if ($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        const errors = @json($errors->all());
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            html: errors.join('<br>'),
            confirmButtonText: 'OK'
        });
    });
@endif

// Handle success message from session
@if (session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    });
@endif

// Handle error message from session
@if (session('error'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Terjadi Kesalahan',
            text: '{{ session('error') }}',
            confirmButtonText: 'OK'
        });
    });
@endif
</script>
@endsection