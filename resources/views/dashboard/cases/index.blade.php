@extends('layout.app')
@section('title', 'Data Kasus')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Data Kasus</h1>
        <div>
            <a href="{{ route('wizard.start') }}" class="btn btn-primary">Tambah Kasus</a>
        </div>
    </div>

    <form class="row g-2 mb-3">
        <div class="col-auto">
            <input class="form-control" name="q" value="{{ $q }}" placeholder="Cari nomor LKN / tanggal"
                style="margin-top:20px">
        </div>
        <div class="col-auto">
            <button class="btn btn-secondary">Cari</button>
        </div>
    </form>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th class="table-primary">Nomor LKN</th>
                <th class="table-primary">Tanggal</th>
                <th class="table-primary">TKP</th>
                <th class="table-primary">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($cases as $c)
                <tr>
                    <td><a href="{{ route('cases.show', $c->id_kasus) }}">{{ $c->nomor_lkn }}</a></td>
                    <td>{{ $c->tanggal_kasus }}</td>
                    <td>{{ $c->tkp()->count() }}</td>
                    <td class="d-flex gap-1 justify-content-center">
                        <a href="{{ route('cases.edit', $c->id_kasus) }}" class="btn btn-outline-primary"><i
                                class="fas fa-pen"></i></a>
                        <form action="{{ route('cases.destroy', $c->id_kasus) }}" method="post"
                            onsubmit="return confirm('Hapus data ini?');" style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                <div class="container">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @yield('content')
                </div>
            @empty
                <div class="alert alert-info">
                    <strong>Data is not available yet</strong>
                </div>
            @endforelse
        </tbody>
    </table>

    {{ $cases->links() }}
@endsection
