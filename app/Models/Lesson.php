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
        'time',
        'language',
        'type',
        'youtube_channel_id',
        'order',
        'level',
        'title_translations',
        'description_translations',
        'is_transliterate',
        'is_ai_work',
    ];

    protected function casts(): array
    {
        return [
            'body' => 'array',
            'is_public' => 'boolean',
            'title_translations' => 'array',
            'description_translations' => 'array',
            'is_ai_work' => 'boolean',
            'is_transliterate' => 'boolean',
        ];
    }

    public function getLocalizedTitleAttribute(): string
    {
        return $this->localizedValue($this->title, $this->title_translations ?? []);
    }

    public function getLocalizedDescriptionAttribute(): string
    {
        return $this->localizedValue((string) ($this->description ?? ''), $this->description_translations ?? []);
    }

    /**
     * @param  array<string, mixed>  $translations
     */
    protected function localizedValue(string $fallback, array $translations): string
    {
        $locale = app()->getLocale();
        if ($locale === 'en') {
            return $fallback;
        }

        $value = $translations[$locale] ?? null;

        return is_string($value) && trim($value) !== '' ? $value : $fallback;
    }

    /**
     * Ensure body is always accessed as an array even if stored as a raw JSON string on different database engines.
     */
    public function getBodyAttribute($value): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (is_string($value) && ! empty($value)) {
            $decoded = json_decode($value, true);

            return is_array($decoded) ? $decoded : [];
        }

        return [];
    }

    /**
     * Human-readable lesson duration (HH:MM:SS or MM:SS).
     */
    public function getFormattedTimeAttribute(): string
    {
        $seconds = max(0, (int) $this->time);
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%d:%02d:%02d', $hours, $minutes, $secs);
        }

        return sprintf('%d:%02d', $minutes, $secs);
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
