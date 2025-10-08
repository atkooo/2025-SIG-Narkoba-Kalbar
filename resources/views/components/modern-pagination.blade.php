@props(['paginator' => null, 'tableId' => null])

@if($paginator && $paginator->hasPages())
<div class="modern-pagination-wrapper">
    <div class="row align-items-center">
        <!-- Pagination Info -->
        <div class="col-md-6">
            <div class="pagination-info">
                <div class="d-flex align-items-center">
                    <div class="pagination-icon me-2">
                        <i class="fas fa-info-circle text-primary"></i>
                    </div>
                    <div class="pagination-text">
                        <span class="fw-semibold text-dark">
                            Showing {{ $paginator->firstItem() ?? 0 }} to {{ $paginator->lastItem() ?? 0 }} 
                            of {{ $paginator->total() }} entries
                        </span>
                        @if($paginator->hasPages())
                            <small class="text-muted d-block">
                                Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}
                            </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Pagination Controls -->
        <div class="col-md-6">
            <nav aria-label="Modern pagination" class="d-flex justify-content-end">
                <ul class="modern-pagination">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link page-link-prev">
                                <i class="fas fa-chevron-left"></i>
                                <span class="d-none d-sm-inline">Previous</span>
                            </span>
                        </li>
                    @else
                        <li class="page-item">
                            <a href="{{ $paginator->previousPageUrl() }}" class="page-link page-link-prev" rel="prev">
                                <i class="fas fa-chevron-left"></i>
                                <span class="d-none d-sm-inline">Previous</span>
                            </a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <li class="page-item disabled">
                                <span class="page-link page-link-dots">{{ $element }}</span>
                            </li>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="page-item active">
                                        <span class="page-link">{{ $page }}</span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a href="{{ $url }}" class="page-link">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <li class="page-item">
                            <a href="{{ $paginator->nextPageUrl() }}" class="page-link page-link-next" rel="next">
                                <span class="d-none d-sm-inline">Next</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link page-link-next">
                                <span class="d-none d-sm-inline">Next</span>
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </div>
</div>
@endif

@if($tableId)
<style>
/* Modern DataTables Pagination Styles */
.dataTables_wrapper .dataTables_paginate {
    margin-top: 1.5rem;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    border: 1px solid #e3e6f0;
    border-radius: 0.5rem;
    margin: 0 3px;
    padding: 0.5rem 0.75rem;
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fc 100%);
    color: #5a5c69;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-color: #667eea;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white !important;
    border-color: #667eea;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled {
    background: #f8f9fc;
    color: #adb5bd;
    border-color: #e3e6f0;
    cursor: not-allowed;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
    background: #f8f9fc;
    color: #adb5bd;
    transform: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

/* Pagination Info Styling */
.dataTables_wrapper .dataTables_info {
    color: #5a5c69;
    font-size: 0.875rem;
    font-weight: 500;
    margin-top: 1rem;
    padding: 0.75rem 1rem;
    background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
    border-radius: 0.5rem;
    border: 1px solid #e3e6f0;
}

/* Length Menu Styling */
.dataTables_wrapper .dataTables_length {
    margin-bottom: 1rem;
}

.dataTables_wrapper .dataTables_length select {
    border: 1px solid #e3e6f0;
    border-radius: 0.5rem;
    padding: 0.5rem 0.75rem;
    background: white;
    color: #5a5c69;
    font-weight: 500;
}

.dataTables_wrapper .dataTables_length select:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 0.375rem 0.5rem;
        font-size: 0.875rem;
        margin: 0 1px;
    }
    
    .dataTables_wrapper .dataTables_info {
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
    }
}
</style>
@endif
