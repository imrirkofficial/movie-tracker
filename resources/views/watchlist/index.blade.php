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

    <div>
        <a href="{{ route('watchlist.export', ['year' => $selectedYear]) }}" class="btn btn-success btn-sm fw-bold me-2">
            <i class="bi bi-filetype-csv"></i> Download CSV
        </a>
        <button onclick="window.print()" class="btn btn-primary btn-sm fw-bold">
            <i class="bi bi-printer"></i> Print / PDF
        </button>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mb-3 mt-3 no-print">
    <h4 class="mb-0 fw-bold text-dark">My Watchlist ({{ $selectedYear }})</h4>
    <div>
        <button class="btn btn-outline-dark btn-sm me-1 fw-bold" onclick="toggleView('grid')" id="btnGrid">Grid View</button>
        <button class="btn btn-outline-secondary btn-sm me-3 fw-bold" onclick="toggleView('list')" id="btnList">List View</button>
        
        @auth
            <a href="{{ route('watchlist.create') }}" class="btn btn-danger btn-sm fw-bold">+ Add New</a>
        @endauth
    </div>
</div>

@php
    $uniqueOtts = collect($watchlists)->pluck('ott_platform')->filter()->unique();
    $uniqueStatuses = collect($watchlists)->pluck('watch_status')->filter()->unique();
@endphp

