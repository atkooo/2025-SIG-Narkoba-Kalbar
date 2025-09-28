@extends('layout.app')
@section('title','Edit Barang Bukti')
@section('content')
<h1 class="h5">Edit Barang Bukti</h1>
<form action="{{ route('cases.evidences.update',[$case->id_kasus,$evidence->id_barang_bukti]) }}" method="post" class="mt-3">
  @csrf @method('PUT')
  <div class="mb-3"><label class="form-label">Nama</label><input name="nama" class="form-control" value="{{ $evidence->nama }}" required></div>
  <div class="mb-3"><label class="form-label">Jumlah</label><input type="number" step="0.001" name="jumlah" class="form-control" value="{{ $evidence->jumlah }}"></div>
  <div class="mb-3"><label class="form-label">Satuan</label><input name="satuan" class="form-control" value="{{ $evidence->satuan }}"></div>
  <button class="btn btn-primary">Update</button>
</form>
@endsection
