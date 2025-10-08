@extends('layouts.app')
@section('title', 'Permission Management')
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
        <i class="fas fa-key"></i> Permission Management
    </li>
@endsection
@section('content')
    <x-page-header 
        title="Permission Management" 
        icon="fas fa-key"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.permissions.create') }}" variant="primary" icon="fas fa-plus">
                Permission Baru
            </x-modern-button>
        </x-slot>
    </x-page-header>

    <!-- Permission Groups -->
    @foreach($permissions as $group => $groupPermissions)
        <div class="modern-card mb-4">
            <div class="modern-card-header">
                <h5 class="modern-card-title">
                    <i class="fas fa-folder"></i> {{ $group }}
                    <span class="badge bg-primary ms-2">{{ $groupPermissions->count() }} permissions</span>
                </h5>
            </div>
            <div class="modern-card-body">
                <div class="row">
                    @foreach($groupPermissions as $permission)
                        <div class="col-md-6 col-lg-4 mb-3">
                            <div class="permission-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="permission-info">
                                        <h6 class="permission-name">{{ $permission->display_name }}</h6>
                                        <p class="permission-description">{{ $permission->description }}</p>
                                        <small class="text-muted">
                                            <code>{{ $permission->name }}</code>
                                        </small>
                                    </div>
                                    <div class="permission-actions">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('dashboard.permissions.show', $permission) }}" 
                                               class="btn btn-outline-info btn-sm" 
                                               title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.permissions.edit', $permission) }}" 
                                               class="btn btn-outline-warning btn-sm" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($permission->roles->count() == 0)
                                                <form action="{{ route('dashboard.permissions.destroy', $permission) }}" 
                                                      method="POST" 
                                                      class="d-inline"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus permission ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-outline-danger btn-sm" 
                                                            title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="permission-meta">
                                    <span class="badge bg-secondary">
                                        {{ $permission->roles->count() }} roles
                                    </span>
                                    @if($permission->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-danger">Nonaktif</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach

    @if($permissions->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-key fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Belum ada permission</h5>
            <p class="text-muted">Mulai dengan membuat permission pertama Anda.</p>
            <a href="{{ route('dashboard.permissions.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Buat Permission Pertama
            </a>
        </div>
    @endif
@endsection

@push('styles')
<style>
.permission-item {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 1rem;
    background-color: #f8f9fa;
    transition: all 0.3s ease;
}

.permission-item:hover {
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transform: translateY(-2px);
}

.permission-name {
    color: #495057;
    margin-bottom: 0.5rem;
    font-size: 1rem;
}

.permission-description {
    color: #6c757d;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.permission-meta {
    margin-top: 0.5rem;
}

.permission-meta .badge {
    margin-right: 0.25rem;
}
</style>
@endpush
