@props([
    'title' => '',
    'subtitle' => '',
    'icon' => null,
    'breadcrumb' => null,
    'actions' => null,
    'stats' => null,
    'filters' => null,
    'content' => null,
    'class' => ''
])

<div class="dashboard-page {{ $class }}">
    
    @if($breadcrumb)
        <nav aria-label="breadcrumb" class="breadcrumb-nav">
            <div class="container-fluid">
                <ol class="breadcrumb">
                    {{ $breadcrumb }}
                </ol>
            </div>
        </nav>
    @endif

    <x-page-header 
        :title="$title"
        :subtitle="$subtitle"
        :icon="$icon"
    >
        <x-slot name="actions">
            {{ $actions ?? $slot }}
        </x-slot>
    </x-page-header>

    @if($stats)
        <x-stats-grid :stats="$stats" />
    @endif

    @if($filters)
        {{ $filters }}
    @endif

    <div class="component-card">
        <div class="card-body">
            {{ $content ?? $slot }}
        </div>
    </div>
</div>

