@extends('layout.app')
@section('title', 'Wizard - Tersangka')
@section('content')
    <h1 class="h5">Step 2: Tersangka</h1>

    <form action="{{ route('wizard.tersangka.add') }}" method="post" class="row g-2 mb-3">
        @csrf
        <div class="d-flex gap-1 justify-content-center">
            <div class="col-md-4"><input name="nama" class="form-control" placeholder="Nama" required></div>
            <div class="col-md-4"><input name="kewarganegaraan" class="form-control" placeholder="Kewarganegaraan"></div>
            <div class="col-md-4"><input type="number" name="usia" class="form-control" placeholder="Usia"></div>
        </div>
        <button class="btn btn-primary" style="width: 1000px">Tambah</button>
    </form>
    </div>

    <ul class="list-group mb-3">
        @forelse(($state['tersangka'] ?? []) as $i=>$s)
            <li class="list-group-item">{{ $i + 1 }}. {{ $s['nama'] }} <small
                    class="text-muted">({{ $s['kewarganegaraan'] ?? '-' }}, {{ $s['usia'] ?? '-' }} th)</small></li>
        @empty
            <li class="list-group-item">Belum ada.</li>
        @endforelse
    </ul>

    <form action="{{ route('wizard.tersangka.next') }}" method="post">@csrf
        <button class="btn btn-secondary">Next</button>
    </form>
@endsection
