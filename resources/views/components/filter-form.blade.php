@props([
    'action' => '#',
    'method' => 'GET',
    'class' => '',
    'columns' => 4
])

@php
    $colClass = match($columns) {
        2 => 'col-md-6',
        3 => 'col-md-4',
        4 => 'col-md-3',
        5 => 'col-md-2',
        6 => 'col-md-2',
        default => 'col-md-3'
    };
@endphp

<form action="{{ $action }}" method="{{ $method }}" class="component-card p-4 mb-4 {{ $class }}">
    @if($method !== 'GET')
        @csrf
        @method($method)
    @endif
    
    <div class="row">
        {{ $slot }}
        
        <div class="{{ $colClass }} mb-3 d-flex align-items-end">
            <div class="d-flex gap-2 w-100">
                <x-modern-button type="submit" variant="primary" icon="fas fa-search" class="flex-fill">
                    Cari
                </x-modern-button>
                <x-modern-button href="{{ $action }}" variant="secondary" icon="fas fa-undo" class="flex-fill">
                    Reset
                </x-modern-button>
            </div>
        </div>
    </div>
</form>
