<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Movie & TV Series Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --bg-primary: #f8f9fa;
            --bg-secondary: #ffffff;
            --text-primary: #212529;
            --text-secondary: #6c757d;
            --border-color: #dee2e6;
            --card-bg: #ffffff;
            --table-bg: #ffffff;
            --table-header-bg: #d1ecf1;
            --nav-bg: #212529;
            --input-bg: #ffffff;
            --input-border: #ced4da;
            --shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        [data-theme="dark"] {
            --bg-primary: #121212;
            --bg-secondary: #1e1e1e;
            --text-primary: #e0e0e0;
            --text-secondary: #a0a0a0;
            --border-color: #404040;
            --card-bg: #1e1e1e;
            --table-bg: #252525;
            --table-header-bg: #2d2d2d;
            --nav-bg: #0d0d0d;
            --input-bg: #2d2d2d;
            --input-border: #505050;
            --shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.5);
        }

        body {
            background-color: var(--bg-primary) !important;
            color: var(--text-primary) !important;
            transition: background-color 0.3s, color 0.3s;
        }

        .container {
            color: var(--text-primary);
        }

        h1, h2, h3, h4, h5, h6, p, span, div, label, td, th {
            color: var(--text-primary) !important;
        }

        .text-white {
            color: #fff !important;
        }

        [data-theme="light"] .text-white {
            color: #fff !important;
        }

        [data-theme="dark"] .text-white {
            color: #fff !important;
        }

        .card {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color) !important;
            box-shadow: var(--shadow);
            color: var(--text-primary);
            transition: background-color 0.3s, border-color 0.3s, color 0.3s;
        }

        .card-header {
            background-color: var(--bg-secondary) !important;
            border-color: var(--border-color) !important;
            color: var(--text-primary) !important;
        }

        .card-body {
            background-color: var(--card-bg) !important;
            color: var(--text-primary) !important;
        }

        .table {
            color: var(--text-primary) !important;
            background-color: var(--table-bg) !important;
        }

        .table td, .table th {
            color: var(--text-primary) !important;
            border-color: var(--border-color) !important;
            background-color: transparent !important;
        }

        .table-info {
            background-color: var(--table-header-bg) !important;
            color: var(--text-primary) !important;
        }

        .table-hover > tbody > tr:hover > td {
            background-color: var(--bg-secondary) !important;
        }

        .navbar {
            background-color: var(--nav-bg) !important;
            transition: background-color 0.3s;
        }

        .navbar, .navbar *, .nav-link, .navbar-brand, .theme-toggle, .nav-item span {
            color: #fff !important;
        }

        .nav-link:hover {
            color: rgba(255,255,255,0.8) !important;
        }

        .form-control, .form-select {
            background-color: var(--input-bg) !important;
            border-color: var(--input-border) !important;
            color: var(--text-primary) !important;
        }

        .form-control::placeholder {
            color: var(--text-secondary) !important;
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--input-bg) !important;
            border-color: #86b7fe !important;
            color: var(--text-primary) !important;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .input-group-text {
            background-color: var(--input-bg) !important;
            border-color: var(--input-border) !important;
            color: var(--text-secondary) !important;
        }

        .text-muted {
            color: var(--text-secondary) !important;
        }

        .text-secondary {
            color: var(--text-secondary) !important;
        }

        [data-theme="dark"] .text-muted {
            color: #a0a0a0 !important;
        }

        [data-theme="dark"] .text-secondary {
            color: #a0a0a0 !important;
        }

        .border {
            border-color: var(--border-color) !important;
        }

        .border-secondary {
            border-color: var(--input-border) !important;
        }

        .nav-tabs {
            border-color: var(--border-color);
        }

        .nav-tabs .nav-link {
            color: var(--text-secondary) !important;
            background-color: transparent;
        }

        .nav-tabs .nav-link:hover {
            color: var(--text-primary) !important;
            border-color: var(--border-color);
        }

        .nav-tabs .nav-link.active {
            background-color: var(--nav-bg) !important;
            color: #fff !important;
            border-color: var(--nav-bg) !important;
        }

        .badge {
            color: #fff !important;
        }

        .badge.bg-secondary {
            background-color: #6c757d !important;
            color: #fff !important;
        }

        [data-theme="dark"] .badge.bg-secondary {
            background-color: #495057 !important;
            color: #fff !important;
        }

        .alert {
            color: var(--text-primary) !important;
        }

        .alert-success {
            background-color: #d1e7dd !important;
            border-color: #badbcc !important;
            color: #0f5132 !important;
        }

        [data-theme="dark"] .alert-success {
            background-color: #1e3a2f !important;
            border-color: #2d4a3f !important;
            color: #75b798 !important;
        }

        .alert-danger {
            background-color: #f8d7da !important;
            border-color: #f5c2c7 !important;
            color: #842029 !important;
        }

        [data-theme="dark"] .alert-danger {
            background-color: #3d1f1f !important;
            border-color: #5a2a2a !important;
            color: #e58a8a !important;
        }

        .alert-info {
            background-color: #cff4fc !important;
            border-color: #b6effb !important;
            color: #055160 !important;
        }

        [data-theme="dark"] .alert-info {
            background-color: #132a33 !important;
            border-color: #1d3d4a !important;
            color: #7ec8e3 !important;
        }

        [data-theme="dark"] .alert-warning {
            background-color: #3d3114 !important;
            border-color: #5a4a20 !important;
            color: #c9a227 !important;
        }

        .modal-content {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color) !important;
            color: var(--text-primary);
        }

        .modal-header {
            background-color: var(--bg-secondary) !important;
            border-color: var(--border-color) !important;
            color: var(--text-primary) !important;
        }

        .modal-body {
            background-color: var(--card-bg) !important;
            color: var(--text-primary) !important;
        }

        .modal-footer {
            background-color: var(--bg-secondary) !important;
            border-color: var(--border-color) !important;
        }

        .btn-close {
            filter: none;
        }

        [data-theme="dark"] .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }

        .theme-toggle {
            cursor: pointer;
            padding: 8px 12px;
            border-radius: 8px;
            transition: all 0.3s;
            background-color: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .theme-toggle:hover {
            background-color: rgba(255,255,255,0.2);
        }

        .page-link {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color) !important;
            color: var(--text-primary) !important;
        }

        .page-link:hover {
            background-color: var(--bg-secondary) !important;
            border-color: var(--border-color) !important;
            color: var(--text-primary) !important;
        }

        .page-item.active .page-link {
            background-color: var(--nav-bg) !important;
            border-color: var(--nav-bg) !important;
            color: #fff !important;
        }

        .page-item.disabled .page-link {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color) !important;
            color: var(--text-secondary) !important;
        }

        .bg-light {
            background-color: var(--bg-secondary) !important;
        }

        .bg-white {
            background-color: var(--card-bg) !important;
        }

        [data-theme="dark"] .bg-white {
            background-color: #1e1e1e !important;
        }

        [data-theme="dark"] .input-group-text.bg-white {
            background-color: #1e1e1e !important;
        }

        .code, code {
            color: var(--text-primary) !important;
            background-color: var(--bg-secondary) !important;
            padding: 0.2rem 0.4rem;
            border-radius: 0.25rem;
        }

        .dropdown-menu {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color) !important;
        }

        .dropdown-item {
            color: var(--text-primary) !important;
        }

        .dropdown-item:hover {
            background-color: var(--bg-secondary) !important;
        }

        .input-group .btn {
            color: var(--text-primary);
        }

        .input-group .btn-outline-secondary {
            border-color: var(--input-border) !important;
            color: var(--text-secondary) !important;
        }

        .input-group .btn-outline-secondary:hover {
            background-color: var(--bg-secondary) !important;
            border-color: var(--input-border) !important;
            color: var(--text-primary) !important;
        }

        @media print {
            body { background-color: #fff !important; }
            .no-print { display: none !important; }
            .card { border: none !important; box-shadow: none !important; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark mb-4 shadow-sm no-print">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">Movie Tracker</a>
            
            @auth
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            @endauth
            
            <div class="collapse navbar-collapse" id="navbarNav">
                @auth
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('watchlist.index') }}">My List</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('watchlist.dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('watchlist.gallery') }}">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('watchlist.top-rated') }}">Top Rated</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('watchlist.history') }}">History</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('watchlist.backup') }}">Backup</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center ms-auto gap-2">
                    <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Theme">
                        <i class="bi bi-moon-fill" id="themeIcon"></i>
                        <span id="themeText" class="d-none d-md-inline ms-1"></span>
                    </button>
                    <span class="text-white me-3 fw-bold d-none d-md-inline">Hi, Admin</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm fw-bold">Logout</button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm no-print" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm no-print" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
        }

        function updateThemeIcon(theme) {
            const icon = document.getElementById('themeIcon');
            const text = document.getElementById('themeText');
            if (theme === 'dark') {
                icon.className = 'bi bi-sun-fill';
                icon.style.color = '#fff';
                text.textContent = 'Light';
                text.style.color = '#fff';
            } else {
                icon.className = 'bi bi-moon-fill';
                icon.style.color = '#fff';
                text.textContent = 'Dark';
                text.style.color = '#fff';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcon(savedTheme);
        });
    </script>
    
    @yield('scripts')
</body>
</html>
