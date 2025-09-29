@extends('layouts.app')
@section('title', 'Detail Kasus')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-eye"></i> Detail Kasus
    </li>
@endsection
@section('content')
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-eye text-primary"></i> Detail Kasus {{ $case->case_number }}</h1>
        <div>
            <a href="{{ route('dashboard.cases.edit', $case->case_id) }}">
                <i class="fas fa-edit"></i> Edit Kasus
            </a>
        </div>
    </div>

    <!-- Case Status -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h5 class="mb-2">Status Kasus</h5>
                            <span class="badge bg-primary fs-6">{{ ucfirst($case->status) }}</span>
                        </div>
                        <div class="col-md-6 text-end">
                            <small class="text-muted">
                                Dibuat: {{ $case->created_at->format('d M Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Case Details -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-info-circle text-primary"></i> Informasi Dasar</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>No. Kasus:</strong> {{ $case->case_number }}</p>
                    <p><strong>Tanggal:</strong> {{ $case->incident_date }}</p>
                    <p><strong>Distrik:</strong> {{ $case->district }}</p>
                </div>
                <div class="col-md-6">
                    <p><strong>Kabupaten:</strong> {{ $case->regency }}</p>
                    <p><strong>Provinsi:</strong> {{ $case->province }}</p>
                </div>
            </div>
            <div class="mt-3">
                <strong>Deskripsi:</strong>
                <p>{{ $case->description }}</p>
            </div>
        </div>
    </div>
@endsection