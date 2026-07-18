@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-dark text-white fw-bold py-3">
                <h5 class="mb-0"><i class="bi bi-upload me-2"></i>Import Movies/Series from CSV</h5>
            </div>
            <div class="card-body p-4">
                
                <div class="alert alert-info">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <strong>Important:</strong> Duplicate entries (same name + year) will be automatically skipped.
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-secondary">CSV Template Format:</h6>
                    <div class="bg-light p-3 rounded border small">
                        <code>Name,Session,Genre,Episodes,Release Date,Language,OTT Platform,Watch Status,Remark Link,Year,Rating</code>
                    </div>
                </div>

                <div class="mb-4">
                    <a href="{{ route('watchlist.template') }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-download me-1"></i> Download Sample CSV Template
                    </a>
                </div>

                <hr class="my-4">

                <form action="{{ route('watchlist.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Select CSV File <span class="text-danger">*</span></label>
                        <input type="file" name="csv_file" class="form-control @error('csv_file') is-invalid @enderror" accept=".csv,.txt" required>
                        @error('csv_file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted mt-2 d-block">Maximum file size: 10MB</small>
                    </div>

                    <div class="bg-light p-3 rounded mb-4">
                        <h6 class="fw-bold mb-3">Column Guidelines:</h6>
                        <ul class="small mb-0">
                            <li><strong>Name</strong> (required) - Movie or series name</li>
                            <li><strong>Session</strong> (optional) - Season number (1, 2, 3...)</li>
                            <li><strong>Genre</strong> (optional) - e.g., Action, Drama</li>
                            <li><strong>Episodes</strong> (optional) - e.g., 01-08 or 12</li>
                            <li><strong>Release Date</strong> (optional) - e.g., 2023-02-10</li>
                            <li><strong>Language</strong> (optional) - e.g., en, hi, ko</li>
                            <li><strong>OTT Platform</strong> (optional) - Netflix, Amazon Prime, Disney+</li>
                            <li><strong>Watch Status</strong> (optional) - Done, Watching, Pending</li>
                            <li><strong>Remark Link</strong> (optional) - IMDB or trailer URL</li>
                            <li><strong>Year</strong> (required) - Associated year (e.g., 2026)</li>
                            <li><strong>Rating</strong> (optional) - 1 to 10</li>
                        </ul>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('watchlist.index') }}" class="btn btn-secondary w-50 py-2 fw-bold">Cancel</a>
                        <button type="submit" class="btn btn-success w-50 py-2 fw-bold">
                            <i class="bi bi-upload me-1"></i> Import CSV
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
