<?php

namespace App\Http\Controllers;

use App\Models\WatchList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WatchListController extends Controller
{
    // মূল লিস্ট এবং গ্রিড ভিউয়ের জন্য
    public function index(Request $request)
    {
        $years = WatchList::select('associated_year')->distinct()->orderBy('associated_year', 'desc')->pluck('associated_year');
        $selectedYear = $request->get('year', $years->first() ?? date('Y'));

        $watchlists = WatchList::where('associated_year', $selectedYear)->orderBy('id', 'desc')->get();

        return view('watchlist.index', compact('watchlists', 'years', 'selectedYear'));
    }

    // ডেডিকেটেড ড্যাশবোর্ডের জন্য
    public function dashboard()
    {
        $watchlists = WatchList::all(); // ড্যাশবোর্ডে সব ডাটার সামারি দেখাবো
        
        $totalItems = $watchlists->count();
        
        $statusStats = [
            'Done' => $watchlists->where('watch_status', 'Done')->count(),
            'Watching' => $watchlists->where('watch_status', 'Watching')->count(),
            'Pending' => $watchlists->where('watch_status', 'Pending')->count(),
        ];

        $ottData = collect($watchlists)->pluck('ott_platform')->filter()->countBy();

        return view('watchlist.dashboard', compact('totalItems', 'statusStats', 'ottData'));
    }

    // CSV ডাউনলোডের জন্য
    public function exportCsv(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $watchlists = WatchList::where('associated_year', $year)->orderBy('id', 'desc')->get();

        $fileName = 'Movie_Tracker_' . $year . '.csv';
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['S. No.', 'Name', 'Session', 'Genre', 'Episodes', 'Release Date', 'Language', 'OTT Platform', 'Watch Status', 'Remark Link', 'Year'];

        $callback = function() use($watchlists, $columns) {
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
                    $item->remark_link,
                    $item->associated_year
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function create()
    {
        return view('watchlist.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'associated_year' => 'required|numeric'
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
            'associated_year' => 'required|numeric'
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

        $response = Http::get("https://api.themoviedb.org/3/search/multi", [
            'api_key' => $apiKey,
            'query' => $query,
            'language' => 'en-US',
            'page' => 1,
        ]);

        return response()->json($response->json());
    }
}