@props([
    'icon' => 'fas fa-inbox',
    'title' => 'Data Kosong',
    'description' => 'Data akan muncul di sini setelah ditambahkan',
    'action' => null,
    'actionText' => 'Tambah Data',
    'actionHref' => '#',
    'actionIcon' => 'fas fa-plus'
])

<div class="empty-state">
    <i class="{{ $icon }}"></i>
    <h5>{{ $title }}</h5>
    <p>{{ $description }}</p>
    @if($action || $actionText)
        <div class="mt-3">
            @if($action)
                {{ $action }}
            @else
                <a href="{{ $actionHref }}" class="btn modern-btn modern-btn-primary">
                    <i class="{{ $actionIcon }}"></i> {{ $actionText }}
                </a>
            @endif
        </div>
    @endif
</div>
