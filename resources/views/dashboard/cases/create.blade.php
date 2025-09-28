@extends('layout.app')
@section('title','Tambah Kasus')
@section('content')
<h1 class="h4">Tambah Kasus</h1>
<form action="{{ route('cases.store') }}" method="post" class="mt-3">
  @csrf
  <div class="mb-3">
    <label class="form-label">Nomor LKN</label>
    <input name="nomor_lkn" class="form-control" value="{{ old('nomor_lkn') }}" required>
    @error('nomor_lkn')<div class="text-danger small">{{ $message }}</div>@enderror
  </div>
  <div class="mb-3">
    <label class="form-label">Tanggal Kasus</label>
    <input type="date" name="tanggal_kasus" class="form-control" value="{{ old('tanggal_kasus') }}">
  </div>
  <button class="btn btn-primary">Simpan</button>
</form>
@endsection
