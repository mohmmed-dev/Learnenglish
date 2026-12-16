<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class playlist_info extends Model
{
    protected $fillable = [
        'lesson_id',
        'name',
        'lang',
        'slug',
        'description',
    ];

    public function playlist()
    {
        return $this->belongsTo(Playlist::class);
    }
}
