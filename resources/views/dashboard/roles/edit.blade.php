@extends('layouts.app')
@section('title', 'Edit Role')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.roles.index') }}">
            <i class="fas fa-user-shield"></i> Role Management
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-edit"></i> Edit Role
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Edit Role: {{ $role->display_name }}" 
        icon="fas fa-edit"
    />

    <div class="row">
        <div class="col-lg-8">
            <div class="modern-card">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-user-shield"></i> Informasi Role
                    </h5>
                </div>
                <div class="modern-card-body">
                    <form action="{{ route('dashboard.roles.update', $role) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-4">
                                    <label for="name" class="form-label">
                                        <i class="fas fa-tag"></i> Nama Role
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $role->name) }}" 
                                           placeholder="contoh: investigator"
                                           required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Nama role harus unik dan menggunakan huruf kecil dengan underscore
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
                                           value="{{ old('display_name', $role->display_name) }}" 
                                           placeholder="contoh: Penyelidik"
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

                        <div class="form-group mb-4">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left"></i> Deskripsi
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="Deskripsi singkat tentang role ini">{{ old('description', $role->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       name="is_active" 
                                       value="1" 
                                       id="is_active"
                                       {{ old('is_active', $role->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    <i class="fas fa-check-circle"></i> Role Aktif
                                </label>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="form-label">
                                <i class="fas fa-key"></i> Permissions
                                <span class="badge bg-info ms-2">{{ collect($permissions)->flatten()->count() }} Total</span>
                            </label>
                            <div class="permissions-container">
                                @foreach($permissions as $group => $groupPermissions)
                                    <div class="permission-group mb-4">
                                        <div class="permission-group-header">
                                            <h6 class="permission-group-title">
                                                <i class="fas fa-folder-open text-primary me-2"></i> 
                                                {{ $group }}
                                                <span class="badge bg-secondary ms-2">{{ $groupPermissions->count() }}</span>
                                            </h6>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input group-checkbox" 
                                                       type="checkbox" 
                                                       id="group_{{ $loop->index }}"
                                                       onchange="toggleGroupPermissions({{ $loop->index }})">
                                                <label class="form-check-label" for="group_{{ $loop->index }}">
                                                    <i class="fas fa-check-double me-1"></i>Pilih Semua
                                                </label>
                                            </div>
                                        </div>
                                        <div class="permission-grid">
                                            @foreach($groupPermissions as $permission)
                                                <div class="permission-item">
                                                    <div class="form-check permission-check">
                                                        <input class="form-check-input permission-checkbox" 
                                                               type="checkbox" 
                                                               name="permissions[]" 
                                                               value="{{ $permission->id }}" 
                                                               id="permission_{{ $permission->id }}"
                                                               data-group="{{ $loop->parent->index }}"
                                                               {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="permission_{{ $permission->id }}">
                                                            <div class="permission-content">
                                                                <div class="permission-name">
                                                                    <i class="fas fa-key text-warning me-2"></i>
                                                                    <strong>{{ $permission->display_name }}</strong>
                                                                </div>
                                                                @if($permission->description)
                                                                    <div class="permission-description">
                                                                        {{ $permission->description }}
                                                                    </div>
                                                                @endif
                                                                <div class="permission-meta">
                                                                    <small class="text-muted">
                                                                        <code>{{ $permission->name }}</code>
                                                                    </small>
                                                                </div>
                                                            </div>
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('permissions')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('dashboard.roles.index') }}" class="btn btn-secondary">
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
                        <i class="fas fa-info-circle"></i> Informasi Role
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="role-info">
                        <h6><i class="fas fa-user-shield"></i> Detail Role</h6>
                        <ul class="list-unstyled">
                            <li><strong>Nama:</strong> {{ $role->name }}</li>
                            <li><strong>Display Name:</strong> {{ $role->display_name }}</li>
                            <li><strong>Status:</strong> 
                                @if($role->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </li>
                            <li><strong>Total Permissions:</strong> {{ $role->permissions->count() }}</li>
                            <li><strong>Total Users:</strong> {{ $role->users->count() }}</li>
                        </ul>
                    </div>
                    
                    <div class="role-info mt-4">
                        <h6><i class="fas fa-users"></i> Users dengan Role Ini</h6>
                        @if($role->users->count() > 0)
                            <ul class="list-unstyled">
                                @foreach($role->users as $user)
                                    <li><i class="fas fa-user"></i> {{ $user->full_name }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">Belum ada user dengan role ini</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function toggleGroupPermissions(groupIndex) {
    const groupCheckbox = document.getElementById(`group_${groupIndex}`);
    const permissionCheckboxes = document.querySelectorAll(`input[data-group="${groupIndex}"]`);
    
    permissionCheckboxes.forEach(checkbox => {
        checkbox.checked = groupCheckbox.checked;
    });
}

// Initialize group checkboxes based on individual permissions
document.addEventListener('DOMContentLoaded', function() {
    const groupCheckboxes = document.querySelectorAll('.group-checkbox');
    
    groupCheckboxes.forEach((groupCheckbox, groupIndex) => {
        const permissionCheckboxes = document.querySelectorAll(`input[data-group="${groupIndex}"]`);
        const checkedPermissions = document.querySelectorAll(`input[data-group="${groupIndex}"]:checked`);
        
        if (checkedPermissions.length === permissionCheckboxes.length) {
            groupCheckbox.checked = true;
        } else if (checkedPermissions.length > 0) {
            groupCheckbox.indeterminate = true;
        }
    });
});
</script>
@endpush

@push('styles')
<style>
/* Permission Groups Styling */
.permission-group {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 1.5rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.permission-group:hover {
    border-color: #667eea;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.15);
    transform: translateY(-2px);
}

.permission-group-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid #dee2e6;
}

.permission-group-title {
    color: #495057;
    margin: 0;
    font-weight: 600;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
}

.permission-group-title i {
    font-size: 1.2rem;
}

/* Permission Grid Layout */
.permission-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1rem;
}

.permission-item {
    background: white;
    border-radius: 8px;
    padding: 1rem;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.permission-item:hover {
    border-color: #667eea;
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.1);
    transform: translateY(-1px);
}

.permission-check {
    margin: 0;
}

.permission-check .form-check-input {
    margin-top: 0.25rem;
    transform: scale(1.2);
}

.permission-check .form-check-label {
    cursor: pointer;
    width: 100%;
    padding-left: 0.5rem;
}

.permission-content {
    width: 100%;
}

.permission-name {
    color: #2d3748;
    font-size: 1rem;
    margin-bottom: 0.5rem;
    display: flex;
    align-items: center;
}

.permission-name i {
    color: #f6ad55;
    font-size: 0.9rem;
}

.permission-description {
    color: #718096;
    font-size: 0.9rem;
    line-height: 1.4;
    margin-bottom: 0.5rem;
}

.permission-meta {
    margin-top: 0.5rem;
}

.permission-meta code {
    background: #f7fafc;
    color: #4a5568;
    padding: 0.2rem 0.4rem;
    border-radius: 4px;
    font-size: 0.8rem;
    border: 1px solid #e2e8f0;
}

/* Form Enhancements */
.form-group {
    margin-bottom: 2rem;
}

.form-label {
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
}

.form-label i {
    margin-right: 0.5rem;
    color: #667eea;
}

.form-control {
    border: 2px solid #e2e8f0;
    border-radius: 8px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
    font-size: 1rem;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.form-control.is-invalid {
    border-color: #e53e3e;
}

.form-control.is-invalid:focus {
    box-shadow: 0 0 0 0.2rem rgba(229, 62, 62, 0.25);
}

/* Checkbox Styling */
.form-check-input {
    border: 2px solid #cbd5e0;
    border-radius: 4px;
    width: 1.2rem;
    height: 1.2rem;
}

.form-check-input:checked {
    background-color: #667eea;
    border-color: #667eea;
}

.form-check-input:focus {
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Group Checkbox */
.group-checkbox {
    transform: scale(1.3);
}

.group-checkbox + label {
    font-weight: 600;
    color: #667eea;
    cursor: pointer;
}

/* Role Info Sidebar */
.role-info {
    padding: 1.5rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 12px;
    margin-bottom: 1.5rem;
    border: 1px solid #dee2e6;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.role-info h6 {
    color: #2d3748;
    margin-bottom: 1rem;
    font-weight: 600;
    display: flex;
    align-items: center;
}

.role-info h6 i {
    margin-right: 0.5rem;
    color: #667eea;
}

.role-info ul {
    margin: 0;
}

.role-info li {
    padding: 0.5rem 0;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.role-info li:last-child {
    border-bottom: none;
}

.role-info strong {
    color: #4a5568;
    font-weight: 600;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    margin-top: 2rem;
    padding-top: 2rem;
    border-top: 2px solid #e2e8f0;
}

.btn {
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-color: #667eea;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

.btn-secondary {
    background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);
    border-color: #a0aec0;
}

.btn-secondary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(160, 174, 192, 0.3);
}

/* Badge Styling */
.badge {
    font-size: 0.75rem;
    font-weight: 500;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
}

.badge.bg-info {
    background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%) !important;
}

.badge.bg-secondary {
    background: linear-gradient(135deg, #a0aec0 0%, #718096 100%) !important;
}

/* Responsive Design */
@media (max-width: 768px) {
    .permission-grid {
        grid-template-columns: 1fr;
    }
    
    .permission-group-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
}

/* Animation */
@keyframes slideInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.permission-group {
    animation: slideInUp 0.5s ease forwards;
}

.permission-group:nth-child(1) { animation-delay: 0.1s; }
.permission-group:nth-child(2) { animation-delay: 0.2s; }
.permission-group:nth-child(3) { animation-delay: 0.3s; }
.permission-group:nth-child(4) { animation-delay: 0.4s; }
.permission-group:nth-child(5) { animation-delay: 0.5s; }
</style>
@endpush
