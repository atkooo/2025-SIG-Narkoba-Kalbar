@extends('layouts.app')
@section('title', 'Tambah Tersangka')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.suspects.index') }}">
            <i class="fas fa-user-times"></i> Tersangka
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-plus"></i> Tambah Tersangka
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Tambah Tersangka" 
        icon="fas fa-user-plus"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.suspects.index') }}" variant="secondary" icon="fas fa-arrow-left">
                Kembali ke Daftar
            </x-modern-button>
        </x-slot>
    </x-page-header>

    <!-- Form Section -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm bg-gradient-light">
                <div class="card-header bg-transparent border-0 py-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary rounded-circle p-2">
                                <i class="fas fa-user-plus text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 fw-bold text-dark">Form Data Tersangka</h6>
                            <small class="text-muted">Lengkapi data tersangka dengan informasi yang akurat</small>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                        <form action="{{ route('dashboard.suspects.store') }}" method="POST" id="suspectForm">
                            @csrf
                            
                            <div class="row">
                                <!-- Informasi Pribadi -->
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-user me-2"></i>Informasi Pribadi
                                    </h6>
                                    
                                    <div class="mb-3">
                                        <label for="full_name" class="form-label">
                                            Nama Lengkap <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('full_name') is-invalid @enderror" 
                                               id="full_name" 
                                               name="full_name" 
                                               value="{{ old('full_name') }}" 
                                               required>
                                        @error('full_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="alias" class="form-label">Nama Alias</label>
                                        <input type="text" 
                                               class="form-control @error('alias') is-invalid @enderror" 
                                               id="alias" 
                                               name="alias" 
                                               value="{{ old('alias') }}">
                                        @error('alias')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="nik" class="form-label">
                                            NIK <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('nik') is-invalid @enderror" 
                                               id="nik" 
                                               name="nik" 
                                               value="{{ old('nik') }}" 
                                               maxlength="16" 
                                               pattern="[0-9]{16}"
                                               required>
                                        @error('nik')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="father_name" class="form-label">Nama Ayah</label>
                                        <input type="text" 
                                               class="form-control @error('father_name') is-invalid @enderror" 
                                               id="father_name" 
                                               name="father_name" 
                                               value="{{ old('father_name') }}">
                                        @error('father_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="nationality" class="form-label">Kewarganegaraan</label>
                                        <select class="form-select @error('nationality') is-invalid @enderror" 
                                                id="nationality" 
                                                name="nationality">
                                            <option value="">Pilih Kewarganegaraan</option>
                                            <option value="Indonesia" {{ old('nationality') == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                            <option value="Asing" {{ old('nationality') == 'Asing' ? 'selected' : '' }}>Asing</option>
                                        </select>
                                        @error('nationality')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Informasi Kelahiran & Demografi -->
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-calendar-alt me-2"></i>Informasi Kelahiran & Demografi
                                    </h6>

                                    <div class="mb-3">
                                        <label for="birth_date" class="form-label">
                                            Tanggal Lahir <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" 
                                               class="form-control @error('birth_date') is-invalid @enderror" 
                                               id="birth_date" 
                                               name="birth_date" 
                                               value="{{ old('birth_date') }}" 
                                               required>
                                        @error('birth_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="birth_place" class="form-label">
                                            Tempat Lahir <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('birth_place') is-invalid @enderror" 
                                               id="birth_place" 
                                               name="birth_place" 
                                               value="{{ old('birth_place') }}" 
                                               required>
                                        @error('birth_place')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="age" class="form-label">
                                            Usia <span class="text-danger">*</span>
                                        </label>
                                        <input type="number" 
                                               class="form-control @error('age') is-invalid @enderror" 
                                               id="age" 
                                               name="age" 
                                               value="{{ old('age') }}" 
                                               min="1" 
                                               max="120" 
                                               required>
                                        @error('age')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="gender" class="form-label">
                                            Jenis Kelamin <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('gender') is-invalid @enderror" 
                                                id="gender" 
                                                name="gender" 
                                                required>
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="laki-laki" {{ old('gender') == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="perempuan" {{ old('gender') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <div class="row">
                                <!-- Informasi Kontak & Pekerjaan -->
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-address-card me-2"></i>Informasi Kontak & Pekerjaan
                                    </h6>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">
                                            Alamat <span class="text-danger">*</span>
                                        </label>
                                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                                  id="address" 
                                                  name="address" 
                                                  rows="3" 
                                                  required>{{ old('address') }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="occupation" class="form-label">
                                            Pekerjaan <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               class="form-control @error('occupation') is-invalid @enderror" 
                                               id="occupation" 
                                               name="occupation" 
                                               value="{{ old('occupation') }}" 
                                               required>
                                        @error('occupation')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="phone_number" class="form-label">Nomor Telepon</label>
                                        <input type="tel" 
                                               class="form-control @error('phone_number') is-invalid @enderror" 
                                               id="phone_number" 
                                               name="phone_number" 
                                               value="{{ old('phone_number') }}" 
                                               maxlength="15">
                                        @error('phone_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Informasi Kasus -->
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-gavel me-2"></i>Informasi Kasus
                                    </h6>

                                    <div class="mb-3">
                                        <label for="case_id" class="form-label">
                                            Kasus <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('case_id') is-invalid @enderror" 
                                                id="case_id" 
                                                name="case_id" 
                                                required>
                                            <option value="">Pilih Kasus</option>
                                            @foreach($cases as $case)
                                                <option value="{{ $case->case_id }}" {{ old('case_id') == $case->case_id ? 'selected' : '' }}>
                                                    {{ $case->case_number }} - {{ $case->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('case_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="role_in_case" class="form-label">
                                            Peran dalam Kasus <span class="text-danger">*</span>
                                        </label>
                                        <select class="form-select @error('role_in_case') is-invalid @enderror" 
                                                id="role_in_case" 
                                                name="role_in_case" 
                                                required>
                                            <option value="">Pilih Peran</option>
                                            <option value="pelaku" {{ old('role_in_case') == 'pelaku' ? 'selected' : '' }}>Pelaku</option>
                                            <option value="terlapor" {{ old('role_in_case') == 'terlapor' ? 'selected' : '' }}>Terlapor</option>
                                            <option value="saksi" {{ old('role_in_case') == 'saksi' ? 'selected' : '' }}>Saksi</option>
                                        </select>
                                        @error('role_in_case')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('dashboard.suspects.index') }}" 
                                           class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Simpan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const birthDateInput = document.getElementById('birth_date');
    const ageInput = document.getElementById('age');
    
    birthDateInput.addEventListener('change', function() {
        if (this.value) {
            const today = new Date();
            const birthDate = new Date(this.value);
            let age = today.getFullYear() - birthDate.getFullYear();
            const monthDiff = today.getMonth() - birthDate.getMonth();
            
            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            
            ageInput.value = age;
        }
    });

    
    const nikInput = document.getElementById('nik');
    nikInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9]/g, '');
    });

    
    const phoneInput = document.getElementById('phone_number');
    phoneInput.addEventListener('input', function() {
        this.value = this.value.replace(/[^0-9+\-\s]/g, '');
    });

    
    const form = document.getElementById('suspectForm');
    form.addEventListener('submit', function(e) {
        const nik = nikInput.value;
        if (nik.length !== 16) {
            e.preventDefault();
            showError('Validasi Gagal', 'NIK harus terdiri dari 16 digit angka');
            nikInput.focus();
            return false;
        }
        
        // Show loading alert
        showLoading('Menyimpan Data Tersangka...', 'Mohon tunggu sebentar');
    });
});
</script>
@endpush
