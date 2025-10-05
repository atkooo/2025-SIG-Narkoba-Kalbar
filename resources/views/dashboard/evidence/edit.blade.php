@extends('layouts.app')
@section('title', 'Edit Barang Bukti')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.evidence.index') }}">
            <i class="fas fa-boxes"></i> Barang Bukti
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.evidence.show', $evidence->evidence_id) }}">
            <i class="fas fa-eye"></i> Detail Barang Bukti
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-edit"></i> Edit Barang Bukti
    </li>
@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-edit text-primary"></i> Edit Barang Bukti #{{ $evidence->evidence_id }}</h1>
        <div>
            <a href="{{ route('dashboard.evidence.show', $evidence->evidence_id) }}" class="btn btn-outline-secondary me-2">
                <i class="fas fa-eye"></i> Lihat Detail
            </a>
            <a href="{{ route('dashboard.evidence.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-boxes text-warning"></i> Form Edit Barang Bukti</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('dashboard.evidence.update', $evidence->evidence_id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <!-- Left Column -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="case_id" class="form-label">
                                <i class="fas fa-clipboard-list text-primary"></i> Kasus Terkait <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('case_id') is-invalid @enderror" 
                                    id="case_id" name="case_id" required>
                                <option value="">Pilih Kasus</option>
                                @foreach($cases as $case)
                                    <option value="{{ $case->case_id }}" 
                                            {{ (old('case_id', $evidence->case_id) == $case->case_id) ? 'selected' : '' }}>
                                        {{ $case->case_number }} - {{ $case->district }}
                                    </option>
                                @endforeach
                            </select>
                            @error('case_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="drug_type_id" class="form-label">
                                <i class="fas fa-pills text-danger"></i> Jenis Narkoba <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('drug_type_id') is-invalid @enderror" 
                                    id="drug_type_id" name="drug_type_id" required>
                                <option value="">Pilih Jenis Narkoba</option>
                                @foreach($drugTypes as $drugType)
                                    <option value="{{ $drugType->drug_type_id }}" 
                                            {{ (old('drug_type_id', $evidence->drug_type_id) == $drugType->drug_type_id) ? 'selected' : '' }}>
                                        {{ $drugType->drug_name }} ({{ ucfirst($drugType->category) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('drug_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">
                                <i class="fas fa-balance-scale text-info"></i> Jumlah <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                       id="quantity" name="quantity" value="{{ old('quantity', $evidence->quantity) }}" 
                                       step="0.01" min="0" required>
                                <span class="input-group-text" id="unit-text">gram</span>
                            </div>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="collected_at" class="form-label">
                                <i class="fas fa-calendar text-primary"></i> Tanggal Ditemukan <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('collected_at') is-invalid @enderror" 
                                   id="collected_at" name="collected_at" 
                                   value="{{ old('collected_at', $evidence->collected_at ? $evidence->collected_at->format('Y-m-d') : '') }}" required>
                            @error('collected_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="location_id" class="form-label">
                                <i class="fas fa-map-marker-alt text-warning"></i> Lokasi
                            </label>
                            <select class="form-select @error('location_id') is-invalid @enderror" 
                                    id="location_id" name="location_id">
                                <option value="">Pilih Lokasi</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->location_id }}" 
                                            {{ (old('location_id', $evidence->location_id) == $location->location_id) ? 'selected' : '' }}>
                                        {{ $location->location_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('location_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="storage_location" class="form-label">
                                <i class="fas fa-warehouse text-warning"></i> Lokasi Penyimpanan <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('storage_location') is-invalid @enderror" 
                                   id="storage_location" name="storage_location" 
                                   value="{{ old('storage_location', $evidence->storage_location) }}" 
                                   placeholder="Contoh: Gudang BNN Kalbar, Rak A-1" required>
                            @error('storage_location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-flag text-primary"></i> Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="">Pilih Status</option>
                                <option value="tersimpan" {{ old('status', $evidence->status) == 'tersimpan' ? 'selected' : '' }}>Tersimpan</option>
                                <option value="diproses" {{ old('status', $evidence->status) == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="dihancurkan" {{ old('status', $evidence->status) == 'dihancurkan' ? 'selected' : '' }}>Dihancurkan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-file-alt text-info"></i> Deskripsi Barang Bukti <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="3" 
                                      placeholder="Deskripsikan kondisi fisik, kemasan, dll" required>{{ old('description', $evidence->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Current Photos -->
                        @if($evidence->photos && count(json_decode($evidence->photos, true)) > 0)
                        <div class="mb-3">
                            <label class="form-label">
                                <i class="fas fa-images text-success"></i> Foto Saat Ini
                            </label>
                            <div class="row" id="current-photos">
                                @foreach(json_decode($evidence->photos, true) as $photo)
                                <div class="col-4 mb-2">
                                    <div class="position-relative">
                                        <img src="{{ Storage::url($photo) }}" 
                                             class="img-fluid rounded" 
                                             style="width: 100%; height: 80px; object-fit: cover;">
                                        <div class="position-absolute top-0 end-0">
                                            <button type="button" class="btn btn-sm btn-danger rounded-circle" 
                                                    onclick="removePhoto('{{ $photo }}')">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        <input type="hidden" name="existing_photos[]" value="{{ $photo }}">
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label for="photos" class="form-label">
                                <i class="fas fa-camera text-success"></i> Tambah Foto Baru
                            </label>
                            <input type="file" class="form-control @error('photos') is-invalid @enderror" 
                                   id="photos" name="photos[]" multiple accept="image/*">
                            <div class="form-text">Upload foto tambahan (maksimal 5MB per foto)</div>
                            @error('photos')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">
                                <i class="fas fa-sticky-note text-secondary"></i> Catatan Tambahan
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="2" 
                                      placeholder="Catatan khusus atau informasi tambahan">{{ old('notes', $evidence->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save"></i> Update Barang Bukti
                    </button>
                    <a href="{{ route('dashboard.evidence.show', $evidence->evidence_id) }}" class="btn btn-secondary btn-lg ms-2">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
// Update unit text when drug type changes
document.getElementById('drug_type_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const unitText = document.getElementById('unit-text');
    
    // This would ideally fetch unit from drug type data, but for now using gram
    if (this.value) {
        unitText.textContent = 'gram'; // Can be made dynamic based on drug type
    }
});

// Image preview functionality for new photos
document.getElementById('photos').addEventListener('change', function(e) {
    const files = e.target.files;
    const previewContainer = document.getElementById('new-photo-preview') || createNewPreviewContainer();
    
    // Clear previous previews
    previewContainer.innerHTML = '';
    
    Array.from(files).forEach((file, index) => {
        if (file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-thumbnail me-2 mb-2';
                img.style.width = '100px';
                img.style.height = '100px';
                img.style.objectFit = 'cover';
                previewContainer.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
    });
});

function createNewPreviewContainer() {
    const container = document.createElement('div');
    container.id = 'new-photo-preview';
    container.className = 'mt-3';
    document.getElementById('photos').parentNode.appendChild(container);
    container.innerHTML = '<label class="form-label">Preview Foto Baru:</label><br>';
    return container;
}

// Remove photo function
function removePhoto(photoPath) {
    if (confirm('Yakin ingin menghapus foto ini?')) {
        // Add to delete photos array
        let deletePhotosInput = document.getElementById('delete_photos');
        if (!deletePhotosInput) {
            deletePhotosInput = document.createElement('input');
            deletePhotosInput.type = 'hidden';
            deletePhotosInput.name = 'delete_photos[]';
            deletePhotosInput.id = 'delete_photos';
            document.querySelector('form').appendChild(deletePhotosInput);
        }
        
        // Create new input for this photo
        const deleteInput = document.createElement('input');
        deleteInput.type = 'hidden';
        deleteInput.name = 'delete_photos[]';
        deleteInput.value = photoPath;
        document.querySelector('form').appendChild(deleteInput);
        
        // Remove from current photos display
        const photoElement = event.target.closest('.col-4');
        photoElement.remove();
    }
}
</script>
@endpush