<div class="card shadow-sm border-0 bg-white mb-4 no-print">
    <div class="card-body p-3">
        <div class="row g-3">
            <div class="col-md-6">
                <input type="text" id="searchInput" class="form-control border-secondary" placeholder="🔍 Live search by Movie or Series name..." onkeyup="filterData()">
            </div>
            <div class="col-md-3">
                <select id="ottFilter" class="form-select border-secondary" onchange="filterData()">
                    <option value="">All OTT Platforms</option>
                    @foreach($uniqueOtts as $ott)
                        <option value="{{ strtolower($ott) }}">{{ $ott }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select id="statusFilter" class="form-select border-secondary" onchange="filterData()">
                    <option value="">All Statuses</option>
                    @foreach($uniqueStatuses as $status)
                        <option value="{{ strtolower($status) }}">{{ $status }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
</div>

<div id="gridView" class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4 mb-5 no-print">
    @forelse($watchlists as $item)
    <div class="col filter-item" 
         data-title="{{ strtolower($item->name ?? '') }}" 
         data-ott="{{ strtolower($item->ott_platform ?? '') }}" 
         data-status="{{ strtolower($item->watch_status ?? '') }}">
        <div class="card h-100 bg-dark text-white border-0 shadow-sm position-relative rounded-3 overflow-hidden movie-card" style="transition: transform 0.3s ease;">
            
            @if($item->poster_path)
                <img src="{{ $item->poster_path }}" class="card-img-top" alt="{{ $item->name }}" style="height: 320px; object-fit: cover;">
            @else
                <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center" style="height: 320px;">
                    <span class="text-white-50">No Poster</span>
                </div>
            @endif

            <div class="position-absolute top-0 end-0 p-2">
                <span class="badge bg-{{ $item->watch_status == 'Done' ? 'success' : ($item->watch_status == 'Watching' ? 'primary' : 'warning') }} shadow">
                    {{ $item->watch_status }}
                </span>
            </div>
            
            @if($item->ott_platform)
            <div class="position-absolute top-0 start-0 p-2">
                <span class="badge bg-danger shadow">{{ $item->ott_platform }}</span>
            </div>
            @endif

            <div class="card-body p-3 d-flex flex-column justify-content-end" style="background: linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.6) 50%, transparent 100%); position: absolute; bottom: 0; width: 100%; height: 100%;">
                <h6 class="card-title fw-bold text-truncate mb-1" title="{{ $item->name }}">{{ $item->name }}</h6>
                <p class="card-text small text-white-50 mb-3">
                    {{ $item->release_date ? date('Y', strtotime($item->release_date)) : $item->associated_year }} 
                    @if($item->genre) • <span class="text-truncate d-inline-block" style="max-width: 90px; vertical-align: bottom;">{{ $item->genre }}</span> @endif
                </p>

                @auth
                <div class="d-flex gap-2 mt-auto opacity-75 hover-opacity-100 transition-opacity">
                    <a href="{{ route('watchlist.edit', $item->id) }}" class="btn btn-sm btn-outline-light w-50" style="font-size: 0.75rem;">Edit</a>
                    <form action="{{ route('watchlist.destroy', $item->id) }}" method="POST" class="w-50" onsubmit="return confirm('Are you sure you want to delete this?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100" style="font-size: 0.75rem;">Del</button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 w-100">
        <div class="alert alert-light text-center py-5 shadow-sm border-0" role="alert">
            <h5 class="text-muted mb-3">No movies or series found for this year.</h5>
            @auth
                <a href="{{ route('watchlist.create') }}" class="btn btn-danger px-4 py-2">Start Tracking Now</a>
            @endauth
        </div>
    </div>
    @endforelse
</div>

<div id="listView" class="card shadow-sm d-none mb-5 border-0">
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
                        <th class="no-print">Remark</th>
                        @auth <th class="no-print">Action</th> @endauth
                    </tr>
                </thead>
                <tbody>
                    @forelse($watchlists as $key => $item)
                    <tr class="filter-item" 
                        data-title="{{ strtolower($item->name ?? '') }}" 
                        data-ott="{{ strtolower($item->ott_platform ?? '') }}" 
                        data-status="{{ strtolower($item->watch_status ?? '') }}">
                        
                        <td>{{ $key + 1 }}</td>
                        <td class="fw-bold text-start">{{ $item->name }}</td>
                        <td>{{ $item->session }}</td>
                        <td>{{ $item->genre }}</td>
                        <td>{{ $item->episodes }}</td>
                        <td>{{ $item->release_date }}</td>
                        <td>{{ $item->language }}</td>
                        <td><span class="badge bg-secondary text-dark-print">{{ $item->ott_platform }}</span></td>
                        <td>
                            <span class="badge bg-{{ $item->watch_status == 'Done' ? 'success' : ($item->watch_status == 'Watching' ? 'primary' : 'warning') }} text-dark-print border-print">
                                {{ $item->watch_status }}
                            </span>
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
                                <form action="{{ route('watchlist.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this?');">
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
                        <td colspan="{{ Auth::check() ? 11 : 10 }}" class="text-center text-muted py-4">No records found for this year.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .movie-card:hover { transform: scale(1.05); z-index: 10; cursor: pointer; }
    .hover-opacity-100 { opacity: 1 !important; }

    /* Print Specific Styling */
    @media print {
        body { background-color: #fff !important; margin: 0; padding: 0; }
        
        /* কন্টেইনার যেন পুরো পেজ জুড়ে থাকে তার জন্য */
        .container {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        #listView { display: block !important; }
        #gridView { display: none !important; }
        
        .table-responsive {
            overflow-x: visible !important;
            display: block !important;
            width: 100% !important;
        }
        
        table {
            width: 100% !important;
            table-layout: auto !important;
        }
        
        .table-bordered-print td, .table-bordered-print th { 
            border: 1px solid #dee2e6 !important; 
            white-space: normal !important;
            padding: 8px !important;
            font-size: 12pt !important;
        }
        
        .print-bg-light { 
            background-color: #f8f9fa !important; 
            -webkit-print-color-adjust: exact; 
            color-adjust: exact;
        }
        
        .text-dark-print { 
            color: #000 !important; 
            background-color: transparent !important; 
            border: 1px solid #666; 
        }
        
        .print-border-0 { border: none !important; }
        .card { border: none !important; }
        .card-body { padding: 0 !important; }
        
        @page { size: landscape; margin: 10mm; }
    }
</style>
@endsection

@section('scripts')
<script>
    function filterData() {
        let searchValue = document.getElementById('searchInput').value.toLowerCase();
        let ottValue = document.getElementById('ottFilter').value.toLowerCase();
        let statusValue = document.getElementById('statusFilter').value.toLowerCase();
        let items = document.querySelectorAll('.filter-item');

        items.forEach(item => {
            let title = item.getAttribute('data-title');
            let ott = item.getAttribute('data-ott');
            let dataStatus = item.getAttribute('data-status');

            let matchesSearch = title.includes(searchValue);
            let matchesOtt = (ottValue === "" || ott.includes(ottValue));
            let matchesStatus = (statusValue === "" || dataStatus === statusValue);

            item.style.display = (matchesSearch && matchesOtt && matchesStatus) ? "" : "none";
        });
    }

    function toggleView(viewType) {
        let grid = document.getElementById('gridView');
        let list = document.getElementById('listView');
        let btnGrid = document.getElementById('btnGrid');
        let btnList = document.getElementById('btnList');

        if (viewType === 'list') {
            grid.classList.add('d-none');
            list.classList.remove('d-none');
            btnList.classList.replace('btn-outline-secondary', 'btn-outline-dark');
            btnGrid.classList.replace('btn-outline-dark', 'btn-outline-secondary');
        } else {
            list.classList.add('d-none');
            grid.classList.remove('d-none');
            btnGrid.classList.replace('btn-outline-secondary', 'btn-outline-dark');
            btnList.classList.replace('btn-outline-dark', 'btn-outline-secondary');
        }
    }
</script>
@endsection