@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="auth-page">
    <div class="container">
        <div class="auth-container">
            <div class="auth-header">
                <div class="auth-logos">
                    <img src="{{ asset('img/logo-bnn.png') }}" alt="Logo BNN" class="logo-bnn">
                    <img src="{{ asset('img/logo-NarcWatch.png') }}" alt="Logo NarcWatch" class="logo-narcwatch">
                </div>
                <h1 class="auth-title">Daftar Akun</h1>
                <p class="auth-subtitle">Sistem Informasi Geografis Narkoba<br>Badan Narkotika Nasional Provinsi Kalimantan Barat</p>
            </div>

            {{-- Step Progress Component --}}
            <x-step-progress 
                :currentStep="$currentStep ?? 1" 
                :totalSteps="3"
                :labels="['Akun', 'Data Diri', 'Keamanan']"
                class="auth-step-progress"
            />

        <form method="POST" action="{{ route('register') }}" id="registerForm">
            @csrf

            <!-- Step 1: Akun -->
            <div class="form-step active" id="step1-content">
                <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control @error('username') is-invalid @enderror" 
                       id="username" name="username" value="{{ old('username') }}" required>
                @error('username')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="step-buttons">
                <div></div>
                <button type="button" class="btn btn-primary" onclick="nextStep(1)">
                    Lanjutkan <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </div>

        <!-- Step 2: Data Diri -->
        <div class="form-step" id="step2-content">
            <div class="mb-3">
                <label for="full_name" class="form-label">Nama Lengkap</label>
                <input type="text" class="form-control @error('full_name') is-invalid @enderror" 
                       id="full_name" name="full_name" value="{{ old('full_name') }}" required>
                @error('full_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="phone_number" class="form-label">Nomor Telepon</label>
                <input type="text" class="form-control @error('phone_number') is-invalid @enderror" 
                       id="phone_number" name="phone_number" value="{{ old('phone_number') }}" required>
                @error('phone_number')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="step-buttons">
                <button type="button" class="btn btn-prev" onclick="prevStep(2)">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </button>
                <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                    Lanjutkan <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </div>
        </div>

        <!-- Step 3: Keamanan -->
        <div class="form-step" id="step3-content">
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       id="password" name="password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" 
                       id="password_confirmation" name="password_confirmation" required>
            </div>

            <div class="step-buttons">
                <button type="button" class="btn btn-prev" onclick="prevStep(3)">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2"></i>Daftar Akun
                </button>
            </div>
        </div>
        </form>

        <div class="auth-footer">
            <p>Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
            <p class="mt-2"><a href="{{ url('/') }}" class="text-muted"><i class="fas fa-home me-1"></i>Kembali ke Beranda</a></p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>

function nextStep(currentStep) {
    // Basic validation for each step
    if (currentStep === 1) {
        if (!validateStep1()) return;
    } else if (currentStep === 2) {
        if (!validateStep2()) return;
    }

    // Hide current step
    document.getElementById(`step${currentStep}-content`).classList.remove('active');
    // Show next step
    document.getElementById(`step${currentStep + 1}-content`).classList.add('active');
    
    // Update progress indicators - using component data attributes
    updateStepProgress(currentStep + 1);
}

function prevStep(currentStep) {
    // Hide current step
    document.getElementById(`step${currentStep}-content`).classList.remove('active');
    // Show previous step
    document.getElementById(`step${currentStep - 1}-content`).classList.add('active');
    
    // Update progress indicators - using component data attributes
    updateStepProgress(currentStep - 1);
}

function updateStepProgress(step) {
    // Get the step progress container
    const stepContainer = document.querySelector('.step-progress-container');
    if (!stepContainer) return;
    
    // Update data attribute
    stepContainer.setAttribute('data-current-step', step);
    
    // Update step progress class
    const stepProgress = stepContainer.querySelector('.step-progress');
    if (stepProgress) {
        // Remove all step classes
        stepProgress.classList.remove('step-1', 'step-2', 'step-3');
        // Add current step class
        stepProgress.classList.add(`step-${step}`);
        
        // Update individual step items using ID
        for (let i = 1; i <= 3; i++) {
            const stepElement = document.getElementById(`step${i}`);
            if (stepElement) {
                stepElement.classList.remove('active', 'completed');
                
                if (i < step) {
                    stepElement.classList.add('completed');
                } else if (i === step) {
                    stepElement.classList.add('active');
                }
            }
        }
    }
}

function validateStep1() {
    const username = document.getElementById('username').value;
    const email = document.getElementById('email').value;
    
    if (!username || !email) {
        Swal.fire({
            icon: 'warning',
            title: 'Field Kosong',
            text: 'Silakan lengkapi semua field yang diperlukan',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (!isValidEmail(email)) {
        Swal.fire({
            icon: 'error',
            title: 'Email Tidak Valid',
            text: 'Silakan masukkan alamat email yang valid',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    return true;
}

function validateStep2() {
    const fullName = document.getElementById('full_name').value;
    const phoneNumber = document.getElementById('phone_number').value;
    
    if (!fullName || !phoneNumber) {
        Swal.fire({
            icon: 'warning',
            title: 'Field Kosong',
            text: 'Silakan lengkapi semua field yang diperlukan',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    if (!isValidPhoneNumber(phoneNumber)) {
        Swal.fire({
            icon: 'error',
            title: 'Nomor Telepon Tidak Valid',
            text: 'Silakan masukkan nomor telepon yang valid (10-13 digit)',
            confirmButtonText: 'OK'
        });
        return false;
    }
    
    return true;
}

function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhoneNumber(phone) {
    return /^[0-9]{10,13}$/.test(phone.replace(/[-\s]/g, ''));
}

// Handle form submission with SweetAlert
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Show loading
    Swal.fire({
        title: 'Mendaftarkan Akun...',
        text: 'Mohon tunggu sebentar',
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    // Submit form
    this.submit();
});

// Prevent form submission on enter key
document.getElementById('registerForm').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
    }
});

// Handle server-side validation errors
@if ($errors->any())
    document.addEventListener('DOMContentLoaded', function() {
        const errors = @json($errors->all());
        Swal.fire({
            icon: 'error',
            title: 'Validasi Gagal',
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