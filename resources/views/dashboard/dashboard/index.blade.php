@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumb')
    <li class="breadcrumb-item active" aria-current="page">
        <i class="fas fa-home"></i>
        Dashboard
    </li>
@endsection
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Data Kasus</h1>
        <div>
            <a href="{{ route('wizard.start') }}" class="btn btn-primary">Tambah Kasus</a>
        </div>
    </div>
@endsection
