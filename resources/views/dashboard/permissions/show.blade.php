@extends('layouts.app')
@section('title', 'Detail Permission')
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
        <i class="fas fa-eye"></i> Detail Permission
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Detail Permission: {{ $permission->display_name }}" 
        icon="fas fa-eye"
    >
        <x-slot name="actions">
            <a href="{{ route('dashboard.permissions.edit', $permission) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Permission
            </a>
        </x-slot>
    </x-page-header>

    <div class="row">
        <div class="col-lg-8">
            <!-- Permission Information -->
            <div class="modern-card mb-4">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-key"></i> Informasi Permission
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-tag"></i> Nama Permission</label>
                                <p><code>{{ $permission->name }}</code></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-eye"></i> Display Name</label>
                                <p>{{ $permission->display_name }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-folder"></i> Group</label>
                                <p>{{ $permission->group ?: 'Tidak ada group' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-check-circle"></i> Status</label>
                                <p>
                                    @if($permission->is_active)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times"></i> Nonaktif
                                        </span>
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <label><i class="fas fa-align-left"></i> Deskripsi</label>
                        <p>{{ $permission->description ?: 'Tidak ada deskripsi' }}</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-calendar"></i> Dibuat</label>
                                <p>{{ $permission->created_at->format('d F Y, H:i') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-calendar"></i> Diperbarui</label>
                                <p>{{ $permission->updated_at->format('d F Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Roles with this Permission -->
            <div class="modern-card">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-user-shield"></i> Roles dengan Permission Ini
                        <span class="badge bg-primary ms-2">{{ $permission->roles->count() }} roles</span>
                    </h5>
                </div>
                <div class="modern-card-body">
                    @if($permission->roles->count() > 0)
                        <div class="row">
                            @foreach($permission->roles as $role)
                                <div class="col-md-6 col-lg-4 mb-3">
                                    <div class="role-item">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-user-shield text-primary me-3"></i>
                                            <div>
                                                <h6 class="role-name">{{ $role->display_name }}</h6>
                                                <small class="text-muted">{{ $role->name }}</small>
                                                <br>
                                                <small class="text-muted">
                                                    {{ $role->users->count() }} users
                                                </small>
                                            </div>
                                        </div>
                                        <div class="role-status mt-2">
                                            @if($role->is_active)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-danger">Nonaktif</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-user-shield fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Belum ada role dengan permission ini</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Statistics -->
            <div class="modern-card mb-4">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-chart-bar"></i> Statistik
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="stats-item">
                        <div class="stats-icon">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="stats-content">
                            <h6>{{ $permission->roles->count() }}</h6>
                            <p>Total Roles</p>
                        </div>
                    </div>
                    
                    <div class="stats-item">
                        <div class="stats-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stats-content">
                            <h6>{{ $permission->roles->sum(function($role) { return $role->users->count(); }) }}</h6>
                            <p>Total Users</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Permission Usage -->
            <div class="modern-card">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-info-circle"></i> Informasi Penggunaan
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="usage-info">
                        <h6><i class="fas fa-lightbulb"></i> Tips</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success"></i> Permission ini digunakan untuk kontrol akses</li>
                            <li><i class="fas fa-check text-success"></i> Dapat digunakan di middleware</li>
                            <li><i class="fas fa-check text-success"></i> Dapat dicek di controller atau view</li>
                        </ul>
                    </div>
                    
                    <div class="usage-info mt-4">
                        <h6><i class="fas fa-code"></i> Contoh Penggunaan</h6>
                        <div class="code-example">
                            <code>@permission('{{ $permission->name }}')</code><br>
                            <code>&nbsp;&nbsp;// Konten yang memerlukan permission</code><br>
                            <code>@endpermission</code>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.info-item {
    margin-bottom: 1rem;
}

.info-item label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
    display: block;
}

.info-item p {
    margin-bottom: 0;
    color: #6c757d;
}

.role-item {
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.role-item:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.role-name {
    margin-bottom: 0;
    font-size: 1rem;
    color: #495057;
}

.stats-item {
    display: flex;
    align-items: center;
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.stats-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.2rem;
    margin-right: 1rem;
}

.stats-content h6 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 0;
    color: #495057;
}

.stats-content p {
    margin-bottom: 0;
    color: #6c757d;
    font-size: 0.9rem;
}

.usage-info {
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 8px;
    margin-bottom: 1rem;
}

.usage-info h6 {
    color: #495057;
    margin-bottom: 0.5rem;
}

.code-example {
    background-color: #2d3748;
    color: #e2e8f0;
    padding: 1rem;
    border-radius: 4px;
    font-family: 'Courier New', monospace;
    font-size: 0.9rem;
}

code {
    background-color: #e9ecef;
    padding: 0.2rem 0.4rem;
    border-radius: 4px;
    font-size: 0.9rem;
}
</style>
@endpush
