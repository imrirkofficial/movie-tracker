@extends('layout')

@section('content')
<style>
    .history-header {
        text-align: center;
        margin-bottom: 2rem;
    }

    .history-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .timeline {
        max-width: 800px;
        margin: 0 auto;
        position: relative;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 20px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: var(--border-color);
    }

    .timeline-item {
        position: relative;
        padding-left: 60px;
        padding-bottom: 2rem;
    }

    .timeline-date {
        position: absolute;
        left: 0;
        top: 0;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        font-weight: 600;
        text-align: center;
        line-height: 1.2;
    }

    .timeline-content {
        background: var(--card-bg);
        border-radius: 12px;
        padding: 1rem;
        border: 1px solid var(--border-color);
        transition: all 0.3s;
    }

    .timeline-content:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .timeline-title {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .timeline-rating {
        background: #ffc107;
        color: #000;
        padding: 0.2rem 0.5rem;
        border-radius: 4px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .timeline-meta {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    .timeline-meta span {
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .stats-section {
        margin-bottom: 2rem;
    }

    .stats-card {
        background: var(--card-bg);
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid var(--border-color);
    }

    .month-chart {
        display: flex;
        align-items: flex-end;
        justify-content: space-around;
        height: 200px;
        padding-top: 1rem;
    }

    .month-bar {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
    }

    .bar {
        width: 30px;
        background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        border-radius: 4px 4px 0 0;
        transition: height 0.5s ease;
        min-height: 5px;
    }

    .bar-label {
        font-size: 0.65rem;
        color: var(--text-secondary);
        margin-top: 0.5rem;
        text-transform: uppercase;
    }

    .bar-count {
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.25rem;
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

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-bottom: 2rem;
    }

    .stat-box {
        background: var(--card-bg);
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        border: 1px solid var(--border-color);
    }

    .stat-box i {
        font-size: 2rem;
        margin-bottom: 0.5rem;
    }

    .stat-box .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-primary);
    }

    .stat-box .stat-label {
        font-size: 0.8rem;
        color: var(--text-secondary);
    }

    @media (max-width: 576px) {
        .month-chart {
            height: 150px;
        }

        .bar {
            width: 20px;
        }
    }
</style>

<div class="back-btn no-print">
    <a href="{{ route('watchlist.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to List
    </a>
</div>

<div class="history-header">
    <h2><i class="bi bi-clock-history text-primary"></i> Watch History</h2>
    <p class="text-muted">Your movie watching timeline</p>
</div>

<div class="stats-grid no-print">
    <div class="stat-box">
        <i class="bi bi-calendar-check text-success"></i>
        <div class="stat-value">{{ $history->count() }}</div>
        <div class="stat-label">Movies Watched</div>
    </div>
    <div class="stat-box">
        <i class="bi bi-star-fill text-warning"></i>
        <div class="stat-value">{{ $history->avg('rating') ? number_format($history->avg('rating'), 1) : 'N/A' }}</div>
        <div class="stat-label">Avg Rating</div>
    </div>
    <div class="stat-box">
        <i class="bi bi-graph-up text-info"></i>
        <div class="stat-value">{{ $monthlyStats->count() }}</div>
        <div class="stat-label">Active Months</div>
    </div>
</div>

@if($monthlyStats->count() > 0)
<div class="stats-section no-print">
    <div class="stats-card">
        <h5 class="mb-3"><i class="bi bi-bar-chart me-1"></i> Monthly Activity</h5>
        <div class="month-chart">
            @php
                $maxCount = $monthlyStats->max('count') ?: 1;
            @endphp
            @foreach($monthlyStats->reverse() as $stat)
            <div class="month-bar">
                <div class="bar-count">{{ $stat->count }}</div>
                <div class="bar" style="height: {{ ($stat->count / $maxCount) * 150 }}px;"></div>
                <div class="bar-label">{{ \Carbon\Carbon::createFromFormat('Y-m', $stat->month)->format('M') }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@if($history->count() > 0)
    <div class="timeline">
        @foreach($history as $item)
        <div class="timeline-item">
            <div class="timeline-date">
                {{ $item->watched_date ? $item->watched_date->format('d\nM') : 'N/A' }}
            </div>
            <div class="timeline-content">
                <div class="timeline-title">
                    <span>{{ $item->name }}</span>
                    @if($item->rating)
                        <span class="timeline-rating">
                            <i class="bi bi-star-fill"></i> {{ $item->rating }}/10
                        </span>
                    @endif
                </div>
                <div class="timeline-meta">
                    @if($item->ott_platform)
                        <span><i class="bi bi-tv"></i> {{ $item->ott_platform }}</span>
                    @endif
                    @if($item->genre)
                        <span><i class="bi bi-tag"></i> {{ $item->genre }}</span>
                    @endif
                    @if($item->language)
                        <span><i class="bi bi-globe"></i> {{ strtoupper($item->language) }}</span>
                    @endif
                    @if($item->watch_status)
                        <span><i class="bi bi-check-circle"></i> {{ $item->watch_status }}</span>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div class="empty-state">
        <i class="bi bi-calendar-x"></i>
        <h5>No watch history yet</h5>
        <p>Add watched dates to your movies to track your history!</p>
        <a href="{{ route('watchlist.index') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Go to Watchlist
        </a>
    </div>
@endif
@endsection
