<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Movie Tracker {{ $year }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 10pt;
            line-height: 1.4;
            color: #333;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #667eea;
        }
        
        .header h1 {
            font-size: 24pt;
            color: #1a1a2e;
            margin-bottom: 5px;
        }
        
        .header .subtitle {
            font-size: 10pt;
            color: #666;
        }
        
        .stats-row {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-value {
            font-size: 18pt;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-label {
            font-size: 8pt;
            color: #666;
            text-transform: uppercase;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        th {
            padding: 8px 5px;
            font-size: 8pt;
            font-weight: bold;
            text-align: center;
        }
        
        td {
            padding: 6px 5px;
            font-size: 8pt;
            border-bottom: 1px solid #eee;
            vertical-align: middle;
        }
        
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        tr:hover {
            background: #f0f0ff;
        }
        
        .name-cell {
            text-align: left;
            font-weight: bold;
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7pt;
            font-weight: bold;
        }
        
        .badge-done {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-watching {
            background: #cce5ff;
            color: #004085;
        }
        
        .badge-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .rating-badge {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            color: #000;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8pt;
            color: #999;
            padding-top: 10px;
            border-top: 1px solid #eee;
        }
        
        .page-break {
            page-break-after: always;
        }
        
        @page {
            margin: 10mm;
            size: landscape;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎬 Movie Tracker {{ $year }}</h1>
        <p class="subtitle">Generated on {{ $generatedAt }}</p>
    </div>
    
    <div class="stats-row">
        <div class="stat-item">
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Total</div>
        </div>
        <div class="stat-item">
            <div class="stat-value" style="color: #28a745;">{{ $stats['done'] }}</div>
            <div class="stat-label">Watched</div>
        </div>
        <div class="stat-item">
            <div class="stat-value" style="color: #17a2b8;">{{ $stats['watching'] }}</div>
            <div class="stat-label">Watching</div>
        </div>
        <div class="stat-item">
            <div class="stat-value" style="color: #ffc107;">{{ $stats['pending'] }}</div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-item">
            <div class="stat-value" style="color: #dc3545;">{{ $stats['avg_rating'] }}</div>
            <div class="stat-label">Avg Rating</div>
        </div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>OTT</th>
                <th>Status</th>
                <th>Rating</th>
                <th>Genre</th>
                <th>Language</th>
                <th>Episodes</th>
                <th>Release</th>
            </tr>
        </thead>
        <tbody>
            @foreach($watchlists as $index => $item)
            <tr>
                <td style="text-align: center; width: 30px;">{{ $index + 1 }}</td>
                <td class="name-cell">{{ $item->name }}</td>
                <td style="text-align: center;">{{ $item->ott_platform ?? '-' }}</td>
                <td style="text-align: center;">
                    @if($item->watch_status == 'Done')
                        <span class="badge badge-done">Done</span>
                    @elseif($item->watch_status == 'Watching')
                        <span class="badge badge-watching">Watching</span>
                    @else
                        <span class="badge badge-pending">Pending</span>
                    @endif
                </td>
                <td style="text-align: center;">
                    @if($item->rating)
                        <span class="rating-badge">⭐ {{ $item->rating }}/10</span>
                    @else
                        -
                    @endif
                </td>
                <td style="text-align: center;">{{ $item->genre ?? '-' }}</td>
                <td style="text-align: center;">{{ strtoupper($item->language ?? '-') }}</td>
                <td style="text-align: center;">{{ $item->episodes ?? '-' }}</td>
                <td style="text-align: center;">{{ $item->release_date ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>📊 Generated with Movie Tracker | Total {{ $watchlists->count() }} Movies/Series</p>
    </div>
</body>
</html>
