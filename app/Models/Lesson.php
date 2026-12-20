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
        'has_transcript',
        'error_transcript',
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
            'has_transcript' => 'boolean',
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
     * Get normalized transcript lines for the frontend player.
     * Prefers transcripts table (compressed s/e/t), falls back to legacy body (start/end/text).
     *
     * @return array<int, array{index: int, start: string, end: string, text: string}>
     */
    public function transcriptLines(): array
    {
        $segments = [];

        $transcript = $this->relationLoaded('transcript') ? $this->transcript : $this->transcript()->first();
        if ($transcript && is_array($transcript->content) && $transcript->content !== []) {
            $segments = $transcript->content;
        } elseif (! empty($this->body)) {
            $segments = $this->body;
        }

        $lines = [];
        foreach (array_values($segments) as $i => $row) {
            if (! is_array($row)) {
                continue;
            }

            $text = trim((string) ($row['text'] ?? $row['t'] ?? ''));
            if ($text === '') {
                continue;
            }

            $start = $row['start'] ?? $row['s'] ?? 0;
            $end = $row['end'] ?? $row['e'] ?? 0;

            $lines[] = [
                'index' => (int) ($row['index'] ?? ($i + 1)),
                'start' => $this->formatTranscriptTime($start),
                'end' => $this->formatTranscriptTime($end),
                'text' => $text,
            ];
        }

        return $lines;
    }

    protected function formatTranscriptTime(mixed $value): string
    {
        if (is_string($value)) {
            $value = trim($value);
            if ($value === '') {
                return '0:00.000';
            }
            // Already formatted.
            if (str_contains($value, ':')) {
                return $value;
            }

            $value = (float) $value;
        }

        $seconds = max(0.0, (float) $value);
        $hours = (int) floor($seconds / 3600);
        $minutes = (int) floor(($seconds % 3600) / 60);
        $secs = $seconds - ($hours * 3600) - ($minutes * 60);

        if ($hours > 0) {
            return sprintf('%d:%02d:%06.3f', $hours, $minutes, $secs);
        }

        return sprintf('%02d:%06.3f', $minutes, $secs);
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

    public function transcript()
    {
        return $this->hasOne(Transcript::class);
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
