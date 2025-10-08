@extends('layouts.app')
@section('title', 'Edit Kasus')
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
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.cases.show', $case->case_id) }}">
            <i class="fas fa-eye"></i> {{ $case->case_number }}
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-edit"></i> Edit Kasus
    </li>
@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-edit text-warning"></i> Edit Kasus</h1>
        <div class="btn-group">
            <a href="{{ route('dashboard.cases.show', $case->case_id) }}" class="btn btn-info">
                <i class="fas fa-eye"></i> Lihat Detail
            </a>
            <a href="{{ route('dashboard.cases.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-clipboard text-warning"></i> Form Edit Kasus - {{ $case->case_number }}
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.cases.update', $case->case_id) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="has_locations" id="has-locations" value="{{ $case->caseLocations && $case->caseLocations->count() > 0 ? '1' : '0' }}">
                
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="incident_date" class="form-label">
                                <i class="fas fa-calendar text-primary"></i> Tanggal Kejadian <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('incident_date') is-invalid @enderror" 
                                   id="incident_date" name="incident_date" 
                                   value="{{ old('incident_date', $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('Y-m-d') : '') }}" required>
                            @error('incident_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="incident_time" class="form-label">
                                <i class="fas fa-clock text-primary"></i> Jam Kejadian <span class="text-danger">*</span>
                            </label>
                            <input type="time" class="form-control @error('incident_time') is-invalid @enderror" 
                                   id="incident_time" name="incident_time" 
                                   value="{{ old('incident_time', $case->incident_date ? \Carbon\Carbon::parse($case->incident_date)->format('H:i') : '') }}" required>
                            @error('incident_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="location_id" class="form-label">
                                <i class="fas fa-map-marker-alt text-primary"></i> Lokasi Utama <span class="text-danger">*</span>
                                <small class="text-muted ms-2">Pilih lokasi utama terkait kasus</small>
                            </label>
                            <select class="form-select @error('location_id') is-invalid @enderror" 
                                    id="location_id" name="location_id" required>
                                <option value="">Pilih Lokasi</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->location_id }}" 
                                            {{ old('location_id', $case->location_id) == $location->location_id ? 'selected' : '' }}>
                                        {{ $location->location_name }} - {{ $location->district }}, {{ $location->regency }}
                                    </option>
                                @endforeach
                            </select>
                            @error('location_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="source" class="form-label">
                                <i class="fas fa-source text-primary"></i> Sumber Laporan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('source') is-invalid @enderror" 
                                    id="source" name="source" required>
                                <option value="">Pilih Sumber</option>
                                <option value="laporan" {{ old('source', $case->source) == 'laporan' ? 'selected' : '' }}>Laporan Masyarakat</option>
                                <option value="internal" {{ old('source', $case->source) == 'internal' ? 'selected' : '' }}>Laporan Internal</option>
                            </select>
                            @error('source')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="reported_by" class="form-label">
                                <i class="fas fa-user text-primary"></i> Pelapor
                            </label>
                            <select class="form-select @error('reported_by') is-invalid @enderror" 
                                    id="reported_by" name="reported_by">
                                <option value="">Pilih Pelapor</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->user_id }}" 
                                            {{ old('reported_by', $case->reported_by) == $user->user_id ? 'selected' : '' }}>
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
                                <option value="dilaporkan" {{ old('status', $case->status) == 'dilaporkan' ? 'selected' : '' }}>Dilaporkan</option>
                                <option value="investigasi" {{ old('status', $case->status) == 'investigasi' ? 'selected' : '' }}>Investigasi</option>
                                <option value="pengembangan" {{ old('status', $case->status) == 'pengembangan' ? 'selected' : '' }}>Pengembangan</option>
                                <option value="kasasi" {{ old('status', $case->status) == 'kasasi' ? 'selected' : '' }}>Kasasi</option>
                                <option value="ditutup" {{ old('status', $case->status) == 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status_change_reason" class="form-label">
                                <i class="fas fa-comment text-info"></i> Alasan Perubahan Status
                                <small class="text-muted ms-2">(opsional, jika status berubah)</small>
                            </label>
                            <textarea class="form-control @error('status_change_reason') is-invalid @enderror" 
                                      id="status_change_reason" name="status_change_reason" rows="2" 
                                      placeholder="Jelaskan alasan perubahan status kasus">{{ old('status_change_reason') }}</textarea>
                            @error('status_change_reason')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-file-alt text-primary"></i> Deskripsi Kasus <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="4" 
                                      placeholder="Deskripsikan detail kasus secara lengkap" required>{{ old('description', $case->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Locations Section -->
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="fas fa-map-marker-alt text-success"></i> Lokasi Terkait 
                                    <small class="text-muted">(lokasi tambahan terkait kasus)</small>
                                    <button type="button" class="btn btn-sm btn-success float-end" id="add-location">
                                        <i class="fas fa-plus"></i> Tambah Lokasi
                                    </button>
                                </h6>
                            </div>
                            <div class="card-body">
                                <div id="locations-container">
                                    @if($case->caseLocations && $case->caseLocations->count() > 0)
                                        @foreach($case->caseLocations as $index => $caseLocation)
                                            <div class="location-group border rounded p-3 mb-3">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                                                        <select class="form-select location-select" name="locations[{{ $index }}][location_id]" required>
                                                            <option value="">Pilih Lokasi</option>
                                                            @foreach($locations as $location)
                                                                <option value="{{ $location->location_id }}" 
                                                                        {{ $caseLocation->location_id == $location->location_id ? 'selected' : '' }}>
                                                                    {{ $location->location_name }} - {{ $location->district }}, {{ $location->regency }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="form-label">Peran Lokasi <span class="text-danger">*</span></label>
                                                        <select class="form-select" name="locations[{{ $index }}][location_role]" required>
                                                            <option value="">Pilih Peran</option>
                                                            <option value="tempat_kejadian" {{ $caseLocation->location_role == 'tempat_kejadian' ? 'selected' : '' }}>Tempat Kejadian</option>
                                                            <option value="tempat_penyimpanan" {{ $caseLocation->location_role == 'tempat_penyimpanan' ? 'selected' : '' }}>Tempat Penyimpanan</option>
                                                            <option value="tempat_penangkapan" {{ $caseLocation->location_role == 'tempat_penangkapan' ? 'selected' : '' }}>Tempat Penangkapan</option>
                                                            <option value="tempat_lainnya" {{ $caseLocation->location_role == 'tempat_lainnya' ? 'selected' : '' }}>Tempat Lainnya</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label">Deskripsi</label>
                                                        <input type="text" class="form-control" name="locations[{{ $index }}][description]" 
                                                               value="{{ $caseLocation->description }}" placeholder="Deskripsi tambahan (opsional)">
                                                    </div>
                                                    <div class="col-md-1 d-flex align-items-end">
                                                        <button type="button" class="btn btn-danger btn-sm remove-location">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <div class="text-muted text-center" id="no-locations-message" 
                                     style="{{ ($case->caseLocations && $case->caseLocations->count() > 0) ? 'display: none;' : '' }}">
                                    <i class="fas fa-map-marker-alt fa-2x mb-2"></i>
                                    <p>Belum ada lokasi yang ditambahkan. Klik tombol "Tambah Lokasi" untuk menambahkan lokasi terkait kasus.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-warning btn-lg">
                        <i class="fas fa-save"></i> Update Kasus
                    </button>
                    <a href="{{ route('dashboard.cases.show', $case->case_id) }}" class="btn btn-secondary btn-lg ms-2">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let locationCount = {{ $case->caseLocations ? $case->caseLocations->count() : 0 }};

function updateLocationCount() {
    const container = document.getElementById('locations-container');
    const hasLocationsInput = document.getElementById('has-locations');
    const noMessage = document.getElementById('no-locations-message');
    
    if (container.children.length === 0) {
        hasLocationsInput.value = '0';
        noMessage.style.display = 'block';
    } else {
        hasLocationsInput.value = '1';
        noMessage.style.display = 'none';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Initialize existing remove buttons
    document.querySelectorAll('.remove-location').forEach(function(button) {
        button.addEventListener('click', function() {
            const locationGroup = this.closest('.location-group');
            locationGroup.remove();
            updateLocationCount();
        });
    });
});

document.getElementById('add-location').addEventListener('click', function() {
    const container = document.getElementById('locations-container');
    
    
    updateLocationCount();
    
    
    const locationGroup = document.createElement('div');
    locationGroup.className = 'location-group border rounded p-3 mb-3';
    locationGroup.innerHTML = `
        <div class="row">
            <div class="col-md-4">
                <label class="form-label">Lokasi <span class="text-danger">*</span></label>
                <select class="form-select location-select" name="locations[${locationCount}][location_id]" required>
                    <option value="">Pilih Lokasi</option>
                    @foreach($locations as $location)
                        <option value="{{ $location->location_id }}">
                            {{ $location->location_name }} - {{ $location->district }}, {{ $location->regency }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Peran Lokasi <span class="text-danger">*</span></label>
                <select class="form-select" name="locations[${locationCount}][location_role]" required>
                    <option value="">Pilih Peran</option>
                    <option value="tempat_kejadian">Tempat Kejadian</option>
                    <option value="tempat_penyimpanan">Tempat Penyimpanan</option>
                    <option value="tempat_penangkapan">Tempat Penangkapan</option>
                    <option value="tempat_lainnya">Tempat Lainnya</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Deskripsi</label>
                <input type="text" class="form-control" name="locations[${locationCount}][description]" 
                       placeholder="Deskripsi tambahan (opsional)">
            </div>
            <div class="col-md-1 d-flex align-items-end">
                <button type="button" class="btn btn-danger btn-sm remove-location">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    
    container.appendChild(locationGroup);
    locationCount++;
    
    
    locationGroup.querySelector('.remove-location').addEventListener('click', function() {
        locationGroup.remove();
        updateLocationCount();
    });
});


document.getElementById('status').addEventListener('change', function() {
    const originalStatus = '{{ $case->status }}';
    const newStatus = this.value;
    const reasonField = document.getElementById('status_change_reason');
    
    if (originalStatus !== newStatus) {
        reasonField.placeholder = 'Jelaskan alasan perubahan status dari "' + originalStatus + '" ke "' + newStatus + '"';
        reasonField.style.borderColor = '#ffc107';
    } else {
        reasonField.placeholder = 'Jelaskan alasan perubahan status kasus';
        reasonField.style.borderColor = '';
    }
});
</script>
@endpush
