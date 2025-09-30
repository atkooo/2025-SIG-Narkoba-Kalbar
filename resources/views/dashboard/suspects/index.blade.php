@extends('layouts.app')
@section('title', 'Manajemen Tersangka')
@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}">
            <i class="fas fa-home"></i> Dashboard
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-user-times"></i> Tersangka
    </li>
@endsection
@section('content')
    @php
        $statsData = [
            [
                'title' => 'Total Tersangka',
                'value' => $stats['total'] ?? 0,
                'icon' => 'fas fa-user-times',
                'iconColor' => 'linear-gradient(135deg, #8b5cf6, #7c3aed)'
            ],
            [
                'title' => 'Laki-laki',
                'value' => $stats['male'] ?? 0,
                'icon' => 'fas fa-male',
                'iconColor' => 'linear-gradient(135deg, #3b82f6, #1d4ed8)'
            ],
            [
                'title' => 'Perempuan',
                'value' => $stats['female'] ?? 0,
                'icon' => 'fas fa-female',
                'iconColor' => 'linear-gradient(135deg, #ec4899, #be185d)'
            ],
            [
                'title' => 'Usia < 25',
                'value' => $stats['young'] ?? 0,
                'icon' => 'fas fa-child',
                'iconColor' => 'linear-gradient(135deg, #f59e0b, #d97706)'
            ]
        ];
    @endphp

    <x-page-layout 
        title="Manajemen Tersangka" 
        icon="fas fa-user-times"
        :breadcrumb="$breadcrumb ?? null"
        :stats="$statsData"
    >
        <x-slot name="actions">
            <x-modern-button href="{{ route('dashboard.suspects.create') }}" variant="primary" icon="fas fa-plus">
                Tambah Tersangka
            </x-modern-button>
        </x-slot>

        <x-slot name="filters">
            <x-filter-form :action="route('dashboard.suspects.index')">
                <x-form-field 
                    label="Pencarian" 
                    name="search" 
                    :value="request('search')" 
                    placeholder="Nama, NIK..."
                />
                
                <x-form-field 
                    label="Jenis Kelamin" 
                    name="gender" 
                    type="select"
                    placeholder="Semua Jenis Kelamin"
                    :value="request('gender')"
                    :options="['laki-laki' => 'Laki-laki', 'perempuan' => 'Perempuan']"
                />
                
                <x-form-field 
                    label="Usia Min" 
                    name="min_age" 
                    type="number"
                    :value="request('min_age')"
                    placeholder="18"
                />
            </x-filter-form>
        </x-slot>

        <x-slot name="content">
            <div class="modern-table">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>NIK</th>
                                <th>Umur</th>
                                <th>Jenis Kelamin</th>
                                <th>Pekerjaan</th>
                                <th>Kasus</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suspects as $suspect)
                                <tr>
                                    <td><strong>{{ $suspect->full_name }}</strong></td>
                                    <td><code>{{ $suspect->nik }}</code></td>
                                    <td>{{ $suspect->age }} thn</td>
                                    <td>
                                        <span class="badge bg-{{ $suspect->gender == 'laki-laki' ? 'primary' : 'danger' }}">
                                            {{ ucfirst($suspect->gender) }}
                                        </span>
                                    </td>
                                    <td>{{ $suspect->occupation }}</td>
                                    <td>
                                        @if($suspect->caseSuspects->count() > 0)
                                            @foreach($suspect->caseSuspects as $index => $caseSuspect)
                                                @if($index > 0)<br>@endif
                                                <span class="badge bg-info me-1">
                                                    {{ $caseSuspect->case->case_number }}
                                                </span>
                                                <small class="text-muted">({{ $caseSuspect->role_in_case }})</small>
                                            @endforeach
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <x-action-group>
                                            <a href="{{ route('dashboard.suspects.show', $suspect->suspect_id) }}" class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('dashboard.suspects.edit', $suspect->suspect_id) }}" class="btn btn-outline-success btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </x-action-group>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="empty-state">
                                        <i class="fas fa-user-slash"></i>
                                        <h5>Belum ada tersangka</h5>
                                        <p>Mulai dengan menambahkan tersangka pertama</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($suspects->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $suspects->links() }}
                    </div>
                @endif
            </div>
        </x-slot>
    </x-page-layout>
@endsection