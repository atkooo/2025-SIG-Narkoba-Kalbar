@extends('layouts.app')
@section('title', 'Update Barang Bukti & Tersangka')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.cases.show', $case->case_id) }}">
            <i class="fas fa-eye"></i> Detail Kasus
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-edit"></i> Update Barang Bukti & Tersangka
    </li>
@endsection
@section('content')
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="flex-grow-1 me-3">
            <h1 class="mb-1"><i class="fas fa-edit text-primary"></i> Update Barang Bukti & Tersangka</h1>
            <p class="mb-0 text-muted small">{{ $case->case_number }}</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('dashboard.cases.show', $case->case_id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali ke Detail Kasus
            </a>
        </div>
    </div>

    <!-- Case Info -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-info-circle text-primary"></i> Informasi Kasus</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>No. Kasus:</strong> {{ $case->case_number }}</p>
                    <p><strong>Tanggal:</strong> {{ $case->incident_date }}</p>
                    <p><strong>Status:</strong> <span class="badge bg-primary">{{ ucfirst($case->status) }}</span></p>
                </div>
                <div class="col-md-6">
                    <p><strong>Deskripsi:</strong> {{ Str::limit($case->description, 100) }}</p>
                    <p><strong>Lokasi:</strong> {{ $case->caseLocations->count() > 0 ? $case->caseLocations->first()->location->location_name : 'Tidak tersedia' }}</p>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('dashboard.cases.store-evidence-suspects', $case->case_id) }}" method="POST" id="updateForm">
        @csrf
        
        <!-- Evidence Section -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-pills text-success"></i> Barang Bukti</h5>
                <button type="button" class="btn btn-success btn-sm" id="addEvidenceBtn">
                    <i class="fas fa-plus"></i> Tambah Barang Bukti
                </button>
            </div>
            <div class="card-body">
                <div id="evidenceContainer">
                    @if($case->evidence && $case->evidence->count() > 0)
                        @foreach($case->evidence as $index => $evidence)
                            <div class="evidence-item border rounded p-3 mb-3" data-index="{{ $index }}">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0">
                                        <i class="fas fa-pills text-success"></i> 
                                        Barang Bukti #{{ $index + 1 }}
                                        @if($evidence->evidence_id)
                                            <small class="text-muted">(ID: {{ $evidence->evidence_id }})</small>
                                        @endif
                                    </h6>
                                    <button type="button" class="btn btn-danger btn-sm removeEvidenceBtn">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Jenis Narkotika</label>
                                            <select name="evidence[{{ $index }}][drug_type_id]" class="form-select" required>
                                                <option value="">Pilih Jenis Narkotika</option>
                                                @foreach($drugTypes as $drugType)
                                                    <option value="{{ $drugType->drug_type_id }}" 
                                                        {{ $evidence->drug_type_id == $drugType->drug_type_id ? 'selected' : '' }}>
                                                        {{ $drugType->drug_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Jumlah (Gram)</label>
                                            <input type="number" name="evidence[{{ $index }}][quantity]" 
                                                   class="form-control" step="0.01" min="0" 
                                                   value="{{ $evidence->quantity }}" required>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Lokasi Penyimpanan</label>
                                            <select name="evidence[{{ $index }}][location_id]" class="form-select" required>
                                                <option value="">Pilih Lokasi</option>
                                                @foreach($locations as $location)
                                                    <option value="{{ $location->location_id }}" 
                                                        {{ $evidence->location_id == $location->location_id ? 'selected' : '' }}>
                                                        {{ $location->location_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="evidence[{{ $index }}][status]" class="form-select" required>
                                                <option value="tersimpan" {{ $evidence->status == 'tersimpan' ? 'selected' : '' }}>Tersimpan</option>
                                                <option value="diproses" {{ $evidence->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                                <option value="dihancurkan" {{ $evidence->status == 'dihancurkan' ? 'selected' : '' }}>Dihancurkan</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Deskripsi</label>
                                    <textarea name="evidence[{{ $index }}][description]" class="form-control" rows="2" required>{{ $evidence->description }}</textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Catatan</label>
                                    <textarea name="evidence[{{ $index }}][notes]" class="form-control" rows="2">{{ $evidence->notes }}</textarea>
                                </div>
                                
                                @if($evidence->evidence_id)
                                    <input type="hidden" name="evidence[{{ $index }}][evidence_id]" value="{{ $evidence->evidence_id }}">
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
                
                @if(!$case->evidence || $case->evidence->count() == 0)
                    <div class="text-center py-4">
                        <i class="fas fa-pills fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada barang bukti</h5>
                        <p class="text-muted">Klik tombol "Tambah Barang Bukti" untuk menambahkan barang bukti pertama.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Suspects Section -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-users text-warning"></i> Tersangka</h5>
                <button type="button" class="btn btn-warning btn-sm" id="addSuspectBtn">
                    <i class="fas fa-plus"></i> Tambah Tersangka
                </button>
            </div>
            <div class="card-body">
                <div id="suspectsContainer">
                    @if($case->caseSuspects && $case->caseSuspects->count() > 0)
                        @foreach($case->caseSuspects as $index => $caseSuspect)
                            <div class="suspect-item border rounded p-3 mb-3" data-index="{{ $index }}">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0">
                                        <i class="fas fa-user text-warning"></i> 
                                        Tersangka #{{ $index + 1 }}
                                        @if($caseSuspect->id)
                                            <small class="text-muted">(ID: {{ $caseSuspect->id }})</small>
                                        @endif
                                    </h6>
                                    <button type="button" class="btn btn-danger btn-sm removeSuspectBtn">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tersangka</label>
                                            <div class="btn-group w-100 mb-2" role="group">
                                                <input type="radio" class="btn-check" name="suspects[{{ $index }}][suspect_type]" id="existing_suspect_{{ $index }}" value="existing" checked>
                                                <label class="btn btn-outline-primary" for="existing_suspect_{{ $index }}">Pilih Tersangka</label>
                                                
                                                <input type="radio" class="btn-check" name="suspects[{{ $index }}][suspect_type]" id="new_suspect_{{ $index }}" value="new">
                                                <label class="btn btn-outline-success" for="new_suspect_{{ $index }}">Tersangka Baru</label>
                                            </div>
                                            
                                            <div id="existing_suspect_select_{{ $index }}">
                                                <select name="suspects[{{ $index }}][suspect_id]" class="form-select suspect-select" required>
                                                    <option value="">Pilih Tersangka</option>
                                                    @foreach(\App\Models\Suspect::orderBy('full_name')->get() as $suspect)
                                                        <option value="{{ $suspect->suspect_id }}" 
                                                            {{ $caseSuspect->suspect_id == $suspect->suspect_id ? 'selected' : '' }}
                                                            data-name="{{ $suspect->full_name }}"
                                                            data-nik="{{ $suspect->nik }}"
                                                            data-age="{{ $suspect->age }}"
                                                            data-gender="{{ $suspect->gender }}">
                                                            {{ $suspect->full_name }} ({{ $suspect->nik }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            
                                            <div id="new_suspect_form_{{ $index }}" style="display: none;">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <input type="text" name="suspects[{{ $index }}][full_name]" class="form-control mb-2" placeholder="Nama Lengkap">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" name="suspects[{{ $index }}][nik]" class="form-control mb-2" placeholder="NIK (16 digit)" maxlength="16">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <input type="text" name="suspects[{{ $index }}][alias]" class="form-control mb-2" placeholder="Alias (opsional)">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" name="suspects[{{ $index }}][father_name]" class="form-control mb-2" placeholder="Nama Ayah (opsional)">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <input type="number" name="suspects[{{ $index }}][age]" class="form-control mb-2" placeholder="Umur" min="1" max="120">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <select name="suspects[{{ $index }}][gender]" class="form-select mb-2">
                                                            <option value="">Pilih Jenis Kelamin</option>
                                                            <option value="laki-laki">Laki-laki</option>
                                                            <option value="perempuan">Perempuan</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <input type="text" name="suspects[{{ $index }}][nationality]" class="form-control mb-2" placeholder="Kewarganegaraan">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <input type="text" name="suspects[{{ $index }}][birth_place]" class="form-control mb-2" placeholder="Tempat Lahir">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="date" name="suspects[{{ $index }}][birth_date]" class="form-control mb-2">
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <input type="text" name="suspects[{{ $index }}][occupation]" class="form-control mb-2" placeholder="Pekerjaan">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input type="text" name="suspects[{{ $index }}][phone_number]" class="form-control mb-2" placeholder="No. Telepon">
                                                    </div>
                                                </div>
                                                <textarea name="suspects[{{ $index }}][address]" class="form-control mb-2" rows="2" placeholder="Alamat Lengkap"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Peran dalam Kasus</label>
                                            <select name="suspects[{{ $index }}][role_in_case]" class="form-select" required>
                                                <option value="pelaku_utama" {{ $caseSuspect->role_in_case == 'pelaku_utama' ? 'selected' : '' }}>Pelaku Utama</option>
                                                <option value="pelaku_pendukung" {{ $caseSuspect->role_in_case == 'pelaku_pendukung' ? 'selected' : '' }}>Pelaku Pendukung</option>
                                                <option value="saksi" {{ $caseSuspect->role_in_case == 'saksi' ? 'selected' : '' }}>Saksi</option>
                                                <option value="korban" {{ $caseSuspect->role_in_case == 'korban' ? 'selected' : '' }}>Korban</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Tanggal Penangkapan</label>
                                            <input type="date" name="suspects[{{ $index }}][arrest_date]" 
                                                   class="form-control" 
                                                   value="{{ $caseSuspect->arrest_date ? $caseSuspect->arrest_date->format('Y-m-d') : '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Lokasi Penangkapan</label>
                                            <select name="suspects[{{ $index }}][location_id]" class="form-select">
                                                <option value="">Pilih Lokasi Penangkapan</option>
                                                @foreach($locations as $location)
                                                    <option value="{{ $location->location_id }}" 
                                                        {{ $caseSuspect->location_id == $location->location_id ? 'selected' : '' }}>
                                                        {{ $location->location_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Catatan</label>
                                    <textarea name="suspects[{{ $index }}][notes]" class="form-control" rows="2">{{ $caseSuspect->notes }}</textarea>
                                </div>
                                
                                @if($caseSuspect->id)
                                    <input type="hidden" name="suspects[{{ $index }}][case_suspect_id]" value="{{ $caseSuspect->id }}">
                                @endif
                            </div>
                        @endforeach
                    @endif
                </div>
                
                @if(!$case->caseSuspects || $case->caseSuspects->count() == 0)
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada tersangka</h5>
                        <p class="text-muted">Klik tombol "Tambah Tersangka" untuk menambahkan tersangka pertama.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Submit Buttons -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('dashboard.cases.show', $case->case_id) }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('styles')
<style>
.evidence-item, .suspect-item {
    background: #f8f9fa;
    transition: all 0.3s ease;
}

.evidence-item:hover, .suspect-item:hover {
    background: #e9ecef;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.suspect-info {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 0.375rem;
    padding: 0.75rem;
    margin-top: 0.5rem;
}

.form-label {
    font-weight: 600;
    color: #495057;
}

.btn-group .btn {
    margin-left: 0.25rem;
}

@media (max-width: 768px) {
    .evidence-item, .suspect-item {
        padding: 1rem !important;
    }
    
    .btn-group {
        flex-direction: column;
    }
    
    .btn-group .btn {
        margin-left: 0;
        margin-bottom: 0.25rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    let evidenceIndex = {{ $case->evidence ? $case->evidence->count() : 0 }};
    let suspectIndex = {{ $case->caseSuspects ? $case->caseSuspects->count() : 0 }};

    // Add Evidence
    $('#addEvidenceBtn').on('click', function() {
        const evidenceHtml = `
            <div class="evidence-item border rounded p-3 mb-3" data-index="${evidenceIndex}">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">
                        <i class="fas fa-pills text-success"></i> 
                        Barang Bukti #${evidenceIndex + 1}
                        <small class="text-muted">(Baru)</small>
                    </h6>
                    <button type="button" class="btn btn-danger btn-sm removeEvidenceBtn">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Jenis Narkotika</label>
                            <select name="evidence[${evidenceIndex}][drug_type_id]" class="form-select" required>
                                <option value="">Pilih Jenis Narkotika</option>
                                @foreach($drugTypes as $drugType)
                                    <option value="{{ $drugType->drug_type_id }}">{{ $drugType->drug_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Jumlah (Gram)</label>
                            <input type="number" name="evidence[${evidenceIndex}][quantity]" 
                                   class="form-control" step="0.01" min="0" required>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Lokasi Penyimpanan</label>
                            <select name="evidence[${evidenceIndex}][location_id]" class="form-select" required>
                                <option value="">Pilih Lokasi</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->location_id }}">{{ $location->location_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="evidence[${evidenceIndex}][status]" class="form-select" required>
                                <option value="tersimpan">Tersimpan</option>
                                <option value="diproses">Diproses</option>
                                <option value="dihancurkan">Dihancurkan</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="evidence[${evidenceIndex}][description]" class="form-control" rows="2" required></textarea>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="evidence[${evidenceIndex}][notes]" class="form-control" rows="2"></textarea>
                </div>
            </div>
        `;
        
        $('#evidenceContainer').append(evidenceHtml);
        evidenceIndex++;
    });

    // Remove Evidence with confirmation
    $(document).on('click', '.removeEvidenceBtn', function() {
        const evidenceItem = $(this).closest('.evidence-item');
        const evidenceCount = $('#evidenceContainer .evidence-item').length;
        
        if (evidenceCount <= 1) {
            Swal.fire({
                title: 'Peringatan',
                text: 'Minimal harus ada satu barang bukti. Tidak dapat menghapus barang bukti terakhir.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus barang bukti ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                evidenceItem.remove();
            }
        });
    });

    // Add Suspect
    $('#addSuspectBtn').on('click', function() {
        const suspectHtml = `
            <div class="suspect-item border rounded p-3 mb-3" data-index="${suspectIndex}">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">
                        <i class="fas fa-user text-warning"></i> 
                        Tersangka #${suspectIndex + 1}
                        <small class="text-muted">(Baru)</small>
                    </h6>
                    <button type="button" class="btn btn-danger btn-sm removeSuspectBtn">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Tersangka</label>
                            <div class="btn-group w-100 mb-2" role="group">
                                <input type="radio" class="btn-check" name="suspects[${suspectIndex}][suspect_type]" id="existing_suspect_${suspectIndex}" value="existing" checked>
                                <label class="btn btn-outline-primary" for="existing_suspect_${suspectIndex}">Pilih Tersangka</label>
                                
                                <input type="radio" class="btn-check" name="suspects[${suspectIndex}][suspect_type]" id="new_suspect_${suspectIndex}" value="new">
                                <label class="btn btn-outline-success" for="new_suspect_${suspectIndex}">Tersangka Baru</label>
                            </div>
                            
                            <div id="existing_suspect_select_${suspectIndex}">
                                <select name="suspects[${suspectIndex}][suspect_id]" class="form-select suspect-select" required>
                                    <option value="">Pilih Tersangka</option>
                                    @foreach(\App\Models\Suspect::orderBy('full_name')->get() as $suspect)
                                        <option value="{{ $suspect->suspect_id }}" 
                                            data-name="{{ $suspect->full_name }}"
                                            data-nik="{{ $suspect->nik }}"
                                            data-age="{{ $suspect->age }}"
                                            data-gender="{{ $suspect->gender }}">
                                            {{ $suspect->full_name }} ({{ $suspect->nik }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div id="new_suspect_form_${suspectIndex}" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="suspects[${suspectIndex}][full_name]" class="form-control mb-2" placeholder="Nama Lengkap">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="suspects[${suspectIndex}][nik]" class="form-control mb-2" placeholder="NIK (16 digit)" maxlength="16">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="suspects[${suspectIndex}][alias]" class="form-control mb-2" placeholder="Alias (opsional)">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="suspects[${suspectIndex}][father_name]" class="form-control mb-2" placeholder="Nama Ayah (opsional)">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <input type="number" name="suspects[${suspectIndex}][age]" class="form-control mb-2" placeholder="Umur" min="1" max="120">
                                    </div>
                                    <div class="col-md-4">
                                        <select name="suspects[${suspectIndex}][gender]" class="form-select mb-2">
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="laki-laki">Laki-laki</option>
                                            <option value="perempuan">Perempuan</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" name="suspects[${suspectIndex}][nationality]" class="form-control mb-2" placeholder="Kewarganegaraan">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="suspects[${suspectIndex}][birth_place]" class="form-control mb-2" placeholder="Tempat Lahir">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="date" name="suspects[${suspectIndex}][birth_date]" class="form-control mb-2">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="suspects[${suspectIndex}][occupation]" class="form-control mb-2" placeholder="Pekerjaan">
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" name="suspects[${suspectIndex}][phone_number]" class="form-control mb-2" placeholder="No. Telepon">
                                    </div>
                                </div>
                                <textarea name="suspects[${suspectIndex}][address]" class="form-control mb-2" rows="2" placeholder="Alamat Lengkap"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Peran dalam Kasus</label>
                            <select name="suspects[${suspectIndex}][role_in_case]" class="form-select" required>
                                <option value="pelaku_utama">Pelaku Utama</option>
                                <option value="pelaku_pendukung">Pelaku Pendukung</option>
                                <option value="saksi">Saksi</option>
                                <option value="korban">Korban</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Penangkapan</label>
                            <input type="date" name="suspects[${suspectIndex}][arrest_date]" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Lokasi Penangkapan</label>
                            <select name="suspects[${suspectIndex}][location_id]" class="form-select">
                                <option value="">Pilih Lokasi Penangkapan</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->location_id }}">{{ $location->location_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <textarea name="suspects[${suspectIndex}][notes]" class="form-control" rows="2"></textarea>
                </div>
            </div>
        `;
        
        $('#suspectsContainer').append(suspectHtml);
        suspectIndex++;
    });

    // Remove Suspect with confirmation
    $(document).on('click', '.removeSuspectBtn', function() {
        const suspectItem = $(this).closest('.suspect-item');
        const suspectCount = $('#suspectsContainer .suspect-item').length;
        
        if (suspectCount <= 1) {
            Swal.fire({
                title: 'Peringatan',
                text: 'Minimal harus ada satu tersangka. Tidak dapat menghapus tersangka terakhir.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return;
        }
        
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: 'Apakah Anda yakin ingin menghapus tersangka ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                suspectItem.remove();
            }
        });
    });

    // Toggle between existing and new suspect forms
    $(document).on('change', 'input[name*="[suspect_type]"]', function() {
        const index = $(this).attr('name').match(/\[(\d+)\]/)[1];
        const isNew = $(this).val() === 'new';
        
        if (isNew) {
            $('#existing_suspect_select_' + index).hide();
            $('#new_suspect_form_' + index).show();
            $('#existing_suspect_select_' + index + ' select').removeAttr('required');
            $('#new_suspect_form_' + index + ' input[name*="[full_name]"]').attr('required', true);
            $('#new_suspect_form_' + index + ' input[name*="[nik]"]').attr('required', true);
            $('#new_suspect_form_' + index + ' input[name*="[age]"]').attr('required', true);
            $('#new_suspect_form_' + index + ' select[name*="[gender]"]').attr('required', true);
            $('#new_suspect_form_' + index + ' input[name*="[birth_place]"]').attr('required', true);
            $('#new_suspect_form_' + index + ' input[name*="[birth_date]"]').attr('required', true);
            $('#new_suspect_form_' + index + ' input[name*="[address]"]').attr('required', true);
            $('#new_suspect_form_' + index + ' input[name*="[occupation]"]').attr('required', true);
        } else {
            $('#existing_suspect_select_' + index).show();
            $('#new_suspect_form_' + index).hide();
            $('#existing_suspect_select_' + index + ' select').attr('required', true);
            $('#new_suspect_form_' + index + ' input, #new_suspect_form_' + index + ' select').removeAttr('required');
        }
    });

    // Show suspect info when selected
    $(document).on('change', '.suspect-select', function() {
        const selectedOption = $(this).find('option:selected');
        const container = $(this).closest('.suspect-item');
        
        // Remove existing info
        container.find('.suspect-info').remove();
        
        if (selectedOption.val()) {
            const name = selectedOption.data('name');
            const nik = selectedOption.data('nik');
            const age = selectedOption.data('age');
            const gender = selectedOption.data('gender');
            
            const infoHtml = `
                <div class="suspect-info">
                    <small>
                        <strong>Nama:</strong> ${name}<br>
                        <strong>NIK:</strong> ${nik}<br>
                        <strong>Umur:</strong> ${age} tahun<br>
                        <strong>Jenis Kelamin:</strong> ${gender === 'male' ? 'Laki-laki' : 'Perempuan'}
                    </small>
                </div>
            `;
            
            $(this).closest('.mb-3').after(infoHtml);
        }
    });

    // Form validation
    $('#updateForm').on('submit', function(e) {
        const evidenceCount = $('#evidenceContainer .evidence-item').length;
        const suspectCount = $('#suspectsContainer .suspect-item').length;
        
        if (evidenceCount === 0 && suspectCount === 0) {
            e.preventDefault();
            Swal.fire({
                title: 'Peringatan',
                text: 'Minimal harus ada satu barang bukti atau tersangka.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return false;
        }
        
        // Validate required fields
        let hasErrors = false;
        
        // Validate evidence
        $('#evidenceContainer .evidence-item').each(function() {
            const requiredFields = $(this).find('[required]');
            requiredFields.each(function() {
                if (!$(this).val()) {
                    $(this).addClass('is-invalid');
                    hasErrors = true;
                } else {
                    $(this).removeClass('is-invalid');
                }
            });
        });
        
        // Validate suspects
        $('#suspectsContainer .suspect-item').each(function() {
            const suspectItem = $(this);
            const suspectType = suspectItem.find('input[name*="[suspect_type]"]:checked').val();
            
            if (suspectType === 'existing') {
                // Validate existing suspect selection
                const suspectSelect = suspectItem.find('select[name*="[suspect_id]"]');
                if (!suspectSelect.val()) {
                    suspectSelect.addClass('is-invalid');
                    hasErrors = true;
                } else {
                    suspectSelect.removeClass('is-invalid');
                }
            } else if (suspectType === 'new') {
                // Validate new suspect fields
                const requiredNewFields = [
                    'full_name', 'nik', 'age', 'gender', 'birth_place', 'birth_date', 'address', 'occupation'
                ];
                
                requiredNewFields.forEach(function(field) {
                    const input = suspectItem.find(`input[name*="[${field}]"], select[name*="[${field}]"]`);
                    if (!input.val()) {
                        input.addClass('is-invalid');
                        hasErrors = true;
                    } else {
                        input.removeClass('is-invalid');
                    }
                });
            }
            
            // Always validate role_in_case
            const roleSelect = suspectItem.find('select[name*="[role_in_case]"]');
            if (!roleSelect.val()) {
                roleSelect.addClass('is-invalid');
                hasErrors = true;
            } else {
                roleSelect.removeClass('is-invalid');
            }
        });
        
        if (hasErrors) {
            e.preventDefault();
            Swal.fire({
                title: 'Peringatan',
                text: 'Mohon lengkapi semua field yang wajib diisi.',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
            return false;
        }
    });
});
</script>
@endpush
