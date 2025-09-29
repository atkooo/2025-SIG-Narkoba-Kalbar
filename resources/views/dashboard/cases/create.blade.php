@extends('layouts.app')
@section('title', 'Tambah Kasus Baru')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.cases.index') }}">
            <i class="fas fa-clipboard-list"></i> Kasus
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-plus"></i> Tambah Kasus Baru
    </li>
@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-plus text-primary"></i> Tambah Kasus Baru</h1>
        <a href="{{ route('dashboard.cases.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-clipboard text-primary"></i> Form Kasus Baru</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.cases.store') }}" method="POST">
                @csrf
                
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="incident_date" class="form-label">
                                <i class="fas fa-calendar text-primary"></i> Tanggal Kejadian <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('incident_date') is-invalid @enderror" 
                                   id="incident_date" name="incident_date" value="{{ old('incident_date') }}" required>
                            @error('incident_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="incident_time" class="form-label">
                                <i class="fas fa-clock text-primary"></i> Jam Kejadian <span class="text-danger">*</span>
                            </label>
                            <input type="time" class="form-control @error('incident_time') is-invalid @enderror" 
                                   id="incident_time" name="incident_time" value="{{ old('incident_time') }}" required>
                            @error('incident_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="district" class="form-label">
                                <i class="fas fa-map-marker-alt text-primary"></i> Distrik/Kecamatan <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('district') is-invalid @enderror" 
                                   id="district" name="district" value="{{ old('district') }}" required>
                            @error('district')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="regency" class="form-label">
                                <i class="fas fa-city text-primary"></i> Kabupaten/Kota <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('regency') is-invalid @enderror" 
                                   id="regency" name="regency" value="{{ old('regency') }}" required>
                            @error('regency')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="province" class="form-label">
                                <i class="fas fa-globe text-primary"></i> Provinsi <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('province') is-invalid @enderror" 
                                   id="province" name="province" value="{{ old('province', 'Kalimantan Barat') }}" required>
                            @error('province')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="reported_by" class="form-label">
                                <i class="fas fa-user text-primary"></i> Pelapor <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('reported_by') is-invalid @enderror" 
                                    id="reported_by" name="reported_by" required>
                                <option value="">Pilih Pelapor</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->user_id }}" {{ old('reported_by') == $user->user_id ? 'selected' : '' }}>
                                        {{ $user->full_name }} ({{ ucfirst($user->role) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('reported_by')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-flag text-primary"></i> Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="">Pilih Status</option>
                                <option value="dilaporkan" {{ old('status') == 'dilaporkan' ? 'security' : '' }}>Dilaporkan</option>
                                <option value="investigasi" {{ old('status') == 'investigasi' ? 'selected' : '' }}>Investigasi</option>
                                <option value="pengembangan" {{ old('status') == 'pengembangan' ? 'selected' : '' }}>Pengembangan</option>
                                <option value="kasasi" {{ old('status') == 'kasasi' ? 'selected' : '' }}>Kasasi</option>
                                <option value="ditutup" {{ old('status') == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-file-alt text-primary"></i> Deskripsi Kasus <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" 
                                      placeholder="Deskripsikan detail kasus secara lengkap" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Simpan Kasus
                    </button>
                    <a href="{{ route('dashboard.cases.index') }}" class="btn btn-secondary btn-lg ms-2">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
