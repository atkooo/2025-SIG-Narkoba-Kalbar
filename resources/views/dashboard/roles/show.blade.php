@extends('layouts.app')
@section('title', 'Detail Role')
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
        <i class="fas fa-eye"></i> Detail Role
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Detail Role: {{ $role->display_name }}" 
        icon="fas fa-eye"
    >
        <x-slot name="actions">
            <a href="{{ route('dashboard.roles.edit', $role) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit Role
            </a>
        </x-slot>
    </x-page-header>

    <div class="row">
        <div class="col-lg-8">
            <!-- Role Information -->
            <div class="modern-card mb-4">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-user-shield"></i> Informasi Role
                    </h5>
                </div>
                <div class="modern-card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-tag"></i> Nama Role</label>
                                <p>{{ $role->name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-eye"></i> Display Name</label>
                                <p>{{ $role->display_name }}</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="info-item">
                        <label><i class="fas fa-align-left"></i> Deskripsi</label>
                        <p>{{ $role->description ?: 'Tidak ada deskripsi' }}</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-check-circle"></i> Status</label>
                                <p>
                                    @if($role->is_active)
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
                        <div class="col-md-6">
                            <div class="info-item">
                                <label><i class="fas fa-calendar"></i> Dibuat</label>
                                <p>{{ $role->created_at->format('d F Y, H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Permissions -->
            <div class="modern-card mb-4">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-key"></i> Permissions
                        <span class="badge bg-primary ms-2">{{ $role->permissions->count() }} permissions</span>
                    </h5>
                </div>
                <div class="modern-card-body">
                    @if($role->permissions->count() > 0)
                        @foreach($role->permissions->groupBy('group') as $group => $groupPermissions)
                            <div class="permission-group mb-4">
                                <h6 class="permission-group-title">
                                    <i class="fas fa-folder"></i> {{ $group }}
                                    <span class="badge bg-secondary">{{ $groupPermissions->count() }} permissions</span>
                                </h6>
                                <div class="row">
                                    @foreach($groupPermissions as $permission)
                                        <div class="col-md-6 col-lg-4 mb-2">
                                            <div class="permission-item">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-key text-primary me-2"></i>
                                                    <div>
                                                        <strong>{{ $permission->display_name }}</strong>
                                                        @if($permission->description)
                                                            <br><small class="text-muted">{{ $permission->description }}</small>
                                                        @endif
                                                        <br><small class="text-muted"><code>{{ $permission->name }}</code></small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-key fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Role ini belum memiliki permission</p>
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
                            <i class="fas fa-key"></i>
                        </div>
                        <div class="stats-content">
                            <h6>{{ $role->permissions->count() }}</h6>
                            <p>Total Permissions</p>
                        </div>
                    </div>
                    
                    <div class="stats-item">
                        <div class="stats-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stats-content">
                            <h6>{{ $role->users->count() }}</h6>
                            <p>Total Users</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Users with this Role -->
            <div class="modern-card">
                <div class="modern-card-header">
                    <h5 class="modern-card-title">
                        <i class="fas fa-users"></i> Users dengan Role Ini
                    </h5>
                </div>
                <div class="modern-card-body">
                    @if($role->users->count() > 0)
                        <div class="user-list">
                            @foreach($role->users as $user)
                                <div class="user-item">
                                    <div class="d-flex align-items-center">
                                        @if($user->profile_image)
                                            <img src="{{ $user->profile_image_url }}" alt="Profile" class="user-avatar me-3">
                                        @else
                                            <div class="user-avatar me-3">{{ strtoupper(substr($user->full_name, 0, 1)) }}</div>
                                        @endif
                                        <div>
                                            <h6 class="user-name">{{ $user->full_name }}</h6>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-users fa-2x text-muted mb-2"></i>
                            <p class="text-muted">Belum ada user dengan role ini</p>
                        </div>
                    @endif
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

.permission-group {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 1rem;
    background-color: #f8f9fa;
}

.permission-group-title {
    color: #495057;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.permission-item {
    padding: 0.5rem;
    background-color: white;
    border-radius: 4px;
    border: 1px solid #e9ecef;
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

.user-item {
    padding: 0.75rem;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    margin-bottom: 0.5rem;
    background-color: white;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
}

.user-name {
    margin-bottom: 0;
    font-size: 0.9rem;
    color: #495057;
}
</style>
@endpush
