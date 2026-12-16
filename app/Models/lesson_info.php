<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class lesson_info extends Model
{
    protected $fillable = [
        'lesson_id',
        'name',
        'lang',
        'slug',
        'description',
    ];

    public function lesson()
    {
        return $this->belongsTo(Lesson::class);
    }
}
