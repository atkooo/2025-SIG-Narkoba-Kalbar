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
    <!-- Breadcrumb -->
    @if($breadcrumb)
        <nav aria-label="breadcrumb" class="breadcrumb-nav">
            <div class="container-fluid">
                <ol class="breadcrumb">
                    {{ $breadcrumb }}
                </ol>
            </div>
        </nav>
    @endif

    <!-- Page Header -->
    <x-page-header 
        :title="$title"
        :subtitle="$subtitle"
        :icon="$icon"
    >
        <x-slot name="actions">
            {{ $actions ?? $slot }}
        </x-slot>
    </x-page-header>

    <!-- Statistics Cards -->
    @if($stats)
        <x-stats-grid :stats="$stats" />
    @endif

    <!-- Filters -->
    @if($filters)
        {{ $filters }}
    @endif

    <!-- Main Content -->
    <div class="component-card">
        <div class="card-body">
            {{ $content ?? $slot }}
        </div>
    </div>
</div>
