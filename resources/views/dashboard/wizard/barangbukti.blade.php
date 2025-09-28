@extends('layout.app')
@section('title','Wizard - Barang Bukti')
@section('content')
<h1 class="h5">Step 3: Barang Bukti</h1>

<form action="{{ route('wizard.barangbukti.add') }}" method="post" class="row g-2 mb-3">
  @csrf
  <div class="col-md-4"><input name="nama" class="form-control" placeholder="Nama" required></div>
  <div class="col-md-3"><input type="number" step="0.001" name="jumlah" class="form-control" placeholder="Jumlah"></div>
  <div class="col-md-3"><input name="satuan" class="form-control" placeholder="Satuan"></div>
  <div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div>
</form>

<ul class="list-group mb-3">
  @forelse(($state['barang_bukti'] ?? []) as $i=>$b)
    <li class="list-group-item">{{ $i+1 }}. {{ $b['nama'] }} <small class="text-muted">({{ $b['jumlah'] ?? '-' }} {{ $b['satuan'] ?? '' }})</small></li>
  @empty
    <li class="list-group-item">Belum ada.</li>
  @endforelse
</ul>

<form action="{{ route('wizard.barangbukti.next') }}" method="post">@csrf
  <button class="btn btn-secondary">Next</button>
</form>
@endsection
