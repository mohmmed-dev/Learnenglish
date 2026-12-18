<?php

namespace App\Livewire\Admin;

use App\Helpers\Slug;
use App\Jobs\GenerateYoutubePlaylistContentJob;
use App\Jobs\TranslateContentJob;
use App\Models\Category;
use App\Models\Lesson;
use App\Models\Playlist;
use App\Models\Tag;
use App\Services\YouTubeService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layout.admin')]
#[Title('Manage Playlists')]
class ManagePlaylists extends Component
{
    public string $search = '';

    // Form fields
    public string $name = '';

    public string $slug = '';

    public string $description = '';

    public ?int $category_id = null;

    public string $language = 'en';

    public string $type = 'video';

    public ?string $level = null;

    public string $youtube_channel_id = '';

    public ?int $order = null;

    public ?int $editingId = null;

    public bool $showModal = false;

    public ?int $confirmingDelete = null;

    // YouTube playlist import
    public string $youtubePlaylistUrl = '';

    public array $importTagIds = [];

    public bool $importIsPublic = true;

    public ?array $importResult = null;

    public bool $isImporting = false;

    protected function rules(): array
    {
        $uniqueRule = $this->editingId
            ? "unique:playlists,slug,{$this->editingId}"
            : 'unique:playlists,slug';

        return [
            'name' => 'required|string|max:255',
            'slug' => "required|string|max:255|{$uniqueRule}",
            'description' => 'required|string|max:1000',
            'category_id' => 'nullable|exists:categories,id',
            'language' => 'required|string|max:20',
            'type' => 'required|string|max:50',
            'level' => 'nullable|string|max:50',
            'youtube_channel_id' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
        ];
    }

    public function updatedName(): void
    {
        if (! $this->editingId) {
            $this->slug = Str::slug($this->name);
        }
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $playlist = Playlist::findOrFail($id);
        $this->editingId = $playlist->id;
        $this->name = $playlist->name;
        $this->slug = $playlist->slug;
        $this->description = $playlist->description ?? '';
        $this->category_id = $playlist->category_id;
        $this->language = $playlist->language ?: 'en';
        $this->type = $playlist->type ?: 'video';
        $this->level = $playlist->level;
        $this->youtube_channel_id = (string) ($playlist->youtube_channel_id ?? '');
        $this->order = (int) ($playlist->order ?? 0);
        $this->youtubePlaylistUrl = '';
        $this->importTagIds = [];
        $this->importIsPublic = true;
        $this->importResult = null;
        $this->showModal = true;
        $this->resetValidation();
    }

    public function save(): void
    {
        $validated = $this->validate();

        $playlist = Playlist::updateOrCreate(
            ['id' => $this->editingId],
            $this->playlistPayload($validated)
        );

        $this->syncLessonsWithPlaylist($playlist);

        $this->editingId = $playlist->id;
        $this->showModal = false;
        session()->flash('success', $playlist->wasRecentlyCreated ? 'Playlist created.' : 'Playlist updated.');
        $this->resetForm();
    }

