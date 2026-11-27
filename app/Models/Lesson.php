<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Lesson extends Model
{
    protected $fillable = [
        'category_id',
        'playlist_id',
        'title',
        'slug',
        'description',
        'image_url',
        'youtube_url',
        'audio_url',
        'file_url',
        'body',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'body' => 'array',
            'is_public' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function playlist(): BelongsTo
    {
        return $this->belongsTo(Playlist::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'lesson_tags');
    }

    /**
     * Get the full URL for the lesson audio file (supports local storage and S3).
     */
    public function getAudioFileUrlAttribute(): ?string
    {
        if (empty($this->audio_url)) {
            return null;
        }

        if (str_starts_with($this->audio_url, 'http://') || str_starts_with($this->audio_url, 'https://')) {
            return $this->audio_url;
        }

        return Storage::url($this->audio_url);
    }

    /**
     * Get the full URL for the lesson text/transcript file (supports local storage and S3).
     */
    public function getFileUrlFullAttribute(): ?string
    {
        if (empty($this->file_url)) {
            return null;
        }

        if (str_starts_with($this->file_url, 'http://') || str_starts_with($this->file_url, 'https://')) {
            return $this->file_url;
        }
        return Storage::url($this->file_url);
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(Mark::class);
    }
}
