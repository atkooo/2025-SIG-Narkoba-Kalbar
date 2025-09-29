@props([
    'tabs' => [],
    'activeTab' => 0,
    'class' => '',
    'id' => 'tabContent'
])

<div class="dashboard-tabs {{ $class }}">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs" id="{{ $id }}Tabs" role="tablist">
            @foreach($tabs as $index => $tab)
                <li class="nav-item" role="presentation">
                    <button 
                        class="nav-link {{ $index === $activeTab ? 'active' : '' }}" 
                        id="{{ $tab['id'] ?? 'tab-' . $index }}-tab" 
                        data-bs-toggle="tab" 
                        data-bs-target="#{{ $tab['id'] ?? 'tab-' . $index }}" 
                        type="button" 
                        role="tab"
                    >
                        @if($tab['icon'] ?? false)
                            <i class="{{ $tab['icon'] }}"></i>
                        @endif
                        {{ $tab['title'] ?? $tab }}
                    </button>
                </li>
            @endforeach
        </ul>
    </div>
    
    <div class="card-body">
        <div class="tab-content" id="{{ $id }}TabsContent">
            @foreach($tabs as $index => $tab)
                <div 
                    class="tab-pane fade {{ $index === $activeTab ? 'show active' : '' }}" 
                    id="{{ $tab['id'] ?? 'tab-' . $index }}" 
                    role="tabpanel"
                >
                    {{ $tab['content'] ?? $tab }}
                </div>
            @endforeach
        </div>
    </div>
</div>
