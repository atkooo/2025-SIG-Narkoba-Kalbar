@props([
    'data' => [],
    'columns' => [],
    'emptyMessage' => 'Belum ada data',
    'emptyIcon' => 'fas fa-inbox',
    'emptyTitle' => 'Data Kosong',
    'emptyDescription' => 'Data akan muncul di sini setelah ditambahkan',
    'responsive' => true,
    'hover' => true,
    'striped' => false,
    'actions' => null,
    'pagination' => null
])

<div class="modern-table">
    @if($responsive)
        <div class="table-responsive">
    @endif
        <table class="table table-hover {{ $striped ? 'table-striped' : '' }}">
            @if(!empty($columns))
                <thead>
                    <tr>
                        @foreach($columns as $column)
                            <th>{{ is_array($column) ? ($column['label'] ?? '') : $column }}</th>
                        @endforeach
                        @if($actions)
                            <th class="text-center">Aksi</th>
                        @endif
                    </tr>
                </thead>
            @endif
            <tbody>
                @forelse($data as $item)
                    <tr>
                        @foreach($columns as $column)
                            <td>
                                @if(is_array($column) && isset($column['field']))
                                    {{ $item->{$column['field']} ?? '-' }}
                                @elseif(is_string($column))
                                    {{ $item->{$column} ?? '-' }}
                                @else
                                    {{ $item }}
                                @endif
                            </td>
                        @endforeach
                        @if($actions)
                            <td class="text-center">
                                <x-action-group>
                                    {{ $actions }}
                                </x-action-group>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + ($actions ? 1 : 0) }}" class="empty-state">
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
    
    @if($pagination)
        <div class="d-flex justify-content-center mt-4">
            {{ $pagination }}
        </div>
    @endif
</div>
