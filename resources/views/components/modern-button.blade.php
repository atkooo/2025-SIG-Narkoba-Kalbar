@props([
    'variant' => 'primary',
    'size' => 'md',
    'icon' => null,
    'href' => null,
    'type' => 'button',
    'disabled' => false,
    'loading' => false,
    'outline' => false,
    'block' => false,
    'class' => ''
])

@php
    $baseClasses = 'modern-btn';
    $variantClasses = [
        'primary' => 'modern-btn-primary',
        'secondary' => 'modern-btn-secondary',
        'success' => 'modern-btn-success',
        'danger' => 'modern-btn-danger',
        'warning' => 'modern-btn-warning',
        'info' => 'modern-btn-info',
        'light' => 'modern-btn-light',
        'dark' => 'modern-btn-dark',
        'outline' => 'modern-btn-outline'
    ];
    $sizeClasses = [
        'sm' => 'modern-btn-sm',
        'md' => '',
        'lg' => 'modern-btn-lg'
    ];
    
    $classes = $baseClasses . ' ' . ($variantClasses[$variant] ?? $variantClasses['primary']);
    $classes .= ' ' . ($sizeClasses[$size] ?? '');
    
    if ($outline || $variant === 'outline') {
        $classes .= ' modern-btn-outline';
    }
    
    if ($block) {
        $classes .= ' w-100';
    }
    
    if ($disabled || $loading) {
        $classes .= ' disabled';
    }
    
    if ($class) {
        $classes .= ' ' . $class;
    }
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($loading)
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
        @elseif($icon)
            <i class="{{ $icon }} me-2"></i>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }} {{ $disabled || $loading ? 'disabled' : '' }}>
        @if($loading)
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
        @elseif($icon)
            <i class="{{ $icon }} me-2"></i>
        @endif
        {{ $slot }}
    </button>
@endif
