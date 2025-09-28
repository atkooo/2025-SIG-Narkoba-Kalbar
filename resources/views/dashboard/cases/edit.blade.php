@extends('layout.app')
@section('title','Edit Kasus')
@section('content')
<h1 class="h4">Edit Kasus</h1>
<form action="{{ route('cases.update',$case->id_kasus) }}" method="post" class="mt-3">
  @csrf @method('PUT')
  <div class="mb-3">
    <label class="form-label">Nomor LKN</label>
    <input name="nomor_lkn" class="form-control" value="{{ old('nomor_lkn',$case->nomor_lkn) }}" required>
    @error('nomor_lkn')<div class="text-danger small">{{ $message }}</div>@enderror
  </div>
  <div class="mb-3">
    <label class="form-label">Tanggal Kasus</label>
    <input type="date" name="tanggal_kasus" class="form-control" value="{{ old('tanggal_kasus',$case->tanggal_kasus) }}">
  </div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection
