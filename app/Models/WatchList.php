<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WatchList extends Model
{
    use HasFactory;

    // ডাটাবেসের যে কলামগুলোতে আমরা ডাটা সেভ করবো
    protected $fillable = [
        'name', 'poster_path', 'session', 'genre', 'episodes', 'release_date', 
        'language', 'ott_platform', 'watch_status', 'remark_link', 'associated_year'
    ];
}