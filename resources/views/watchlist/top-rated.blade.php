@extends('layout')

@section('content')
<style>
    .top-rated-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .top-rated-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .ranking-list {
        max-width: 700px;
        margin: 0 auto;
    }

    .ranking-item {
        display: flex;
        align-items: center;
        background: var(--card-bg);
        border-radius: 16px;
        padding: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s;
        border: 1px solid var(--border-color);
    }

    .ranking-item:hover {
        transform: translateX(10px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .rank-badge {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        font-weight: 700;
        margin-right: 1rem;
        flex-shrink: 0;
    }

    .rank-1 {
        background: linear-gradient(135deg, #ffd700 0%, #ffb300 100%);
        color: #000;
    }

    .rank-2 {
        background: linear-gradient(135deg, #c0c0c0 0%, #a0a0a0 100%);
        color: #000;
    }

    .rank-3 {
        background: linear-gradient(135deg, #cd7f32 0%, #a0522d 100%);
        color: #fff;
    }

    .rank-default {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
    }

    .poster-thumb {
        width: 60px;
        height: 80px;
        border-radius: 8px;
        object-fit: cover;
        margin-right: 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .poster-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 8px;
    }

    .poster-thumb i {
        font-size: 1.5rem;
        color: rgba(255, 255, 255, 0.5);
    }

    .movie-info {
        flex: 1;
    }

    .movie-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
    }

    .movie-meta {
        font-size: 0.8rem;
        color: var(--text-secondary);
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .movie-meta span {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .rating-display {
        text-align: center;
        margin-left: 1rem;
    }

    .rating-display .score {
        font-size: 1.5rem;
        font-weight: 700;
        color: #ffc107;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.25rem;
    }

    .rating-display .label {
        font-size: 0.7rem;
        color: var(--text-secondary);
        text-transform: uppercase;
    }

    .rating-stars {
        display: flex;
        gap: 2px;
        justify-content: center;
    }

    .rating-stars i {
        font-size: 0.75rem;
        color: #ffc107;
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

    .back-btn {
        margin-bottom: 1.5rem;
    }

    @media (max-width: 576px) {
        .ranking-item {
            flex-wrap: wrap;
        }

        .rating-display {
            margin-left: 0;
            margin-top: 1rem;
            width: 100%;
        }

        .poster-thumb {
            width: 50px;
            height: 65px;
        }
    }
</style>

<div class="back-btn no-print">
    <a href="{{ route('watchlist.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="top-rated-header">
    <h2><i class="bi bi-trophy-fill text-warning"></i> Top Rated Movies</h2>
    <p class="text-muted">Your best rated movies based on your personal ratings</p>
</div>

@if($topRated->count() > 0)
    <div class="ranking-list">
        @foreach($topRated as $index => $item)
        <div class="ranking-item">
            <div class="rank-badge @if($index == 0) rank-1 @elseif($index == 1) rank-2 @elseif($index == 2) rank-3 @else rank-default @endif">
                #{{ $index + 1 }}
            </div>

            <div class="poster-thumb">
                @if($item->poster_path)
                    <img src="{{ $item->poster_path }}" alt="{{ $item->name }}">
                @else
                    <i class="bi bi-film"></i>
                @endif
            </div>

            <div class="movie-info">
                <h5 class="movie-title">{{ $item->name }}</h5>
                <div class="movie-meta">
                    @if($item->ott_platform)
                        <span><i class="bi bi-tv"></i> {{ $item->ott_platform }}</span>
                    @endif
                    @if($item->genre)
                        <span><i class="bi bi-tag"></i> {{ $item->genre }}</span>
                    @endif
                    @if($item->language)
                        <span><i class="bi bi-globe"></i> {{ strtoupper($item->language) }}</span>
                    @endif
                    @if($item->watched_date)
                        <span><i class="bi bi-calendar"></i> {{ $item->watched_date->format('M Y') }}</span>
                    @endif
                </div>
            </div>

            <div class="rating-display">
                <div class="score">
                    <i class="bi bi-star-fill"></i> {{ $item->rating }}/10
                </div>
                <div class="rating-stars">
                    @for($i = 1; $i <= 10; $i++)
                        <i class="bi {{ $i <= $item->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <i class="bi bi-star"></i>
        <h5>No rated movies yet</h5>
        <p>Start rating your movies to see them here!</p>
        <a href="{{ route('watchlist.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Go to Watchlist
        </a>
    </div>
@endif
@endsection
