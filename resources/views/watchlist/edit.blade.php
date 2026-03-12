@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Edit Movie/Series: {{ $watchlist->name }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('watchlist.update', $watchlist->id) }}" method="POST">
                    @csrf
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ $watchlist->name }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Associated Year <span class="text-danger">*</span></label>
                            <input type="number" name="associated_year" class="form-control" value="{{ $watchlist->associated_year }}" required>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Session/Season</label>
                            <input type="number" name="session" class="form-control" value="{{ $watchlist->session }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Genre</label>
                            <input type="text" name="genre" class="form-control" value="{{ $watchlist->genre }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Episodes</label>
                            <input type="text" name="episodes" class="form-control" value="{{ $watchlist->episodes }}">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Release Date</label>
                            <input type="text" name="release_date" class="form-control" value="{{ $watchlist->release_date }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Language</label>
                            <input type="text" name="language" class="form-control" value="{{ $watchlist->language }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">OTT Platform</label>
                            <input type="text" name="ott_platform" class="form-control" value="{{ $watchlist->ott_platform }}">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Watch Status</label>
                            <select name="watch_status" class="form-select">
                                <option value="Done" {{ $watchlist->watch_status == 'Done' ? 'selected' : '' }}>Done</option>
                                <option value="Watching" {{ $watchlist->watch_status == 'Watching' ? 'selected' : '' }}>Watching</option>
                                <option value="Pending" {{ $watchlist->watch_status == 'Pending' ? 'selected' : '' }}>Pending</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Remark (Link)</label>
                            <input type="url" name="remark_link" class="form-control" value="{{ $watchlist->remark_link }}">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 mt-3">Update Data</button>
                    <a href="{{ route('watchlist.index') }}" class="btn btn-secondary w-100 mt-2">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection