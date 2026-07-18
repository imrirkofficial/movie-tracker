<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WatchList;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function stats()
    {
        $watchlists = WatchList::all();

        $totalItems = $watchlists->count();
        $done = $watchlists->where('watch_status', 'Done')->count();
        $watching = $watchlists->where('watch_status', 'Watching')->count();
        $pending = $watchlists->where('watch_status', 'Pending')->count();

        $ratedItems = $watchlists->whereNotNull('rating')->where('rating', '>', 0);
        $averageRating = $ratedItems->count() > 0 ? round($ratedItems->avg('rating'), 1) : 0;

        $years = WatchList::select('associated_year')
            ->distinct()
            ->orderBy('associated_year', 'desc')
            ->pluck('associated_year');

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $totalItems,
                'done' => $done,
                'watching' => $watching,
                'pending' => $pending,
                'average_rating' => $averageRating,
                'rated_count' => $ratedItems->count(),
                'years' => $years,
                'completion_rate' => $totalItems > 0 ? round(($done / $totalItems) * 100, 1) : 0,
            ],
        ]);
    }

    public function topRated($limit = 10)
    {
        $topRated = WatchList::whereNotNull('rating')
            ->where('rating', '>', 0)
            ->orderBy('rating', 'desc')
            ->limit($limit)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $topRated,
            'count' => $topRated->count(),
        ]);
    }

    public function ottStats()
    {
        $watchlists = WatchList::all();

        $ottData = $watchlists->pluck('ott_platform')
            ->filter()
            ->countBy()
            ->sortDesc();

        $formattedData = [];
        foreach ($ottData as $ott => $count) {
            $formattedData[] = [
                'platform' => $ott,
                'count' => $count,
                'percentage' => round(($count / $watchlists->count()) * 100, 1),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $formattedData,
            'total' => $watchlists->count(),
        ]);
    }

    public function monthlyStats()
    {
        $watchlists = WatchList::whereNotNull('watched_date')
            ->selectRaw('strftime("%Y-%m", watched_date) as month, COUNT(*) as count')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(12)
            ->get();

        $monthlyData = [];
        foreach ($watchlists as $stat) {
            $monthlyData[] = [
                'month' => $stat->month,
                'count' => $stat->count,
                'label' => Carbon::createFromFormat('Y-m', $stat->month)->format('M Y'),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => array_reverse($monthlyData),
            'count' => $watchlists->count(),
        ]);
    }

    public function genreStats()
    {
        $watchlists = WatchList::all();

        $genreData = $watchlists->pluck('genre')
            ->filter()
            ->flatMap(function ($genres) {
                return array_map('trim', explode(',', $genres));
            })
            ->countBy()
            ->sortDesc()
            ->take(10);

        $formattedData = [];
        foreach ($genreData as $genre => $count) {
            $formattedData[] = [
                'genre' => $genre,
                'count' => $count,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $formattedData,
        ]);
    }

    public function languageStats()
    {
        $watchlists = WatchList::all();

        $languageData = $watchlists->pluck('language')
            ->filter()
            ->countBy()
            ->sortDesc();

        $formattedData = [];
        foreach ($languageData as $lang => $count) {
            $formattedData[] = [
                'language' => strtoupper($lang),
                'count' => $count,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $formattedData,
        ]);
    }
}