    public function saveAndKeepOpen(): ?int
    {
        $validated = $this->validate();

        $playlist = Playlist::updateOrCreate(
            ['id' => $this->editingId],
            $this->playlistPayload($validated)
        );

        $this->syncLessonsWithPlaylist($playlist);
        $this->editingId = $playlist->id;

        return $playlist->id;
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    protected function playlistPayload(array $validated): array
    {
        return [
            'name' => $validated['name'],
            'slug' => $validated['slug'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'language' => $validated['language'] ?: 'en',
            'type' => $validated['type'] ?: 'video',
            'level' => $validated['level'] ?: null,
            'youtube_channel_id' => (string) ($validated['youtube_channel_id'] ?? ''),
            'order' => (int) ($validated['order'] ?? 0),
        ];
    }

    protected function syncLessonsWithPlaylist(Playlist $playlist): void
    {
        // Keep playlist lessons aligned with playlist-level settings (single source of truth).
        $playlist->lessons()->update([
            'category_id' => $playlist->category_id,
            'language' => $playlist->language ?: 'en',
            'type' => $playlist->type ?: 'video',
            'level' => $playlist->level,
        ]);
    }

    /**
     * First-time add: create the playlist and import its videos directly (no AI, no queued job).
     */
    public function importFromYoutube(YouTubeService $youtube): void
    {
        $this->validate([
            'youtubePlaylistUrl' => 'required|string|max:500',
            'importTagIds' => 'array',
            'importTagIds.*' => 'integer|exists:tags,id',
        ]);

        $playlistData = $youtube->getPlaylistVideos($this->youtubePlaylistUrl);

        if (! $playlistData || empty($playlistData['items'])) {
            $this->addError('youtubePlaylistUrl', 'Could not fetch videos from this YouTube playlist. Check the URL/API key and make sure the playlist is public.');
            $this->isImporting = false;

            return;
        }

        // Fill empty form fields from YouTube so the playlist is added immediately.
        if (trim($this->name) === '') {
            $this->name = $playlistData['title'] ?: 'Untitled Playlist';
        }
        if (trim($this->slug) === '') {
            $this->slug = Str::slug($this->name);
        }
        if (trim($this->description) === '') {
            $this->description = $playlistData['description'] ?: 'No description available.';
        }
        if (trim($this->youtube_channel_id) === '') {
            $this->youtube_channel_id = (string) ($playlistData['youtube_channel_id'] ?? '');
        }

        $this->isImporting = true;
        $this->importResult = null;

        $playlistId = $this->saveAndKeepOpen();
        if (! $playlistId) {
            $this->isImporting = false;

            return;
        }

        $playlist = Playlist::findOrFail($playlistId);
        $created = 0;
        $updated = 0;
        $skipped = 0;
        $tagIds = collect($this->importTagIds)->map(fn ($id) => (int) $id)->filter()->unique()->values()->all();

        DB::transaction(function () use ($playlist, $playlistData, $tagIds, &$created, &$updated, &$skipped): void {
            foreach (array_values($playlistData['items']) as $index => $item) {
                $youtubeUrl = $item['youtube_url'] ?? null;
                $title = trim((string) ($item['title'] ?? ''));

                if (! is_string($youtubeUrl) || $youtubeUrl === '' || $title === '') {
                    $skipped++;

                    continue;
                }

                // Skip videos longer than 50 minutes.
                if ((int) ($item['duration_seconds'] ?? 0) > 3000) {
                    $skipped++;

                    continue;
                }

                $lesson = Lesson::query()->where('youtube_url', $youtubeUrl)->first();
                $payload = [
                    'category_id' => $playlist->category_id,
                    'playlist_id' => $playlist->id,
                    'title' => $title,
                    'description' => (string) ($item['description'] ?? ''),
                    'image_url' => $item['thumbnail'] ?? null,
                    'youtube_url' => $youtubeUrl,
                    'is_public' => $this->importIsPublic,
                    'language' => $playlist->language ?: 'en',
                    'type' => $playlist->type ?: 'video',
                    'level' => $playlist->level,
                    'youtube_channel_id' => (string) ($item['youtube_channel_id'] ?? $playlist->youtube_channel_id ?? ''),
                    'order' => $index + 1,
                    'time' => (int) ($item['duration_seconds'] ?? 0),
                    'is_ai_work' => false,
                    'is_transliterate' => false,
                ];

                if ($lesson) {
                    $lesson->fill($payload);
                    if (! $lesson->slug) {
                        $lesson->slug = Slug::uniqueSlug($title, 'lessons');
                    }
                    $lesson->save();
                    $updated++;
                } else {
                    $lesson = new Lesson($payload);
                    $lesson->slug = Slug::uniqueSlug($title, 'lessons');
                    $lesson->body = [];
                    $lesson->save();
                    $created++;
                }

                if ($tagIds !== []) {
                    $lesson->tags()->syncWithoutDetaching($tagIds);
                }
            }

            $channelId = (string) ($playlistData['youtube_channel_id'] ?? '');
            $playlistUpdates = [];
            if ($channelId !== '' && $channelId !== $playlist->youtube_channel_id) {
                $playlistUpdates['youtube_channel_id'] = $channelId;
                $this->youtube_channel_id = $channelId;
            }

            $totalTime = (int) $playlist->lessons()->sum('time');
            if ($totalTime > 0) {
                $playlistUpdates['time'] = $totalTime;
            }

            if ($playlistUpdates !== []) {
                $playlist->update($playlistUpdates);
            }
        });

        // A fresh import has not been improved or translated yet.
        $playlist->update([
            'is_ai_work' => false,
            'is_transliterate' => false,
            'title_translations' => [],
            'description_translations' => [],
        ]);
        $playlist->lessons()->update([
            'is_ai_work' => false,
            'is_transliterate' => false,
            'title_translations' => [],
            'description_translations' => [],
        ]);

        $this->importResult = [
            'playlist_title' => $playlistData['title'] ?: $playlist->name,
            'total' => count($playlistData['items']),
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
        ];

        $this->youtubePlaylistUrl = '';
        $this->isImporting = false;
        session()->flash('success', "Imported {$created} new lesson(s), updated {$updated} existing lesson(s). Use \"تحسين عام\" to run AI + translations.");
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmingDelete = $id;
    }

    public function delete(int $id): void
    {
        Playlist::findOrFail($id)->delete();
        $this->confirmingDelete = null;
        session()->flash('success', 'Playlist deleted.');
    }

    /**
     * Check the playlist state via the is_ai_work / is_transliterate flags and
     * only dispatch the jobs that are still missing.
     */
    public function improvePlaylist(int $id): void
    {
        $playlist = Playlist::findOrFail($id);
        $lessons = $playlist->lessons()->get();

        $aiNeeded = ! $playlist->is_ai_work
            || $lessons->contains(fn (Lesson $lesson) => ! $lesson->is_ai_work);

        $translationNeeded = ! $playlist->is_transliterate
            || $this->needsTranslation($playlist)
            || $lessons->contains(fn (Lesson $lesson) => ! $lesson->is_transliterate || $this->needsTranslation($lesson));

        if (! $aiNeeded && ! $translationNeeded) {
            session()->flash('success', 'القائمة مكتملة بالفعل (تحسين AI + ترجمة ar/es/pt). لا حاجة لإرسال مهام جديدة.');

            return;
        }

        if ($aiNeeded) {
            // This job re-generates content, then dispatches the translation job itself.
            GenerateYoutubePlaylistContentJob::dispatch(existingPlaylistId: $playlist->id);
        } elseif ($translationNeeded) {
            TranslateContentJob::dispatch(['ar', 'es', 'pt'], $playlist->id);
        }

        $parts = [];
        if ($aiNeeded) {
            $parts[] = 'تحسين AI';
        }
        if ($translationNeeded && ! $aiNeeded) {
            $parts[] = 'ترجمة ar/es/pt';
        }

        session()->flash('success', 'تم إرسال: '.implode(' + ', $parts).' عبر DeepSeek. تأكد من تشغيل queue worker.');
    }

    /**
     * True when any of ar/es/pt is missing for a non-empty source field.
     */
    protected function needsTranslation(Playlist|Lesson $model): bool
    {
        $title = $model instanceof Playlist ? $model->name : $model->title;
        $titleTranslations = $model->title_translations ?? [];
        $descTranslations = $model->description_translations ?? [];

        foreach (['ar', 'es', 'pt'] as $locale) {
            if ($title && empty($titleTranslations[$locale])) {
                return true;
            }

            if (! empty($model->description) && empty($descTranslations[$locale])) {
                return true;
            }
        }

        return false;
    }

    public function cancelDelete(): void
    {
        $this->confirmingDelete = null;
    }

    protected function resetForm(): void
    {
        $this->editingId = null;
        $this->name = '';
        $this->slug = '';
        $this->description = '';
        $this->category_id = null;
        $this->language = 'en';
        $this->type = 'video';
        $this->level = null;
        $this->youtube_channel_id = '';
        $this->order = null;
        $this->youtubePlaylistUrl = '';
        $this->importTagIds = [];
        $this->importIsPublic = true;
        $this->importResult = null;
        $this->isImporting = false;
        $this->resetValidation();
    }

    public function render(): View
    {
        $playlists = Playlist::query()
            ->when($this->search, fn ($q) => $q->where('name', 'like', "%{$this->search}%"))
            ->with('category')
            ->withCount('lessons')
            ->latest()
            ->paginate(15);

        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('livewire.admin.manage-playlists', compact('playlists', 'categories', 'tags'));
    }
}
