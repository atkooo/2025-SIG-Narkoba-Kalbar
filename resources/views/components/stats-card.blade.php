@props([
    'title' => '',
    'value' => '',
    'icon' => 'fas fa-chart-line',
    'iconColor' => 'linear-gradient(135deg, #3b82f6, #1d4ed8)',
    'change' => null,
    'changeType' => 'neutral',
    'description' => '',
    'href' => null,
    'class' => ''
])

@php
    $changeClasses = [
        'positive' => 'positive',
        'negative' => 'negative',
        'neutral' => ''
    ];
    $changeClass = $changeClasses[$changeType] ?? '';
@endphp

<div class="stats-card {{ $class }}">
    @if($href)
        <a href="{{ $href }}" class="text-decoration-none">
    @endif
    <div class="card-body">
        <div class="stats-icon" style="background: {{ $iconColor }};">
            <i class="{{ $icon }}"></i>
        </div>
        <div class="stats-number">{{ $value }}</div>
        <div class="stats-label">{{ $title }}</div>
        @if($change)
            <div class="stats-change {{ $changeClass }}">
                <i class="fas fa-arrow-up"></i>
                <span>{{ $change }}</span>
            </div>
        @endif
        @if($description)
            <div class="stats-description">
                <small class="text-muted">{{ $description }}</small>
            </div>
        @endif
    </div>
    @if($href)
        </a>
    @endif
</div>
