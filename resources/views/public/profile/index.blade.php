@extends('layouts.guest')

@php
    $pageClass = 'profile-page';
@endphp

@section('title', 'Profile - SIG Narkoba Kalbar')

@section('styles')
<style>
/* Override Bootstrap form controls for formal government design */
.profile-page .form-control,
.profile-page .form-control-lg {
    border-radius: 0 !important;
    border: 1px solid #ccc !important;
}

.profile-page .btn {
    border-radius: 0 !important;
    border: 1px solid #ccc !important;
}

.profile-page .btn-primary {
    border-color: var(--primary-blue) !important;
}

.profile-page .btn-outline-secondary {
    border-color: #ccc !important;
}

.profile-page .badge {
    border-radius: 0 !important;
}

.profile-page .card {
    border-radius: 0 !important;
    border: 1px solid #ddd !important;
}

.profile-page .input-group .form-control {
    border-radius: 0 !important;
}

.profile-page .input-group .btn {
    border-radius: 0 !important;
}

/* Profile image styles - Fixed sizes */
.profile-image-large {
    width: 80px !important;
    height: 80px !important;
    min-width: 80px !important;
    min-height: 80px !important;
    max-width: 80px !important;
    max-height: 80px !important;
    border-radius: 50%;
    object-fit: cover !important;
    object-position: center !important;
    border: 3px solid #ddd;
    flex-shrink: 0;
    display: block;
}

.avatar-circle {
    width: 80px !important;
    height: 80px !important;
    min-width: 80px !important;
    min-height: 80px !important;
    max-width: 80px !important;
    max-height: 80px !important;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 32px;
    border: 3px solid #ddd;
    flex-shrink: 0;
}

.image-upload-area {
    border: 2px dashed #ccc;
    border-radius: 8px;
    padding: 20px;
    text-align: center;
    background: #f8f9fa;
    transition: all 0.3s ease;
    min-height: 200px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
}

.image-upload-area:hover {
    border-color: var(--primary-blue);
    background: #e3f2fd;
}

.image-upload-area.dragover {
    border-color: var(--primary-blue);
    background: #e3f2fd;
}

#imagePreviewContainer {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    width: 100% !important;
    text-align: center !important;
}

.image-preview,
#imagePreview,
#currentImagePreview {
    width: 200px !important;
    height: 200px !important;
    min-width: 200px !important;
    min-height: 200px !important;
    max-width: 200px !important;
    max-height: 200px !important;
    border-radius: 50% !important;
    margin: 10px auto !important;
    display: block !important;
    object-fit: cover !important;
    object-position: center !important;
    flex-shrink: 0 !important;
    background-color: #f8f9fa !important;
    border: 3px solid #ddd !important;
    box-sizing: border-box !important;
}

/* Additional specificity to override any global styles */
.profile-page .image-preview,
.profile-page #imagePreview,
.profile-page #currentImagePreview {
    width: 200px !important;
    height: 200px !important;
    min-width: 200px !important;
    min-height: 200px !important;
    max-width: 200px !important;
    max-height: 200px !important;
    border-radius: 50% !important;
}

/* Ensure profile header images don't expand */
.profile-header .profile-avatar {
    flex-shrink: 0;
}

.profile-header .profile-avatar .profile-image-large,
.profile-header .profile-avatar .avatar-circle {
    flex-shrink: 0;
}

/* Public profile specific styles */
.public-profile-container {
    min-height: calc(100vh - 200px);
    padding-top: 100px;
}

.profile-breadcrumb {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 30px;
}

.profile-breadcrumb a {
    color: #667eea;
    text-decoration: none;
}

.profile-breadcrumb a:hover {
    color: #764ba2;
}
</style>
@endsection

