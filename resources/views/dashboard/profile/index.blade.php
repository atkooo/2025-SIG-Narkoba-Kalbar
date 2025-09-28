@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container py-4">
    <div class="profile-header card mb-4">
        <div class="card-body d-flex align-items-center">
            <div class="profile-avatar me-3">
                <div class="avatar-circle">{{ strtoupper(substr($user->full_name, 0, 1)) }}</div>
            </div>
            <div class="flex-grow-1">
                <h4 class="mb-1">{{ $user->full_name }}</h4>
                <div class="text-muted small">{{ $user->email }}</div>
            </div>
            <span class="badge bg-primary rounded-pill text-uppercase">{{ $user->role }}</span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card profile-form-card">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-user-edit me-2"></i>Update Profile
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="full_name" class="form-label fw-semibold">
                                <i class="fas fa-user me-1 text-primary"></i>Full Name
                            </label>
                            <input type="text" class="form-control form-control-lg @error('full_name') is-invalid @enderror" 
                                id="full_name" name="full_name" value="{{ old('full_name', $user->full_name) }}"
                                placeholder="Enter your full name">
                            @error('full_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold">
                                <i class="fas fa-envelope me-1 text-primary"></i>Email Address
                            </label>
                            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                id="email" name="email" value="{{ old('email', $user->email) }}"
                                placeholder="Enter your email address">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="phone_number" class="form-label fw-semibold">
                                <i class="fas fa-phone me-1 text-primary"></i>Phone Number
                            </label>
                            <input type="text" class="form-control form-control-lg @error('phone_number') is-invalid @enderror" 
                                id="phone_number" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                                placeholder="Enter your phone number">
                            @error('phone_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-save me-2"></i>Update Profile
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card profile-form-card">
                <div class="card-header bg-gradient-warning text-white">
                    <h5 class="card-title mb-0 d-flex align-items-center">
                        <i class="fas fa-lock me-2"></i>Change Password
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('dashboard.profile.password') }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="current_password" class="form-label fw-semibold">
                                <i class="fas fa-key me-1 text-warning"></i>Current Password
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg @error('current_password') is-invalid @enderror" 
                                    id="current_password" name="current_password" placeholder="Enter current password">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">
                                <i class="fas fa-lock me-1 text-warning"></i>New Password
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                    id="password" name="password" placeholder="Enter new password">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold">
                                <i class="fas fa-check-circle me-1 text-warning"></i>Confirm New Password
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control form-control-lg" 
                                    id="password_confirmation" name="password_confirmation" placeholder="Confirm new password">
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation')">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-warning btn-lg w-100">
                            <i class="fas fa-shield-alt me-2"></i>Change Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const button = field.nextElementSibling.querySelector('i');
    
    if (field.type === 'password') {
        field.type = 'text';
        button.classList.remove('fa-eye');
        button.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        button.classList.remove('fa-eye-slash');
        button.classList.add('fa-eye');
    }
}
</script>
@endsection