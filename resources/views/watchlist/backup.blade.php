@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white fw-bold py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-cloud-arrow-up me-2"></i>Backup Management</h5>
                    <a href="{{ route('watchlist.index') }}" class="btn btn-outline-light btn-sm">Back to List</a>
                </div>
            </div>
            <div class="card-body p-4">
                
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card bg-primary text-white border-0">
                            <div class="card-body text-center py-3">
                                <h3><i class="bi bi-database-fill"></i></h3>
                                <p class="mb-0 fw-bold">{{ $backups->count() }}</p>
                                <small>Total Backups</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white border-0">
                            <div class="card-body text-center py-3">
                                <h3><i class="bi bi-check-circle-fill"></i></h3>
                                <p class="mb-0 fw-bold">{{ $backups->count() > 0 ? $backups->first()['modified'] : 'N/A' }}</p>
                                <small>Latest Backup</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info text-white border-0">
                            <div class="card-body text-center py-3">
                                <h3><i class="bi bi-folder-fill"></i></h3>
                                <p class="mb-0 fw-bold">storage/app/backups</p>
                                <small>Backup Location</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <form action="{{ route('watchlist.backup.create') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success fw-bold">
                            <i class="bi bi-plus-circle me-1"></i> Create New Backup
                        </button>
                    </form>
                    <span class="text-muted ms-3 small">Auto-keeps last 10 backups</span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="40%">Backup File</th>
                                <th>Size</th>
                                <th>Created</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($backups as $backup)
                            <tr>
                                <td>
                                    <i class="bi bi-file-earmark-code text-primary me-2"></i>
                                    <code>{{ $backup['filename'] }}</code>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $backup['size'] }}</span>
                                </td>
                                <td>
                                    <i class="bi bi-clock me-1 text-muted"></i>
                                    {{ $backup['modified'] }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('watchlist.backup.download', urlencode($backup['filename'])) }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <form action="{{ route('watchlist.backup.delete', urlencode($backup['filename'])) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this backup?');">
                                        @csrf
                                        @method('POST')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                    <p class="mt-2 mb-0">No backups found. Create your first backup!</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-info mt-4">
                    <h6><i class="bi bi-info-circle me-1"></i> Backup Information:</h6>
                    <ul class="mb-0 small">
                        <li>Backups are stored as JSON files in <code>storage/app/backups/</code></li>
                        <li>Each backup contains all your watchlist data and basic user info</li>
                        <li>The system automatically keeps only the last 10 backups</li>
                        <li>To restore a backup, use: <code>php artisan app:restore-database filename.json</code></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
