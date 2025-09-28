@extends('layouts.app')
@section('title', 'Data Kasus')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Data Kasus</h1>
        <div>
            <a href="{{ route('wizard.start') }}" class="btn btn-primary">Tambah Kasus</a>
        </div>
    </div>
@endsection
