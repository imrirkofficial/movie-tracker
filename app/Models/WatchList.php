<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WatchList extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'poster_path', 'session', 'genre', 'episodes', 'release_date',
        'language', 'ott_platform', 'watch_status', 'remark_link', 'associated_year',
        'rating', 'import_notes', 'watched_date', 'sort_order', 'notes',
    ];

    protected $casts = [
        'watched_date' => 'date',
        'sort_order' => 'integer',
        'rating' => 'integer',
    ];
}
