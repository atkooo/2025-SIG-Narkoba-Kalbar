@extends('layouts.app')
@section('title', 'Edit Tersangka')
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
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.suspects.show', $suspect->suspect_id) }}">
            <i class="fas fa-eye"></i> {{ $suspect->full_name }}
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-edit"></i> Edit
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Edit Tersangka" 
        icon="fas fa-edit"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.suspects.show', $suspect->suspect_id) }}" variant="secondary" icon="fas fa-eye">
                Lihat Detail
            </x-modern-button>
            <x-modern-button href="{{ route('dashboard.suspects.index') }}" variant="outline" icon="fas fa-arrow-left">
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
                            <div class="bg-warning rounded-circle p-2">
                                <i class="fas fa-user-edit text-white"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-0 fw-bold text-dark">Form Edit Tersangka - {{ $suspect->full_name }}</h6>
                            <small class="text-muted">Perbarui data tersangka dengan informasi terbaru</small>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-0">
                        <form action="{{ route('dashboard.suspects.update', $suspect->suspect_id) }}" method="POST" id="suspectForm">
                            @csrf
                            @method('PUT')
                            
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
                                               value="{{ old('full_name', $suspect->full_name) }}" 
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
                                               value="{{ old('alias', $suspect->alias) }}">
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
                                               value="{{ old('nik', $suspect->nik) }}" 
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
                                               value="{{ old('father_name', $suspect->father_name) }}">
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
                                            <option value="Indonesia" {{ old('nationality', $suspect->nationality) == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                            <option value="Asing" {{ old('nationality', $suspect->nationality) == 'Asing' ? 'selected' : '' }}>Asing</option>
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
                                               value="{{ old('birth_date', $suspect->date_of_birth ? $suspect->date_of_birth->format('Y-m-d') : '') }}" 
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
                                               value="{{ old('birth_place', $suspect->birth_place) }}" 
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
                                               value="{{ old('age', $suspect->age) }}" 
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
                                            <option value="laki-laki" {{ old('gender', $suspect->gender) == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="perempuan" {{ old('gender', $suspect->gender) == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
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
                                                  required>{{ old('address', $suspect->address) }}</textarea>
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
                                               value="{{ old('occupation', $suspect->occupation) }}" 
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
                                               value="{{ old('phone_number', $suspect->phone_number) }}" 
                                               maxlength="15">
                                        @error('phone_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Informasi Tambahan -->
                                <div class="col-md-6">
                                    <h6 class="text-primary mb-3">
                                        <i class="fas fa-info-circle me-2"></i>Informasi Tambahan
                                    </h6>

                                    <div class="mb-3">
                                        <label class="form-label">Tanggal Dibuat:</label>
                                        <input type="text" 
                                               class="form-control" 
                                               value="{{ $suspect->created_at->format('d F Y H:i') }}" 
                                               readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Terakhir Diupdate:</label>
                                        <input type="text" 
                                               class="form-control" 
                                               value="{{ $suspect->updated_at->format('d F Y H:i') }}" 
                                               readonly>
                                    </div>

                                    @if($suspect->caseSuspects->count() > 0)
                                    <div class="mb-3">
                                        <label class="form-label">Kasus Terkait:</label>
                                        <div class="list-group">
                                            @foreach($suspect->caseSuspects as $caseSuspect)
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $caseSuspect->case->case_number }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $caseSuspect->case->title }}</small>
                                                </div>
                                                <span class="badge bg-{{ $caseSuspect->role_in_case == 'pelaku' ? 'danger' : ($caseSuspect->role_in_case == 'terlapor' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($caseSuspect->role_in_case) }}
                                                </span>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <div class="row mt-4">
                                <div class="col-12">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('dashboard.suspects.show', $suspect->suspect_id) }}" 
                                           class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Batal
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Simpan Perubahan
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
        showLoading('Memperbarui Data Tersangka...', 'Mohon tunggu sebentar');
    });
});
</script>
@endpush
