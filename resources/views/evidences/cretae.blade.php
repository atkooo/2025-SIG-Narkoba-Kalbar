@extends('layout.app')
@section('title','Tambah Barang Bukti')
@section('content')
<h1 class="h5">Tambah Barang Bukti untuk Kasus #{{ $case->id_kasus }}</h1>
<form action="{{ route('cases.evidences.store',$case->id_kasus) }}" method="post" class="mt-3">
  @csrf
  <div class="mb-3"><label class="form-label">Nama</label><input name="nama" class="form-control" required></div>
  <div class="mb-3"><label class="form-label">Jumlah</label><input type="number" step="0.001" name="jumlah" class="form-control"></div>
  <div class="mb-3"><label class="form-label">Satuan</label><input name="satuan" class="form-control"></div>
  <button class="btn btn-primary">Simpan</button>
</form>
@endsection
