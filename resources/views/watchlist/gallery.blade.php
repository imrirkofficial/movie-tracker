@extends('layout')

@section('content')
<style>
    .gallery-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .view-toggle {
        display: flex;
        gap: 0.5rem;
    }

    .view-toggle .btn {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        transition: all 0.3s;
    }

    .view-toggle .btn.active {
        background: var(--nav-bg);
        color: #fff;
        border-color: var(--nav-bg);
    }

    .poster-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1.5rem;
    }

    .poster-card {
        background: var(--card-bg);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
    }

    .poster-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
    }

    .poster-image {
        width: 100%;
        height: 270px;
        object-fit: cover;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .poster-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .poster-image .placeholder {
        font-size: 4rem;
        color: rgba(255, 255, 255, 0.5);
    }

    .poster-info {
        padding: 1rem;
    }

    .poster-title {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .poster-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.75rem;
        color: var(--text-secondary);
    }

    .poster-rating {
        background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
        color: #000;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        font-weight: 600;
    }

    .poster-status {
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        font-size: 0.7rem;
        font-weight: 600;
    }

    .poster-status.done {
        background: rgba(25, 135, 84, 0.2);
        color: #198754;
    }

    .poster-status.watching {
        background: rgba(13, 110, 253, 0.2);
        color: #0dcaf0;
    }

    .poster-status.pending {
        background: rgba(255, 193, 7, 0.2);
        color: #ffc107;
    }

    .poster-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.8);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
    }

    .poster-card:hover .poster-overlay {
        opacity: 1;
    }

    .poster-overlay .btn {
        margin: 0.25rem;
    }

    .ott-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        background: rgba(0, 0, 0, 0.7);
        color: #fff;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.65rem;
        font-weight: 600;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--text-secondary);
    }

    .empty-state i {
        font-size: 5rem;
        opacity: 0.3;
        margin-bottom: 1rem;
    }

    .year-tabs {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .year-tab {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        background: var(--bg-secondary);
        border: 1px solid var(--border-color);
        color: var(--text-primary);
        text-decoration: none;
        transition: all 0.3s;
        font-weight: 500;
    }

    .year-tab:hover {
        background: var(--nav-bg);
        color: #fff;
        border-color: var(--nav-bg);
    }

    .year-tab.active {
        background: var(--nav-bg);
        color: #fff;
        border-color: var(--nav-bg);
    }

    @media (max-width: 576px) {
        .poster-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        .poster-image {
            height: 200px;
        }
    }
</style>

<div class="gallery-header no-print">
    <div class="year-tabs">
        @foreach($years as $year)
            <a href="{{ route('watchlist.gallery', ['year' => $year]) }}" 
               class="year-tab {{ $selectedYear == $year ? 'active' : '' }}">
                {{ $year }}
            </a>
        @endforeach
    </div>

    <div class="view-toggle">
        <a href="{{ route('watchlist.index', ['year' => $selectedYear]) }}" class="btn btn-outline-secondary">
            <i class="bi bi-list"></i> List View
        </a>
        <span class="btn btn-secondary">
            <i class="bi bi-grid-3x3-gap"></i> Gallery View
        </span>
    </div>
</div>

<h4 class="mb-4 fw-bold">
    Gallery <span class="badge bg-primary">{{ $watchlists->count() }}</span>
</h4>

@if($watchlists->count() > 0)
    <div class="poster-grid" id="sortable-list">
        @foreach($watchlists as $item)
        <div class="poster-card" data-id="{{ $item->id }}">
            <div class="poster-image">
                @if($item->poster_path)
                    <img src="{{ $item->poster_path }}" alt="{{ $item->name }}" loading="lazy">
                @else
                    <i class="bi bi-film placeholder"></i>
                @endif
                <span class="ott-badge">{{ $item->ott_platform ?? 'N/A' }}</span>
            </div>

            <div class="poster-info">
                <h6 class="poster-title">{{ $item->name }}</h6>
                <div class="poster-meta">
                    <span class="poster-status {{ strtolower($item->watch_status ?? 'pending') }}">
                        {{ $item->watch_status ?? 'Pending' }}
                    </span>
                    @if($item->rating)
                        <span class="poster-rating">
                            <i class="bi bi-star-fill"></i> {{ $item->rating }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="poster-overlay">
                <a href="{{ route('watchlist.edit', $item->id) }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('watchlist.destroy', $item->id) }}" method="POST" class="d-inline" 
                      onsubmit="return confirm('Delete this?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <i class="bi bi-film"></i>
        <h5>No movies found for {{ $selectedYear }}</h5>
        <p>Add some movies to see them in the gallery!</p>
        <a href="{{ route('watchlist.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Add Movie
        </a>
    </div>
@endif
@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/sortable.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const list = document.getElementById('sortable-list');
        
        if (list) {
            new Sortable(list, {
                animation: 300,
                ghostClass: 'sortable-ghost',
                chosenClass: 'sortable-chosen',
                handle: '.poster-card',
                onEnd: function(evt) {
                    const ids = Array.from(list.children).map(item => item.dataset.id);
                    
                    fetch('{{ route("watchlist.reorder") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ ids: ids })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            console.log('Order saved!');
                        }
                    });
                }
            });
        }
    });
</script>
@endsection
