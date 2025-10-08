@extends('layouts.app')
@section('title', 'Buat Permission Baru')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.permissions.index') }}">
            <i class="fas fa-key"></i> Permission Management
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-plus"></i> Buat Permission Baru
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Buat Permission Baru" 
        icon="fas fa-plus"
    />

    <div class="row">
        <div class="col-lg-8">
            <div class="modern-card">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-key"></i> Informasi Permission
                    </h5>
                </div>
                <div class="modern-card-body">
                    <form action="{{ route('dashboard.permissions.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label for="name" class="form-label">
                                        <i class="fas fa-tag"></i> Nama Permission
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}" 
                                           placeholder="contoh: cases.create"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Nama permission harus unik dan menggunakan format module.action
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label for="display_name" class="form-label">
                                        <i class="fas fa-eye"></i> Display Name
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('display_name') is-invalid @enderror" 
                                           id="display_name" 
                                           name="display_name" 
                                           value="{{ old('display_name') }}" 
                                           placeholder="contoh: Buat Kasus"
                                           required>
                                    @error('display_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Nama yang akan ditampilkan di interface
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label for="group" class="form-label">
                                        <i class="fas fa-folder"></i> Group
                                    </label>
                                    <select class="form-control @error('group') is-invalid @enderror" 
                                            id="group" 
                                            name="group">
                                        <option value="">Pilih Group</option>
                                        @foreach($groups as $groupName)
                                            <option value="{{ $groupName }}" {{ old('group') == $groupName ? 'selected' : '' }}>
                                                {{ $groupName }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('group')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Kelompok permission untuk pengelompokan
                                    </small>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label for="group_new" class="form-label">
                                        <i class="fas fa-plus"></i> Atau Buat Group Baru
                                    </label>
                                    <input type="text" 
                                           class="form-control" 
                                           id="group_new" 
                                           name="group_new" 
                                           placeholder="contoh: Laporan"
                                           onchange="updateGroupSelect()">
                                    <small class="form-text text-muted">
                                        Kosongkan jika menggunakan group yang ada
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left"></i> Deskripsi
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="Deskripsi singkat tentang permission ini">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Permission
                            </button>
                            <a href="{{ route('dashboard.permissions.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="modern-card">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-info-circle"></i> Informasi
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="info-item">
                        <h6><i class="fas fa-lightbulb"></i> Tips</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success"></i> Gunakan format module.action</li>
                            <li><i class="fas fa-check text-success"></i> Group untuk pengelompokan</li>
                            <li><i class="fas fa-check text-success"></i> Permission dapat diedit setelah dibuat</li>
                        </ul>
                    </div>
                    
                    <div class="info-item mt-4">
                        <h6><i class="fas fa-list"></i> Contoh Permission</h6>
                        <ul class="list-unstyled">
                            <li><code>cases.view</code> - Lihat Kasus</li>
                            <li><code>cases.create</code> - Buat Kasus</li>
                            <li><code>cases.edit</code> - Edit Kasus</li>
                            <li><code>cases.delete</code> - Hapus Kasus</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function updateGroupSelect() {
    const groupNew = document.getElementById('group_new').value;
    const groupSelect = document.getElementById('group');
    
    if (groupNew) {
        // Add new option to select
        const option = document.createElement('option');
        option.value = groupNew;
        option.textContent = groupNew;
        option.selected = true;
        groupSelect.appendChild(option);
        
        // Clear the group_new input
        document.getElementById('group_new').value = '';
    }
}
</script>
@endpush

@push('styles')
<style>
.info-item {
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.info-item h6 {
    color: #495057;
    margin-bottom: 0.5rem;
}

code {
    background-color: #e9ecef;
    padding: 0.2rem 0.4rem;
    border-radius: 4px;
    font-size: 0.9rem;
}
</style>
@endpush
