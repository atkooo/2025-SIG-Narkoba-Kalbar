@props([
    'headers' => [],
    'rows' => [],
    'emptyMessage' => 'Belum ada data',
    'emptyIcon' => 'fas fa-inbox',
    'emptyTitle' => 'Data Kosong',
    'emptyDescription' => 'Data akan muncul di sini setelah ditambahkan',
    'responsive' => true,
    'hover' => true,
    'striped' => false
])

<div class="modern-table">
    @if($responsive)
        <div class="table-responsive">
    @endif
        <table class="table table-hover {{ $striped ? 'table-striped' : '' }}">
            @if(!empty($headers))
                <thead>
                    <tr>
                        @foreach($headers as $header)
                            <th>{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
            @endif
            <tbody>
                @forelse($rows as $row)
                    <tr>
                        @foreach($row as $cell)
                            <td>{!! $cell !!}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($headers) }}" class="empty-state">
                            <i class="{{ $emptyIcon }}"></i>
                            <h5>{{ $emptyTitle }}</h5>
                            <p>{{ $emptyDescription }}</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @if($responsive)
        </div>
    @endif
</div>
