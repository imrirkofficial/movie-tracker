@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white fw-bold py-3">
                <h5 class="mb-0">Edit Movie/Series: {{ $watchlist->name }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('watchlist.update', $watchlist->id) }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ $watchlist->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Associated Year <span class="text-danger">*</span></label>
                            <input type="number" name="associated_year" class="form-control" value="{{ $watchlist->associated_year }}" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Session/Season</label>
                            <input type="number" name="session" class="form-control" value="{{ $watchlist->session }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Genre</label>
                            <input type="text" name="genre" class="form-control" value="{{ $watchlist->genre }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Episodes</label>
                            <input type="text" name="episodes" class="form-control" value="{{ $watchlist->episodes }}">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Release Date</label>
                            <input type="text" name="release_date" class="form-control" value="{{ $watchlist->release_date }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Language</label>
                            <input type="text" name="language" class="form-control" value="{{ $watchlist->language }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">OTT Platform</label>
                            <input type="text" name="ott_platform" class="form-control" value="{{ $watchlist->ott_platform }}">
                        </div>
                    </div>
                    <div class="row mb-4 bg-light p-3 rounded">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Watch Status</label>
                            <select name="watch_status" class="form-select border-secondary">
                                <option value="Done" {{ $watchlist->watch_status == 'Done' ? 'selected' : '' }}>Done</option>
                                <option value="Watching" {{ $watchlist->watch_status == 'Watching' ? 'selected' : '' }}>Watching</option>
                                <option value="Pending" {{ $watchlist->watch_status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Your Rating</label>
                            <div class="rating-wrapper">
                                <div class="star-rating" id="starRating">
                                    @for($i = 1; $i <= 10; $i++)
                                        <span class="star {{ $i <= ($watchlist->rating ?? 0) ? 'active' : '' }}" data-value="{{ $i }}" onclick="setRating({{ $i }})">
                                            <i class="bi bi-star-fill"></i>
                                        </span>
                                    @endfor
                                </div>
                                <input type="hidden" name="rating" id="ratingInput" value="{{ $watchlist->rating ?? '' }}">
                                <small class="text-muted" id="ratingText">{{ $watchlist->rating ? 'Your rating: ' . $watchlist->rating . '/10' : 'Click to rate (1-10)' }}</small>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Watch Date</label>
                            <input type="date" name="watched_date" class="form-control" value="{{ $watchlist->watched_date }}">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Remark (Link)</label>
                        <input type="url" name="remark_link" class="form-control" value="{{ $watchlist->remark_link }}" placeholder="https://...">
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('watchlist.index') }}" class="btn btn-secondary w-50 py-2 fw-bold">Cancel</a>
                        <button type="submit" class="btn btn-primary w-50 py-2 fw-bold">Update Movie/Series</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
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