@section('content')
<div class="public-profile-container">
    <div class="container">
        <!-- Breadcrumb -->
        <div class="profile-breadcrumb">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('public.index') }}">
                            <i class="fas fa-home"></i>
                            Beranda
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="fas fa-user-circle"></i>
                        Profile
                    </li>
                </ol>
            </nav>
        </div>

        <div class="profile-header card mb-4">
            <div class="card-body d-flex align-items-center">
                <div class="profile-avatar me-3">
                    @if($user->profile_image)
                        <img src="{{ $user->profile_image_url }}" alt="Profile" class="profile-image-large">
                    @else
                        <div class="avatar-circle">{{ strtoupper(substr($user->full_name, 0, 1)) }}</div>
                    @endif
                </div>
                <div class="flex-grow-1">
                    <h4 class="mb-1">{{ $user->full_name }}</h4>
                    <div class="text-muted small">{{ $user->email }}</div>
                </div>
                <span class="badge bg-primary text-uppercase">{{ $user->role }}</span>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card profile-form-card">
                    <div class="card-header bg-gradient-primary text-white">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="fas fa-user-edit me-2"></i>Update Profile
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="profileUpdateForm" action="{{ route('public.profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <!-- Profile Image Upload Section -->
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    <i class="fas fa-camera me-1 text-primary"></i>Profile Image
                                </label>
                                <div class="image-upload-area" id="imageUploadArea">
                                    <div id="imagePreviewContainer">
                                        @if($user->profile_image)
                                            <img src="{{ $user->profile_image_url }}" alt="Current Profile" class="image-preview" id="currentImagePreview" style="width: 200px !important; height: 200px !important; object-fit: cover !important; margin: 10px auto !important; display: block !important; border-radius: 50% !important;">
                                            <div class="mt-3 text-center">
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteProfileImage(event)">
                                                    <i class="fas fa-trash me-1"></i>Remove Image
                                                </button>
                                            </div>
                                        @else
                                            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                            <p class="text-muted mb-2">Drag & drop your image here or click to browse</p>
                                            <p class="text-muted small">Supports: JPG, PNG, GIF (Max: 2MB)</p>
                                        @endif
                                    </div>
                                    <input type="file" id="profileImageInput" name="profile_image" accept="image/*" style="display: none;">
                                </div>
                                @error('profile_image')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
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
                    <div class="card-header bg-gradient-primary text-white">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="fas fa-lock me-2"></i>Change Password
                        </h5>
                    </div>
                    <div class="card-body">
                        <form id="passwordChangeForm" action="{{ route('public.profile.password') }}" method="POST">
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

                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-shield-alt me-2"></i>Change Password
                            </button>
                        </form>
                    </div>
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

// Profile Update Form Handler
document.getElementById('profileUpdateForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    // Show loading
    const loadingAlert = showLoading('Memperbarui Profile...', 'Mohon tunggu sebentar');
    
    // Disable submit button
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    
    try {
        const response = await fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const result = await response.json();
        
        if (response.ok) {
            // Close loading
            loadingAlert.close();
            
            // Show success notification
            showSuccess('Berhasil!', 'Profile berhasil diperbarui');
            
            // Reset form state
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
            
            // Clear preview flag if exists
            const imagePreviewContainer = document.getElementById('imagePreviewContainer');
            imagePreviewContainer.removeAttribute('data-has-preview');
            
            // Reload page after a short delay to show updated data
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            // Close loading
            loadingAlert.close();
            
            // Show error notification
            if (result.errors) {
                showValidationError(result.errors);
            } else {
                showError('Gagal!', result.message || 'Terjadi kesalahan saat memperbarui profile');
            }
            
            // Reset form state
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }
    } catch (error) {
        // Close loading
        loadingAlert.close();
        
        // Show error notification
        showError('Gagal!', 'Terjadi kesalahan jaringan. Silakan coba lagi.');
        
        // Reset form state
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
    }
});

// Password Change Form Handler
document.getElementById('passwordChangeForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.innerHTML;
    
    // Show loading
    const loadingAlert = showLoading('Mengubah Password...', 'Mohon tunggu sebentar');
    
    // Disable submit button
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    
    try {
        const response = await fetch(this.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const result = await response.json();
        
        if (response.ok) {
            // Close loading
            loadingAlert.close();
            
            // Show success notification
            showSuccess('Berhasil!', 'Password berhasil diubah');
            
            // Reset form
            this.reset();
            
            // Reset form state
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        } else {
            // Close loading
            loadingAlert.close();
            
            // Show error notification
            if (result.errors) {
                showValidationError(result.errors);
            } else {
                showError('Gagal!', result.message || 'Terjadi kesalahan saat mengubah password');
            }
            
            // Reset form state
            submitButton.disabled = false;
            submitButton.innerHTML = originalText;
        }
    } catch (error) {
        // Close loading
        loadingAlert.close();
        
        // Show error notification
        showError('Gagal!', 'Terjadi kesalahan jaringan. Silakan coba lagi.');
        
        // Reset form state
        submitButton.disabled = false;
        submitButton.innerHTML = originalText;
    }
});

