@extends('layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    @if(isset($years) && $years->count() > 0)
    <ul class="nav nav-tabs border-0 m-0">
        @foreach($years as $year)
            <li class="nav-item">
                <a class="nav-link {{ $selectedYear == $year ? 'active fw-bold bg-dark text-white border-dark rounded-top' : 'text-secondary' }}" 
                   href="{{ route('watchlist.index', ['year' => $year]) }}">
                    {{ $year }}
                </a>
            </li>
        @endforeach
    </ul>
    @endif

    <div class="d-flex gap-2">
        <a href="{{ route('watchlist.import.show') }}" class="btn btn-warning btn-sm fw-bold">
            <i class="bi bi-upload"></i> Import
        </a>
        <div class="dropdown">
            <button class="btn btn-success btn-sm fw-bold dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-download"></i> Export
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('watchlist.export', ['year' => $selectedYear]) }}">
                    <i class="bi bi-filetype-csv me-2"></i> CSV
                </a></li>
                <li><a class="dropdown-item" href="{{ route('watchlist.pdf', ['year' => $selectedYear]) }}">
                    <i class="bi bi-file-earmark-pdf me-2"></i> PDF
                </a></li>
            </ul>
        </div>
        <div class="dropdown">
            <button class="btn btn-info btn-sm fw-bold dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-share"></i> Share
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#" onclick="shareToTwitter()">
                    <i class="bi bi-twitter text-primary me-2"></i> Twitter
                </a></li>
                <li><a class="dropdown-item" href="#" onclick="shareToFacebook()">
                    <i class="bi bi-facebook text-primary me-2"></i> Facebook
                </a></li>
                <li><a class="dropdown-item" href="#" onclick="shareToWhatsApp()">
                    <i class="bi bi-whatsapp text-success me-2"></i> WhatsApp
                </a></li>
                <li><a class="dropdown-item" href="#" onclick="shareToTelegram()">
                    <i class="bi bi-telegram text-info me-2"></i> Telegram
                </a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#" onclick="copyShareLink()">
                    <i class="bi bi-link me-2"></i> Copy Link
                </a></li>
            </ul>
        </div>
        <button onclick="window.print()" class="btn btn-primary btn-sm fw-bold">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3 mt-4 no-print">
    <h4 class="mb-0 fw-bold">
        My Watchlist <span class="badge bg-primary ms-1">{{ $selectedYear }}</span>
        @if($filterCounts['filtered'] < $filterCounts['total'])
            <span class="badge bg-info ms-1">{{ $filterCounts['filtered'] }} of {{ $filterCounts['total'] }}</span>
        @endif
    </h4>
    <div>
        @auth
            <a href="{{ route('watchlist.create') }}" class="btn btn-danger btn-sm fw-bold shadow-sm me-2">Full Form</a>
            <button class="btn btn-danger btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#quickAddModal">
                <i class="bi bi-plus-lg"></i> Quick Add
            </button>
        @endauth
    </div>
</div>

