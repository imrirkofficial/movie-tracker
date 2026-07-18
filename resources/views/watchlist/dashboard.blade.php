@extends('layout')

@section('content')
<div class="row mb-4">
    <div class="col-12 text-center mb-4">
        <h2 class="fw-bold">Overall Dashboard Analytics</h2>
        <p class="text-muted">Summary of all your tracked movies and series.</p>
    </div>

    <div class="col-md-3 mb-3">
        <div class="card text-center bg-primary text-white shadow-sm border-0 h-100 py-3">
            <h3>{{ $totalItems }}</h3>
            <p class="mb-0 fw-bold">Total Added</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center bg-success text-white shadow-sm border-0 h-100 py-3">
            <h3>{{ $statusStats['Done'] ?? 0 }}</h3>
            <p class="mb-0 fw-bold">Total Watched</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center bg-info text-white shadow-sm border-0 h-100 py-3">
            <h3>{{ $statusStats['Watching'] ?? 0 }}</h3>
            <p class="mb-0 fw-bold">Currently Watching</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center bg-warning text-dark shadow-sm border-0 h-100 py-3">
            <h3>{{ $statusStats['Pending'] ?? 0 }}</h3>
            <p class="mb-0 fw-bold">Pending List</p>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4 mb-3">
        <div class="card text-center bg-gradient text-white shadow-sm border-0 h-100 py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <h3><i class="bi bi-star-fill text-warning"></i> {{ $averageRating }}</h3>
            <p class="mb-0 fw-bold">Average Rating</p>
            <small class="opacity-75">Out of 10</small>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center bg-gradient text-white shadow-sm border-0 h-100 py-3" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <h3>{{ collect($ratingDistribution)->sum() }}</h3>
            <p class="mb-0 fw-bold">Rated Movies</p>
            <small class="opacity-75">With 1-10 rating</small>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card text-center bg-gradient text-white shadow-sm border-0 h-100 py-3" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <h3>{{ collect($ratingDistribution)->max() }}</h3>
            <p class="mb-0 fw-bold">Highest Rated</p>
            <small class="opacity-75">
                @php
                    $maxRating = array_search(collect($ratingDistribution)->max(), $ratingDistribution);
                @endphp
                {{ $maxRating ? $maxRating . '/10 (' . collect($ratingDistribution)->max() . ' movies)' : 'No ratings yet' }}
            </small>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-header bg-white fw-bold border-0 pt-3 text-center">Watch Status Overview</div>
            <div class="card-body d-flex justify-content-center">
                <canvas id="statusChart" style="max-height: 280px;"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-7 mb-4">
        <div class="card shadow-sm h-100 border-0">
            <div class="card-header bg-white fw-bold border-0 pt-3 text-center">OTT Platforms Breakdown</div>
            <div class="card-body">
                <canvas id="ottChart" style="max-height: 280px;"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold border-0 pt-3 text-center">Rating Distribution (1-10 Scale)</div>
            <div class="card-body">
                <canvas id="ratingChart" style="max-height: 200px;"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Done', 'Watching', 'Pending'],
            datasets: [{
                data: [
                    {{ $statusStats['Done'] ?? 0 }}, 
                    {{ $statusStats['Watching'] ?? 0 }}, 
                    {{ $statusStats['Pending'] ?? 0 }}
                ],
                backgroundColor: ['#198754', '#0dcaf0', '#ffc107'],
                borderWidth: 0,
                hoverOffset: 4
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    const ottCtx = document.getElementById('ottChart').getContext('2d');
    const ottLabels = {!! json_encode(array_keys($ottData->toArray())) !!};
    const ottValues = {!! json_encode(array_values($ottData->toArray())) !!};

    new Chart(ottCtx, {
        type: 'bar',
        data: {
            labels: ottLabels,
            datasets: [{
                label: 'Total Watched',
                data: ottValues,
                backgroundColor: '#dc3545', 
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } },
            plugins: { legend: { display: false } }
        }
    });

    const ratingCtx = document.getElementById('ratingChart').getContext('2d');
    const ratingLabels = {!! json_encode(array_keys($ratingDistribution)) !!};
    const ratingValues = {!! json_encode(array_values($ratingDistribution)) !!};

    new Chart(ratingCtx, {
        type: 'bar',
        data: {
            labels: ratingLabels,
            datasets: [{
                label: 'Movies per Rating',
                data: ratingValues,
                backgroundColor: function(context) {
                    const index = context.dataIndex;
                    const value = context.dataset.data[index];
                    if (value === Math.max(...ratingValues)) return '#ffc107';
                    return '#6c757d';
                },
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } }, x: { grid: { display: false } } },
            plugins: { 
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' movies';
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
