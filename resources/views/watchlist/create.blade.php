@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-dark text-white fw-bold py-3">
                <h5 class="mb-0">Add New Movie/Series</h5>
            </div>
            <div class="card-body p-4">
                
                <div class="bg-light p-3 rounded border mb-4">
                    <label class="form-label text-danger fw-bold">Search TMDB to Auto Fill Data & Poster</label>
                    <div class="input-group">
                        <input type="text" id="tmdb_search_input" class="form-control" placeholder="Enter Movie or Series name (e.g., Farzi)...">
                        <button type="button" class="btn btn-warning fw-bold" onclick="fetchTmdbData()">Search & Auto Fill</button>
                    </div>
                    <small class="text-muted mt-2 d-block" id="tmdb_status"></small>
                </div>
                
                <hr class="mb-4">

                <form action="{{ route('watchlist.store') }}" method="POST">
                    @csrf
                    
                    <input type="hidden" name="poster_path" id="poster_path">

                    <div class="text-center mb-4">
                        <img id="poster_preview" class="d-none rounded shadow-sm" style="max-height: 250px; object-fit: cover;" alt="Poster Preview">
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Associated Year <span class="text-danger">*</span></label>
                            <input type="number" name="associated_year" class="form-control" value="{{ date('Y') }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Session/Season</label>
                            <input type="number" name="session" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Genre</label>
                            <input type="text" name="genre" id="genre" class="form-control" placeholder="Crime, Drama...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Episodes</label>
                            <input type="text" name="episodes" class="form-control" placeholder="01-08">
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Release Date</label>
                            <input type="text" name="release_date" id="release_date" class="form-control" placeholder="2023-02-10">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Language</label>
                            <input type="text" name="language" id="language" class="form-control" placeholder="hi, ta, en...">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">OTT Platform</label>
                            <input type="text" name="ott_platform" class="form-control" placeholder="Netflix, Amazon Prime...">
                        </div>
                    </div>

                    <div class="row mb-4 bg-light p-3 rounded">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Watch Status</label>
                            <select name="watch_status" class="form-select border-secondary">
                                <option value="Done">Done</option>
                                <option value="Watching">Watching</option>
                                <option value="Pending">Pending</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Your Rating</label>
                            <div class="rating-wrapper">
                                <div class="star-rating" id="starRating">
                                    @for($i = 1; $i <= 10; $i++)
                                        <span class="star {{ $i <= (old('rating', 0)) ? 'active' : '' }}" data-value="{{ $i }}" onclick="setRating({{ $i }})">
                                            <i class="bi bi-star-fill"></i>
                                        </span>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', '') }}">
                                <small class="text-muted" id="ratingText">Click to rate (1-10)</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Watch Date</label>
                            <input type="date" name="watched_date" class="form-control" value="{{ old('watched_date') }}">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Remark (Link)</label>
                        <input type="url" name="remark_link" class="form-control" placeholder="https://...">
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('watchlist.index') }}" class="btn btn-secondary w-50 py-2 fw-bold">Cancel</a>
                        <button type="submit" class="btn btn-success w-50 py-2 fw-bold">Save Movie/Series</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function fetchTmdbData() {
        let query = document.getElementById('tmdb_search_input').value;
        let statusText = document.getElementById('tmdb_status');
        
        if(!query) {
            statusText.innerText = 'Please enter a name to search!';
            statusText.className = 'text-danger mt-1 fw-bold';
            return;
        }

        statusText.innerText = 'Searching TMDB Database...';
        statusText.className = 'text-info mt-1 fw-bold';

        fetch(`/tmdb-search?query=${query}`)
            .then(response => response.json())
            .then(data => {
                if(data.results && data.results.length > 0) {
                    let item = data.results[0]; 
                    
                    // Text inputs auto-fill
                    document.getElementById('name').value = item.title || item.name || '';
                    document.getElementById('release_date').value = item.release_date || item.first_air_date || '';
                    document.getElementById('language').value = item.original_language || '';
                    
                    // Poster auto-fill and preview
                    if(item.poster_path) {
                        let posterUrl = 'https://image.tmdb.org/t/p/w500' + item.poster_path;
                        document.getElementById('poster_path').value = posterUrl;
                        
                        let previewImg = document.getElementById('poster_preview');
                        previewImg.src = posterUrl;
                        previewImg.classList.remove('d-none'); // Show the image
                    } else {
                        document.getElementById('poster_path').value = '';
                        document.getElementById('poster_preview').classList.add('d-none'); // Hide if no poster
                    }
                    
                    statusText.innerText = 'Data and Poster auto-filled successfully!';
                    statusText.className = 'text-success mt-1 fw-bold';
                } else {
                    statusText.innerText = 'No results found. Please try checking the spelling.';
                    statusText.className = 'text-danger mt-1 fw-bold';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                statusText.innerText = 'Something went wrong. Check your API Key or connection.';
                statusText.className = 'text-danger mt-1 fw-bold';
            });
    }

    function setRating(value) {
        document.getElementById('ratingInput').value = value;
        document.getElementById('ratingText').innerText = 'Your rating: ' + value + '/10';
        
        const stars = document.querySelectorAll('.star-rating .star');
        stars.forEach((star, index) => {
            if (index < value) {
                star.classList.add('active');
            } else {
                star.classList.remove('active');
            }
        });
    }
</script>

<style>
    .star-rating {
        display: flex;
        gap: 2px;
        cursor: pointer;
    }
    .star-rating .star {
        font-size: 1.2rem;
        color: #dee2e6;
        transition: color 0.2s;
    }
    .star-rating .star.active {
        color: #ffc107;
    }
    .star-rating .star:hover {
        color: #ffc107;
    }
    .rating-wrapper {
        padding: 8px 0;
    }
</style>
@endsection