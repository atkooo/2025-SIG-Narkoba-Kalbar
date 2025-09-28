@extends('layout.app')
@section('title','Tambah Tersangka')
@section('content')
<h1 class="h5">Tambah Tersangka untuk Kasus #{{ $case->id_kasus }}</h1>
<form action="{{ route('cases.suspects.store',$case->id_kasus) }}" method="post" class="mt-3">
  @csrf
  <div class="mb-3"><label class="form-label">Nama</label><input name="nama" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Kewarganegaraan</label><input name="kewarganegaraan" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Usia</label><input type="number" name="usia" class="form-control"></div>
  <button class="btn btn-primary">Simpan</button>
</form>
@endsection
