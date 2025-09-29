@props([
    'title' => '',
    'subtitle' => '',
    'icon' => null,
    'breadcrumb' => null,
    'actions' => null
])

<div class="page-header mb-5">
    @if($breadcrumb)
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                {{ $breadcrumb }}
            </ol>
        </nav>
    @endif
    
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                @if($icon)
                    <i class="{{ $icon }} text-primary me-3"></i>
                @endif
                {{ $title }}
            </h1>
            @if($subtitle)
                <p class="page-subtitle text-muted mb-0">{{ $subtitle }}</p>
            @endif
        </div>
        
        @if($actions || isset($actions))
            <div class="page-actions">
                {{ $actions ?? $slot }}
            </div>
        @endif
    </div>
</div>
