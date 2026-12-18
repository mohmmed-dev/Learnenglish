<?php

namespace App\Models;

use App\Helpers\Slug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Playlist extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'time',
        'language',
        'type',
        'order',
        'level',
        'youtube_channel_id',
        'title_translations',
        'description_translations',
        'is_transliterate',
        'is_ai_work',
    ];

    protected function casts(): array
    {
        return [
            'title_translations' => 'array',
            'description_translations' => 'array',
            'is_ai_work' => 'boolean',
            'is_transliterate' => 'boolean',
        ];
    }

    public function getLocalizedNameAttribute(): string
    {
        return $this->localizedValue($this->name, $this->title_translations ?? []);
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class)->orderBy('order')->orderBy('id');
    }

    /**
     * Upsert lessons by YouTube URL without deleting existing lessons.
     *
     * @param  array<int, array<string, mixed>>  $lessons
     * @return array{created:int,updated:int,skipped:int}
     */
    public function asyncLessons(array $lessons): array
    {
        $stats = ['created' => 0, 'updated' => 0, 'skipped' => 0];

        foreach ($lessons as $index => $lessonData) {
            $youtubeUrl = $lessonData['youtube_url'] ?? null;
            $title = trim((string) ($lessonData['title'] ?? ''));

            if (! is_string($youtubeUrl) || $youtubeUrl === '' || $title === '') {
                $stats['skipped']++;

                continue;
            }

            $lesson = $this->lessons()->where('youtube_url', $youtubeUrl)->first();

            $payload = [
                'category_id' => $this->category_id,
                'playlist_id' => $this->id,
                'title' => $title,
                'description' => (string) ($lessonData['description'] ?? ''),
                'image_url' => $lessonData['image_url'] ?? null,
                'youtube_url' => $youtubeUrl,
                'is_public' => (bool) ($lessonData['is_public'] ?? true),
                'language' => $this->language ?: 'en',
                'type' => $this->type ?: 'video',
                'level' => $this->level,
                'youtube_channel_id' => (string) ($lessonData['youtube_channel_id'] ?? $this->youtube_channel_id ?? ''),
                'order' => $index + 1,
                'time' => (int) ($lessonData['duration_seconds'] ?? 0),
            ];

            if ($lesson) {
                $lesson->fill($payload);
                if (! $lesson->slug) {
                    $lesson->slug = Slug::uniqueSlug($title, 'lessons');
                }
                $lesson->save();
                $stats['updated']++;
            } else {
                $lesson = $this->lessons()->make($payload);
                $lesson->slug = Slug::uniqueSlug($title, 'lessons');
                $lesson->body = $lessonData['body'] ?? [];
                $lesson->save();
                $stats['created']++;
            }

            $tagIds = collect($lessonData['tag_ids'] ?? [])->filter()->values()->all();
            if ($tagIds !== []) {
                $lesson->tags()->syncWithoutDetaching($tagIds);
            }
        }

        return $stats;
    }
}
