@extends('layout.app')
@section('title','Edit Tersangka')
@section('content')
<h1 class="h5">Edit Tersangka</h1>
<form action="{{ route('cases.suspects.update',[$case->id_kasus,$suspect->id_tersangka]) }}" method="post" class="mt-3">
  @csrf @method('PUT')
  <div class="mb-3"><label class="form-label">Nama</label><input name="nama" class="form-control" value="{{ $suspect->nama }}" required></div>
  <div class="mb-3"><label class="form-label">Kewarganegaraan</label><input name="kewarganegaraan" class="form-control" value="{{ $suspect->kewarganegaraan }}"></div>
  <div class="mb-3"><label class="form-label">Usia</label><input type="number" name="usia" class="form-control" value="{{ $suspect->usia }}"></div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection
