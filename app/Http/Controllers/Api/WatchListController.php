<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WatchList;
use Illuminate\Http\Request;

class WatchListController extends Controller
{
    public function index(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $perPage = $request->get('per_page', 20);

        $query = WatchList::query();

        if ($year) {
            $query->where('associated_year', $year);
        }

        if ($status = $request->get('status')) {
            $query->whereRaw('LOWER(watch_status) = ?', [strtolower($status)]);
        }

        if ($ott = $request->get('ott')) {
            $query->whereRaw('LOWER(ott_platform) = ?', [strtolower($ott)]);
        }

        if ($search = $request->get('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $sortBy = $request->get('sort', 'newest');
        switch ($sortBy) {
            case 'oldest':
                $query->orderBy('id', 'asc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            default:
                $query->orderBy('id', 'desc');
        }

        $watchlists = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $watchlists->items(),
            'meta' => [
                'current_page' => $watchlists->currentPage(),
                'last_page' => $watchlists->lastPage(),
                'per_page' => $watchlists->perPage(),
                'total' => $watchlists->total(),
            ],
        ]);
    }

    public function show($id)
    {
        $watchlist = WatchList::find($id);

        if (! $watchlist) {
            return response()->json([
                'success' => false,
                'message' => 'Movie/Series not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $watchlist,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'associated_year' => 'required|numeric',
            'poster_path' => 'nullable|string',
            'session' => 'nullable|numeric',
            'genre' => 'nullable|string',
            'episodes' => 'nullable|string',
            'release_date' => 'nullable|string',
            'language' => 'nullable|string',
            'ott_platform' => 'nullable|string',
            'watch_status' => 'nullable|in:Done,Watching,Pending',
            'remark_link' => 'nullable|url',
            'rating' => 'nullable|integer|min:1|max:10',
            'watched_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $watchlist = WatchList::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Movie/Series added successfully',
            'data' => $watchlist,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $watchlist = WatchList::find($id);

        if (! $watchlist) {
            return response()->json([
                'success' => false,
                'message' => 'Movie/Series not found',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'associated_year' => 'sometimes|required|numeric',
            'poster_path' => 'nullable|string',
            'session' => 'nullable|numeric',
            'genre' => 'nullable|string',
            'episodes' => 'nullable|string',
            'release_date' => 'nullable|string',
            'language' => 'nullable|string',
            'ott_platform' => 'nullable|string',
            'watch_status' => 'nullable|in:Done,Watching,Pending',
            'remark_link' => 'nullable|url',
            'rating' => 'nullable|integer|min:1|max:10',
            'watched_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $watchlist->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Movie/Series updated successfully',
            'data' => $watchlist,
        ]);
    }

    public function destroy($id)
    {
        $watchlist = WatchList::find($id);

        if (! $watchlist) {
            return response()->json([
                'success' => false,
                'message' => 'Movie/Series not found',
            ], 404);
        }

        $watchlist->delete();

        return response()->json([
            'success' => true,
            'message' => 'Movie/Series deleted successfully',
        ]);
    }

    public function byYear($year)
    {
        $watchlists = WatchList::where('associated_year', $year)
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $watchlists,
            'year' => $year,
            'count' => $watchlists->count(),
        ]);
    }

    public function byStatus($status)
    {
        $watchlists = WatchList::whereRaw('LOWER(watch_status) = ?', [strtolower($status)])
            ->orderBy('id', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $watchlists,
            'status' => $status,
            'count' => $watchlists->count(),
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');

        if (strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Search query must be at least 2 characters',
            ], 400);
        }

        $results = WatchList::where('name', 'like', "%{$query}%")
            ->orWhere('genre', 'like', "%{$query}%")
            ->orWhere('ott_platform', 'like', "%{$query}%")
            ->limit(20)
            ->get();

        return response()->json([
            'success' => true,
            'query' => $query,
            'data' => $results,
            'count' => $results->count(),
        ]);
    }

    public function exportCsv(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $watchlists = WatchList::where('associated_year', $year)->get();

        $csv = "Name,Session,Genre,Episodes,Release Date,Language,OTT Platform,Watch Status,Rating,Year\n";

        foreach ($watchlists as $item) {
            $csv .= "\"{$item->name}\",{$item->session},\"{$item->genre}\",\"{$item->episodes}\",\"{$item->release_date}\",\"{$item->language}\",\"{$item->ott_platform}\",\"{$item->watch_status}\",{$item->rating},{$item->associated_year}\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', "attachment; filename=Movie_Tracker_{$year}.csv");
    }

    public function exportJson(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $watchlists = WatchList::where('associated_year', $year)->get();

        return response()->json([
            'success' => true,
            'exported_at' => now()->toIso8601String(),
            'year' => $year,
            'count' => $watchlists->count(),
            'data' => $watchlists,
        ]);
    }

    public function shareList(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $watchlists = WatchList::where('associated_year', $year)
            ->where('watch_status', 'Done')
            ->orderBy('rating', 'desc')
            ->limit(20)
            ->get();

        $text = "🎬 My Movie Watchlist {$year}\n\n";

        foreach ($watchlists as $index => $movie) {
            $rating = $movie->rating ? " ⭐{$movie->rating}/10" : '';
            $ott = $movie->ott_platform ? " ({$movie->ott_platform})" : '';
            $text .= ($index + 1).". {$movie->name}{$ott}{$rating}\n";
        }

        $text .= "\n📊 Tracked with Movie Tracker";

        return response()->json([
            'success' => true,
            'data' => [
                'text' => $text,
                'movie_count' => $watchlists->count(),
                'year' => $year,
            ],
        ]);
    }

    public function shareToSocial(Request $request)
    {
        $request->validate([
            'platform' => 'required|in:twitter,facebook,whatsapp,telegram',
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
            'facebook' => 'https://www.facebook.com/sharer/sharer.php?u='.urlencode(config('app.url')),
            'whatsapp' => "https://wa.me/?text={$encodedText}",
            'telegram' => 'https://t.me/share/url?url='.urlencode(config('app.url'))."&text={$encodedText}",
        ];

        return response()->json([
            'success' => true,
            'url' => $urls[$platform] ?? $urls['twitter'],
        ]);
    }
}
