@props([
    'size' => 'sm',
    'vertical' => false
])

@php
    $classes = 'action-btn-group';
    if ($vertical) {
        $classes .= ' flex-column';
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>
