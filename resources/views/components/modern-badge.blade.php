@props([
    'variant' => 'primary',
    'size' => 'md',
    'pill' => false,
    'icon' => null
])

@php
    $baseClasses = 'modern-badge';
    $variantClasses = [
        'primary' => 'bg-primary',
        'secondary' => 'bg-secondary',
        'success' => 'bg-success',
        'danger' => 'bg-danger',
        'warning' => 'bg-warning',
        'info' => 'bg-info',
        'light' => 'bg-light text-dark',
        'dark' => 'bg-dark',
        'pink' => 'bg-pink'
    ];
    $sizeClasses = [
        'sm' => 'badge-sm',
        'md' => '',
        'lg' => 'badge-lg'
    ];
    
    $classes = $baseClasses . ' ' . ($variantClasses[$variant] ?? $variantClasses['primary']);
    $classes .= ' ' . ($sizeClasses[$size] ?? '');
    
    if ($pill) {
        $classes .= ' rounded-pill';
    }
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    @if($icon)
        <i class="{{ $icon }} me-1"></i>
    @endif
    {{ $slot }}
</span>
