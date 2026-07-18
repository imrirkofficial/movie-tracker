<?php

namespace App\Http\Controllers;

use App\Models\WatchList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class WatchListController extends Controller
{
    public function backup()
    {
        $result = Artisan::call('app:backup-database', ['--keep' => 10]);
        $output = Artisan::output();

        if ($result === 0) {
            return back()->with('success', 'Backup created successfully!');
        }

        return back()->with('error', 'Backup failed: '.$output);
    }

    public function listBackups()
    {
        $backupDir = storage_path('app/backups');

        if (! File::exists($backupDir)) {
            $backups = collect();
        } else {
            $files = File::files($backupDir);
            $backups = collect($files)
                ->filter(fn ($file) => str_contains($file->getFilename(), 'movie_tracker_backup_'))
                ->map(fn ($file) => [
                    'filename' => $file->getFilename(),
                    'size' => $this->formatBytes($file->getSize()),
                    'modified' => date('Y-m-d H:i:s', $file->getMTime()),
                ])
                ->sortByDesc(fn ($item) => $item['modified'])
                ->values();
        }

        return view('watchlist.backup', compact('backups'));
    }

    public function downloadBackup($filename)
    {
        $backupDir = storage_path('app/backups');
        $filepath = "{$backupDir}/{$filename}";

        if (! File::exists($filepath)) {
            return back()->with('error', 'Backup file not found!');
        }

        return response()->download($filepath);
    }

    public function deleteBackup($filename)
    {
        $backupDir = storage_path('app/backups');
        $filepath = "{$backupDir}/{$filename}";

        if (! File::exists($filepath)) {
            return back()->with('error', 'Backup file not found!');
        }

        File::delete($filepath);

        return back()->with('success', 'Backup deleted successfully!');
    }

    protected function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2).' '.$units[$i];
    }

    public function index(Request $request)
    {
        $years = WatchList::select('associated_year')->distinct()->orderBy('associated_year', 'desc')->pluck('associated_year');
        $selectedYear = $request->get('year', $years->first() ?? date('Y'));

        $query = WatchList::where('associated_year', $selectedYear);

        $search = $request->get('search');
        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $ottFilter = $request->get('ott');
        if ($ottFilter) {
            $query->whereRaw('LOWER(ott_platform) = ?', [strtolower($ottFilter)]);
        }

        $statusFilter = $request->get('status');
        if ($statusFilter) {
            $query->whereRaw('LOWER(watch_status) = ?', [strtolower($statusFilter)]);
        }

        $genreFilter = $request->get('genre');
        if ($genreFilter) {
            $query->where('genre', 'like', "%{$genreFilter}%");
        }

        $languageFilter = $request->get('language');
        if ($languageFilter) {
            $query->whereRaw('LOWER(language) = ?', [strtolower($languageFilter)]);
        }

        $minRating = $request->get('min_rating');
        if ($minRating) {
            $query->where('rating', '>=', $minRating);
        }

        $maxRating = $request->get('max_rating');
        if ($maxRating) {
            $query->where('rating', '<=', $maxRating);
        }

        $sortBy = $request->get('sort', 'newest');
        switch ($sortBy) {
            case 'oldest':
                $query->orderBy('id', 'asc');
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'rating_high':
                $query->orderByRaw('COALESCE(rating, 0) DESC');
                break;
            case 'rating_low':
                $query->orderByRaw('COALESCE(rating, 0) ASC');
                break;
            default:
                $query->orderBy('id', 'desc');
        }

        $watchlists = $query->paginate(20)->withQueryString();

        $uniqueOtts = WatchList::where('associated_year', $selectedYear)
            ->whereNotNull('ott_platform')
            ->select('ott_platform')
            ->distinct()
            ->orderBy('ott_platform')
            ->pluck('ott_platform');

        $uniqueGenres = WatchList::where('associated_year', $selectedYear)
            ->whereNotNull('genre')
            ->select('genre')
            ->distinct()
            ->orderBy('genre')
            ->pluck('genre');

        $uniqueLanguages = WatchList::where('associated_year', $selectedYear)
            ->whereNotNull('language')
            ->select('language')
            ->distinct()
            ->orderBy('language')
            ->pluck('language');

        $filterCounts = [
            'total' => WatchList::where('associated_year', $selectedYear)->count(),
            'filtered' => $watchlists->total(),
        ];

        return view('watchlist.index', compact(
            'watchlists', 'years', 'selectedYear', 'uniqueOtts', 'uniqueGenres', 'uniqueLanguages', 'filterCounts'
        ));
    }

    public function dashboard()
    {
        $watchlists = WatchList::all();

        $totalItems = $watchlists->count();

        $statusStats = [
            'Done' => $watchlists->where('watch_status', 'Done')->count(),
            'Watching' => $watchlists->where('watch_status', 'Watching')->count(),
            'Pending' => $watchlists->where('watch_status', 'Pending')->count(),
        ];

        $ottData = collect($watchlists)->pluck('ott_platform')->filter()->countBy();

        $ratedItems = $watchlists->whereNotNull('rating')->where('rating', '>', 0);
        $averageRating = $ratedItems->count() > 0 ? round($ratedItems->avg('rating'), 1) : 0;

        $ratingDistribution = [];
        for ($i = 1; $i <= 10; $i++) {
            $ratingDistribution[$i] = $watchlists->where('rating', $i)->count();
        }

        return view('watchlist.dashboard', compact('totalItems', 'statusStats', 'ottData', 'averageRating', 'ratingDistribution'));
    }

    public function gallery(Request $request)
    {
        $years = WatchList::select('associated_year')->distinct()->orderBy('associated_year', 'desc')->pluck('associated_year');
        $selectedYear = $request->get('year', $years->first() ?? date('Y'));

        $watchlists = WatchList::where('associated_year', $selectedYear)
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'desc')
            ->get();

        return view('watchlist.gallery', compact('watchlists', 'years', 'selectedYear'));
    }

    public function topRated()
    {
        $topRated = WatchList::whereNotNull('rating')
            ->where('rating', '>', 0)
            ->orderBy('rating', 'desc')
            ->limit(10)
            ->get();

        return view('watchlist.top-rated', compact('topRated'));
    }

    public function watchHistory()
    {
        $history = WatchList::whereNotNull('watched_date')
            ->whereNotNull('rating')
            ->where('rating', '>', 0)
            ->orderBy('watched_date', 'desc')
            ->limit(20)
            ->get();

        $monthlyStats = WatchList::whereNotNull('watched_date')
            ->selectRaw('strftime("%Y-%m", watched_date) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        return view('watchlist.watch-history', compact('history', 'monthlyStats'));
    }

    public function reorder(Request $request)
    {
        $ids = $request->input('ids', []);

        foreach ($ids as $index => $id) {
            WatchList::where('id', $id)->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }

    public function exportCsv(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $watchlists = WatchList::where('associated_year', $year)->orderBy('id', 'desc')->get();

        $fileName = 'Movie_Tracker_'.$year.'.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['S. No.', 'Name', 'Session', 'Genre', 'Episodes', 'Release Date', 'Language', 'OTT Platform', 'Watch Status', 'Rating', 'Remark Link', 'Year'];

        $callback = function () use ($watchlists, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($watchlists as $key => $item) {
                fputcsv($file, [
                    $key + 1,
                    $item->name,
                    $item->session,
                    $item->genre,
                    $item->episodes,
                    $item->release_date,
                    $item->language,
                    $item->ott_platform,
                    $item->watch_status,
                    $item->rating ?? '',
                    $item->remark_link,
                    $item->associated_year,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function showImport()
    {
        return view('watchlist.import');
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:10240',
        ]);

        $file = $request->file('csv_file');
        $handle = fopen($file->getPathname(), 'r');

        $headers = fgetcsv($handle);
        if (! $headers) {
            fclose($handle);

            return back()->with('error', 'Invalid CSV file.');
        }

        $headers = array_map('trim', $headers);
        $headers = array_map('strtolower', $headers);

        $columnMap = [
            'name' => 'name',
            'session' => 'session',
            'season' => 'session',
            'genre' => 'genre',
            'episodes' => 'episodes',
            'episode' => 'episodes',
            'release date' => 'release_date',
            'releasedate' => 'release_date',
            'language' => 'language',
            'ott platform' => 'ott_platform',
            'ottplatform' => 'ott_platform',
            'ott' => 'ott_platform',
            'watch status' => 'watch_status',
            'watchstatus' => 'watch_status',
            'status' => 'watch_status',
            'remark link' => 'remark_link',
            'remarklink' => 'remark_link',
            'link' => 'remark_link',
            'year' => 'associated_year',
            'associated_year' => 'associated_year',
            'rating' => 'rating',
        ];

        $skipped = 0;
        $imported = 0;
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 2) {
                continue;
            }

            $data = [];
            foreach ($headers as $index => $header) {
                if (isset($columnMap[$header]) && isset($row[$index])) {
                    $data[$columnMap[$header]] = trim($row[$index]);
                }
            }

            if (empty($data['name']) || empty($data['associated_year'])) {
                $skipped++;

                continue;
            }

            $exists = WatchList::where('name', $data['name'])
                ->where('associated_year', $data['associated_year'])
                ->exists();

            if ($exists) {
                $skipped++;

                continue;
            }

            if (isset($data['rating']) && ! is_numeric($data['rating'])) {
                unset($data['rating']);
            }

            if (isset($data['rating']) && ($data['rating'] < 1 || $data['rating'] > 10)) {
                unset($data['rating']);
            }

            try {
                WatchList::create($data);
                $imported++;
            } catch (\Exception $e) {
                $errors[] = 'Failed to import: '.($data['name'] ?? 'Unknown');
            }
        }

        fclose($handle);

        $message = "Import completed! Added: $imported, Skipped (duplicates): $skipped";
        if (count($errors) > 0) {
            $message .= ', Errors: '.count($errors);
        }

        return redirect()->route('watchlist.index')->with('success', $message);
    }

    public function create()
    {
        return view('watchlist.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'associated_year' => 'required|numeric',
            'rating' => 'nullable|integer|min:1|max:10',
        ]);

        WatchList::create($request->all());

        return redirect()->route('watchlist.index')->with('success', 'Series/Movie added successfully!');
    }

    public function edit($id)
    {
        $watchlist = WatchList::findOrFail($id);

        return view('watchlist.edit', compact('watchlist'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'associated_year' => 'required|numeric',
            'rating' => 'nullable|integer|min:1|max:10',
        ]);

        $watchlist = WatchList::findOrFail($id);
        $watchlist->update($request->all());

        return redirect()->route('watchlist.index', ['year' => $watchlist->associated_year])->with('success', 'Series/Movie updated successfully!');
    }

    public function destroy($id)
    {
        $watchlist = WatchList::findOrFail($id);
        $year = $watchlist->associated_year;
        $watchlist->delete();

        return redirect()->route('watchlist.index', ['year' => $year])->with('success', 'Data deleted successfully!');
    }

    public function searchTmdb(Request $request)
    {
        $query = $request->input('query');
        $apiKey = env('TMDB_API_KEY');

        $response = Http::get('https://api.themoviedb.org/3/search/multi', [
            'api_key' => $apiKey,
            'query' => $query,
            'language' => 'en-US',
            'page' => 1,
        ]);

        return response()->json($response->json());
    }

    public function downloadTemplate()
    {
        $fileName = 'Movie_Tracker_Template.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$fileName",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = ['Name', 'Session', 'Genre', 'Episodes', 'Release Date', 'Language', 'OTT Platform', 'Watch Status', 'Remark Link', 'Year', 'Rating'];
        $sampleData = [
            ['Stranger Things', '1', 'Sci-Fi, Horror', '01-08', '2016-07-15', 'en', 'Netflix', 'Done', 'https://imdb.com/title/tt1234567', '2024', '9'],
            ['Squid Game', '1', 'Thriller, Drama', '01-09', '2021-09-17', 'ko', 'Netflix', 'Done', '', '2024', '8'],
            ['Farzi', '1', 'Crime, Drama', '01-08', '2023-02-10', 'hi', 'Amazon Prime', 'Watching', '', '2024', '7'],
        ];

        $callback = function () use ($columns, $sampleData) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($sampleData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $watchlists = WatchList::where('associated_year', $year)->get();

        $stats = [
            'total' => $watchlists->count(),
            'done' => $watchlists->where('watch_status', 'Done')->count(),
            'watching' => $watchlists->where('watch_status', 'Watching')->count(),
            'pending' => $watchlists->where('watch_status', 'Pending')->count(),
        ];

        $ratedItems = $watchlists->whereNotNull('rating')->where('rating', '>', 0);
        $stats['avg_rating'] = $ratedItems->count() > 0 ? round($ratedItems->avg('rating'), 1) : 'N/A';

        $pdf = \PDF::loadView('watchlist.pdf', [
            'watchlists' => $watchlists,
            'year' => $year,
            'stats' => $stats,
            'generatedAt' => now()->format('Y-m-d H:i:s'),
        ]);

        $pdf->setPaper('A4', 'landscape');

        return $pdf->download("Movie_Tracker_{$year}.pdf");
    }

    public function shareList(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $watchlists = WatchList::where('associated_year', $year)
            ->where('watch_status', 'Done')
            ->orderBy('rating', 'desc')
            ->limit(20)
            ->get();

        if ($watchlists->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No movies to share',
            ], 400);
        }

        $shareText = "🎬 My Movie Watchlist {$year}\n\n";

        foreach ($watchlists as $index => $movie) {
            $rating = $movie->rating ? " ⭐{$movie->rating}/10" : '';
            $ott = $movie->ott_platform ? " ({$movie->ott_platform})" : '';
            $shareText .= ($index + 1).". {$movie->name}{$ott}{$rating}\n";
        }

        $shareText .= "\n📊 Tracked with Movie Tracker";

        return response()->json([
            'success' => true,
            'data' => [
                'text' => $shareText,
                'movie_count' => $watchlists->count(),
                'year' => $year,
            ],
        ]);
    }

    public function shareToSocial(Request $request)
    {
        $request->validate([
            'platform' => 'required|in:twitter,facebook,whatsapp,telegram',
            'year' => 'nullable',
        ]);

        $year = $request->get('year', date('Y'));
        $platform = $request->get('platform');

        $watchlists = WatchList::where('associated_year', $year)
            ->where('watch_status', 'Done')
            ->orderBy('rating', 'desc')
            ->limit(10)
            ->get();

        $text = "🎬 My {$year} Watchlist:\n\n";
        foreach ($watchlists as $i => $m) {
            $text .= ($i + 1).". {$m->name}";
            if ($m->rating) {
                $text .= " ⭐{$m->rating}";
            }
            $text .= "\n";
        }
        $text .= "\n#MovieTracker";

        $encodedText = urlencode($text);

        $urls = [
            'twitter' => "https://twitter.com/intent/tweet?text={$encodedText}",
            'facebook' => 'https://www.facebook.com/sharer/sharer.php?u='.urlencode(route('watchlist.index', ['year' => $year])),
            'whatsapp' => "https://wa.me/?text={$encodedText}",
            'telegram' => 'https://t.me/share/url?url='.urlencode(route('watchlist.index', ['year' => $year]))."&text={$encodedText}",
        ];

        return response()->json([
            'success' => true,
            'url' => $urls[$platform] ?? $urls['twitter'],
        ]);
    }
}