// Show success notification if redirected with success message
@if(session('success'))
    document.addEventListener('DOMContentLoaded', function() {
        showSuccess('Berhasil!', '{{ session('success') }}');
    });
@endif

// Image upload functionality
document.addEventListener('DOMContentLoaded', function() {
    const imageUploadArea = document.getElementById('imageUploadArea');
    const profileImageInput = document.getElementById('profileImageInput');
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');

    // Click to upload
    imageUploadArea.addEventListener('click', function() {
        profileImageInput.click();
    });

    // File input change
    profileImageInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            previewImage(file);
        }
    });

    // Drag and drop functionality
    imageUploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        imageUploadArea.classList.add('dragover');
    });

    imageUploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        imageUploadArea.classList.remove('dragover');
    });

    imageUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        imageUploadArea.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            const file = files[0];
            if (file.type.startsWith('image/')) {
                profileImageInput.files = files;
                previewImage(file);
            } else {
                showError('Error!', 'Please select a valid image file.');
            }
        }
    });

    function previewImage(file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            imagePreviewContainer.innerHTML = `
                <img src="${e.target.result}" alt="Preview" class="image-preview" id="imagePreview" style="width: 200px !important; height: 200px !important; object-fit: cover !important; margin: 10px auto !important; display: block !important; border-radius: 50% !important;">
                <div class="mt-3 text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeImagePreview(event)">
                        <i class="fas fa-times me-1"></i>Remove
                    </button>
                </div>
            `;
            // Mark that we have a preview (not saved image)
            imagePreviewContainer.setAttribute('data-has-preview', 'true');
        };
        reader.readAsDataURL(file);
    }
});

function removeImagePreview(event) {
    // Prevent event bubbling to avoid triggering image upload
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    
    const imagePreviewContainer = document.getElementById('imagePreviewContainer');
    const profileImageInput = document.getElementById('profileImageInput');
    
    // Check if we're removing a preview (not saved image)
    const hasPreview = imagePreviewContainer.getAttribute('data-has-preview') === 'true';
    
    if (hasPreview) {
        // If it's just a preview (not saved), restore to original state
        @if($user->profile_image)
            imagePreviewContainer.innerHTML = `
                <img src="{{ $user->profile_image_url }}" alt="Current Profile" class="image-preview" id="currentImagePreview" style="width: 200px !important; height: 200px !important; object-fit: cover !important; margin: 10px auto !important; display: block !important; border-radius: 50% !important;">
                <div class="mt-3 text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteProfileImage(event)">
                        <i class="fas fa-trash me-1"></i>Remove Image
                    </button>
                </div>
            `;
        @else
            imagePreviewContainer.innerHTML = `
                <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-2">Drag & drop your image here or click to browse</p>
                <p class="text-muted small">Supports: JPG, PNG, GIF (Max: 2MB)</p>
            `;
        @endif
        // Remove the preview flag
        imagePreviewContainer.removeAttribute('data-has-preview');
    }
    
    // Clear the file input
    profileImageInput.value = '';
}

function deleteProfileImage(event) {
    // Prevent event bubbling to avoid triggering image upload
    if (event) {
        event.stopPropagation();
        event.preventDefault();
    }
    
    // Show confirmation dialog using SweetAlert
    Swal.fire({
        title: 'Hapus Gambar Profil?',
        text: 'Apakah Anda yakin ingin menghapus gambar profil? Tindakan ini tidak dapat dibatalkan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'swal2-popup-custom'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            const loadingAlert = showLoading('Menghapus Gambar...', 'Mohon tunggu sebentar');
            
            // Make delete request
            fetch('{{ route('public.profile.image.delete') }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                loadingAlert.close();
                
                if (data.success) {
                    // Show success alert
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Gambar profil berhasil dihapus',
                        timer: 2000,
                        timerProgressBar: true,
                        showConfirmButton: false,
                        toast: true,
                        position: 'top-end'
                    });
                    
                    // Reload page to show updated state
                    setTimeout(() => {
                        window.location.reload();
                    }, 2000);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: data.message || 'Gagal menghapus gambar profil',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                loadingAlert.close();
                showError('Gagal!', 'Terjadi kesalahan jaringan. Silakan coba lagi.');
            });
        }
    });
}
</script>
@endsection