<form method="GET" action="{{ route('watchlist.index') }}" id="filterForm">
    <input type="hidden" name="year" value="{{ $selectedYear }}">
    
    <div class="card shadow-sm border-0 bg-white mb-4 no-print">
        <div class="card-body p-3">
            <div class="row g-3 align-items-end">
                <div class="col-12">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search text-muted"></i>
                        </span>
                        <input type="text" id="searchInput" name="search" class="form-control border-start-0 border-secondary" 
                               placeholder="Search by movie/series name..." 
                               value="{{ request('search') }}"
                               onkeyup="handleSearch(event)">
                        <button type="button" class="btn btn-outline-secondary" onclick="clearFilters()" title="Clear all filters">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                    <div class="form-text">Press Enter to search, Esc to clear</div>
                </div>
                
                <div class="col-md-2 col-6">
                    <label class="form-label small fw-semibold">OTT Platform</label>
                    <select name="ott" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All OTT</option>
                        @foreach($uniqueOtts as $ott)
                            <option value="{{ $ott }}" {{ request('ott') == $ott ? 'selected' : '' }}>{{ $ott }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2 col-6">
                    <label class="form-label small fw-semibold">Status</label>
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Status</option>
                        <option value="Done" {{ request('status') == 'Done' ? 'selected' : '' }}>Done</option>
                        <option value="Watching" {{ request('status') == 'Watching' ? 'selected' : '' }}>Watching</option>
                        <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                
                <div class="col-md-2 col-6">
                    <label class="form-label small fw-semibold">Genre</label>
                    <select name="genre" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Genres</option>
                        @foreach($uniqueGenres as $genre)
                            <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>{{ $genre }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2 col-6">
                    <label class="form-label small fw-semibold">Language</label>
                    <select name="language" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">All Languages</option>
                        @foreach($uniqueLanguages as $lang)
                            <option value="{{ $lang }}" {{ request('language') == $lang ? 'selected' : '' }}>{{ strtoupper($lang) }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2 col-6">
                    <label class="form-label small fw-semibold">Rating Range</label>
                    <div class="input-group input-group-sm">
                        <select name="min_rating" class="form-select" onchange="this.form.submit()">
                            <option value="">Min</option>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ request('min_rating') == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                        <span class="input-group-text">-</span>
                        <select name="max_rating" class="form-select" onchange="this.form.submit()">
                            <option value="">Max</option>
                            @for($i = 1; $i <= 10; $i++)
                                <option value="{{ $i }}" {{ request('max_rating') == $i ? 'selected' : '' }}>{{ $i }}</option>
                            @endfor
                        </select>
                    </div>
                </div>
                
                <div class="col-md-2 col-6">
                    <label class="form-label small fw-semibold">Sort By</label>
                    <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name (A-Z)</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name (Z-A)</option>
                        <option value="rating_high" {{ request('sort') == 'rating_high' ? 'selected' : '' }}>Rating (High)</option>
                        <option value="rating_low" {{ request('sort') == 'rating_low' ? 'selected' : '' }}>Rating (Low)</option>
                    </select>
                </div>
            </div>
            
            @if(request()->hasAny(['search', 'ott', 'status', 'genre', 'language', 'min_rating', 'max_rating']))
            <div class="mt-2">
                <span class="text-muted small">Active filters: </span>
                @if(request('search'))
                    <span class="badge bg-primary me-1">Search: "{{ request('search') }}"</span>
                @endif
                @if(request('ott'))
                    <span class="badge bg-success me-1">OTT: {{ request('ott') }}</span>
                @endif
                @if(request('status'))
                    <span class="badge bg-info me-1">Status: {{ request('status') }}</span>
                @endif
                @if(request('genre'))
                    <span class="badge bg-warning text-dark me-1">Genre: {{ request('genre') }}</span>
                @endif
                @if(request('language'))
                    <span class="badge bg-secondary me-1">Lang: {{ strtoupper(request('language')) }}</span>
                @endif
                @if(request('min_rating') || request('max_rating'))
                    <span class="badge bg-danger me-1">Rating: {{ request('min_rating') ?: '1' }} - {{ request('max_rating') ?: '10' }}</span>
                @endif
            </div>
            @endif
        </div>
    </div>
</form>

<div class="card shadow-sm mb-5 border-0">
    <div class="card-body p-0 border rounded print-border-0">
        <div class="table-responsive">
            <table class="table table-hover text-center mb-0 align-middle table-bordered-print">
                <thead class="table-info print-bg-light">
                    <tr>
                        <th>S. No.</th>
                        <th>Name</th>
                        <th>Session</th>
                        <th>Genre</th>
                        <th>Episode</th>
                        <th>Release</th>
                        <th>Language</th>
                        <th>OTT</th>
                        <th>Watched</th>
                        <th>Rating</th>
                        <th class="no-print">Remark</th>
                        @auth <th class="no-print">Action</th> @endauth
                    </tr>
                </thead>
                <tbody>
                    @forelse($watchlists as $key => $item)
                    <tr class="filter-item">
                        <td>{{ $watchlists->firstItem() + $key }}</td>
                        <td class="fw-bold text-start">{{ $item->name }}</td>
                        <td>{{ $item->session }}</td>
                        <td>{{ $item->genre }}</td>
                        <td>{{ $item->episodes }}</td>
                        <td>{{ $item->release_date }}</td>
                        <td>{{ strtoupper($item->language ?? '-') }}</td>
                        <td><span class="badge bg-secondary text-dark-print">{{ $item->ott_platform ?? '-' }}</span></td>
                        <td>
                            <span class="badge bg-{{ $item->watch_status == 'Done' ? 'success' : ($item->watch_status == 'Watching' ? 'primary' : 'warning') }} text-dark-print border-print">
                                {{ $item->watch_status }}
                            </span>
                        </td>
                        <td>
                            @if($item->rating)
                                <span class="badge bg-warning text-dark">
                                    <i class="bi bi-star-fill me-1"></i>{{ $item->rating }}/10
                                </span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td class="no-print">
                            @if($item->remark_link)
                                <a href="{{ $item->remark_link }}" target="_blank" class="btn btn-sm btn-outline-primary">Link</a>
                            @else
                                -
                            @endif
                        </td>
                        
                        @auth
                        <td class="no-print">
                            <div class="d-flex justify-content-center gap-1">
                                <a href="{{ route('watchlist.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                <form action="{{ route('watchlist.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Del</button>
                                </form>
                            </div>
                        </td>
                        @endauth
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ Auth::check() ? 12 : 11 }}" class="text-center text-muted py-5">
                            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                            <p class="mt-2 mb-0">No records found. Try adjusting your filters.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($watchlists->hasPages())
        <div class="d-flex justify-content-between align-items-center p-3 no-print">
            <div class="text-muted small">
                Showing {{ $watchlists->firstItem() ?? 0 }} to {{ $watchlists->lastItem() ?? 0 }} of {{ $watchlists->total() }} entries
            </div>
            <div>
                {{ $watchlists->appends(request()->except('page'))->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

@auth
<div class="modal fade" id="quickAddModal" tabindex="-1" aria-labelledby="quickAddModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="quickAddModalLabel"><i class="bi bi-lightning-fill me-2"></i>Quick Add Movie/Series</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('watchlist.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" placeholder="Enter movie or series name" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Year <span class="text-danger">*</span></label>
                            <input type="number" name="associated_year" class="form-control" value="{{ date('Y') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="watch_status" class="form-select">
                                <option value="Done">Done</option>
                                <option value="Watching" selected>Watching</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">OTT Platform</label>
                            <input type="text" name="ott_platform" class="form-control" placeholder="Netflix, Prime...">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Genre</label>
                            <input type="text" name="genre" class="form-control" placeholder="Action, Drama...">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rating (1-10)</label>
                        <div class="d-flex gap-1">
                            @for($i = 1; $i <= 10; $i++)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="rating" id="qr{{ $i }}" value="{{ $i }}">
                                    <label class="form-check-label" for="qr{{ $i }}">{{ $i }}</label>
                                </div>
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="bi bi-plus-lg me-1"></i>Add Now</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth

<style>
    @media print {
        body { background-color: #fff !important; margin: 0; padding: 0; }
        .container { width: 100% !important; max-width: 100% !important; padding: 0 !important; margin: 0 !important; }
        .table-responsive { overflow-x: visible !important; display: block !important; width: 100% !important; }
        table { width: 100% !important; table-layout: auto !important; }
        .table-bordered-print td, .table-bordered-print th { border: 1px solid #dee2e6 !important; white-space: normal !important; padding: 6px !important; font-size: 10pt !important; }
        .print-bg-light { background-color: #f8f9fa !important; -webkit-print-color-adjust: exact; color-adjust: exact; }
        .text-dark-print { color: #000 !important; background-color: transparent !important; border: 1px solid #666; }
        .print-border-0 { border: none !important; }
        .card { border: none !important; }
        .card-body { padding: 0 !important; }
        @page { size: landscape; margin: 10mm; }
    }
    
    .pagination { margin: 0 !important; }
    .pagination .page-link { padding: 0.25rem 0.5rem; font-size: 0.875rem; }
    
    #quickAddModal .form-check-input { cursor: pointer; }
    #quickAddModal .form-check-input:checked { background-color: #dc3545; border-color: #dc3545; }
    
    .form-label.small { font-size: 0.75rem; color: var(--text-secondary); }
</style>
@endsection

@section('scripts')
<script>
    let searchTimeout;
    
    function handleSearch(event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            document.getElementById('filterForm').submit();
        } else if (event.key === 'Escape') {
            clearFilters();
        }
    }
    
    function clearFilters() {
        window.location.href = "{{ route('watchlist.index', ['year' => $selectedYear]) }}";
    }
    
    document.addEventListener('keydown', function(e) {
        if (e.key === '/' && !['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement.tagName)) {
            e.preventDefault();
            document.getElementById('searchInput').focus();
        }
    });

    // Social Sharing Functions
    async function shareToTwitter() {
        const response = await fetch(`/api/share/social?platform=twitter&year={{ $selectedYear }}`);
        const data = await response.json();
        if (data.success) {
            window.open(data.url, '_blank', 'width=600,height=400');
        }
    }

    async function shareToFacebook() {
        const response = await fetch(`/api/share/social?platform=facebook&year={{ $selectedYear }}`);
        const data = await response.json();
        if (data.success) {
            window.open(data.url, '_blank', 'width=600,height=400');
        }
    }

    async function shareToWhatsApp() {
        const response = await fetch(`/api/share/list?year={{ $selectedYear }}`);
        const data = await response.json();
        if (data.success) {
            const encodedText = encodeURIComponent(data.data.text);
            window.open(`https://wa.me/?text=${encodedText}`, '_blank');
        }
    }

    async function shareToTelegram() {
        const response = await fetch(`/api/share/social?platform=telegram&year={{ $selectedYear }}`);
        const data = await response.json();
        if (data.success) {
            window.open(data.url, '_blank', 'width=600,height=400');
        }
    }

    async function copyShareLink() {
        const response = await fetch(`/api/share/list?year={{ $selectedYear }}`);
        const data = await response.json();
        if (data.success) {
            navigator.clipboard.writeText(data.data.text).then(() => {
                alert('Watchlist copied to clipboard!');
            });
        }
    }
</script>
@endsection
