@props([
    'stats' => [],
    'columns' => 4,
    'class' => ''
])

@php
    $colClass = match($columns) {
        2 => 'col-lg-6 col-md-6',
        3 => 'col-lg-4 col-md-6',
        4 => 'col-lg-3 col-md-6',
        6 => 'col-lg-2 col-md-4 col-sm-6',
        default => 'col-lg-3 col-md-6'
    };
@endphp

<div class="row mb-5 {{ $class }}">
    @foreach($stats as $stat)
        <div class="{{ $colClass }} mb-3">
            <x-stats-card 
                :title="$stat['title'] ?? ''"
                :value="$stat['value'] ?? 0"
                :icon="$stat['icon'] ?? 'fas fa-chart-line'"
                :icon-color="$stat['iconColor'] ?? 'linear-gradient(135deg, #3b82f6, #1d4ed8)'"
                :change="$stat['change'] ?? null"
                :change-type="$stat['changeType'] ?? 'neutral'"
                :description="$stat['description'] ?? ''"
                :href="$stat['href'] ?? null"
            />
        </div>
    @endforeach
</div>
