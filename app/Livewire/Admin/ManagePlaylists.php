<?php

namespace App\Livewire\Admin;

use App\Helpers\Slug;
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

    public int $order = 0;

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
            'youtube_channel_id' => $validated['youtube_channel_id'] ?: null,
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

    public function importFromYoutube(YouTubeService $youtube): void
    {
        $this->validate([
            'youtubePlaylistUrl' => 'required|string|max:500',
            'importTagIds' => 'array',
            'importTagIds.*' => 'integer|exists:tags,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|'.($this->editingId ? "unique:playlists,slug,{$this->editingId}" : 'unique:playlists,slug'),
            'description' => 'required|string|max:1000',
            'category_id' => 'nullable|exists:categories,id',
            'language' => 'required|string|max:20',
            'type' => 'required|string|max:50',
            'level' => 'nullable|string|max:50',
            'youtube_channel_id' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
        ]);

        $this->isImporting = true;
        $this->importResult = null;

        $playlistId = $this->saveAndKeepOpen();
        if (! $playlistId) {
            $this->isImporting = false;

            return;
        }

        $playlist = Playlist::findOrFail($playlistId);
        $playlistData = $youtube->getPlaylistVideos($this->youtubePlaylistUrl);

        if (! $playlistData || empty($playlistData['items'])) {
            $this->addError('youtubePlaylistUrl', 'Could not fetch videos from this YouTube playlist. Check the URL/API key and make sure the playlist is public.');
            $this->isImporting = false;

            return;
        }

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
                ];

                if ($lesson) {
                    $lesson->fill($payload);
                    // Keep existing slug/body/audio/file; only fill missing slug edge-cases.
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

            $firstChannelId = collect($playlistData['items'])
                ->pluck('youtube_channel_id')
                ->filter(fn ($id) => is_string($id) && $id !== '')
                ->first();

            $playlistUpdates = [];
            if (! $playlist->youtube_channel_id && is_string($firstChannelId) && $firstChannelId !== '') {
                $playlistUpdates['youtube_channel_id'] = $firstChannelId;
                $this->youtube_channel_id = $firstChannelId;
            }

            $totalTime = (int) collect($playlistData['items'])->sum(fn ($item) => (int) ($item['duration_seconds'] ?? 0));
            if ($totalTime > 0) {
                $playlistUpdates['time'] = $totalTime;
            }

            if ($playlistUpdates !== []) {
                $playlist->update($playlistUpdates);
            }
        });

        $this->importResult = [
            'playlist_title' => $playlistData['title'] ?: $playlist->name,
            'total' => count($playlistData['items']),
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
        ];

        $this->youtubePlaylistUrl = '';
        $this->isImporting = false;
        session()->flash('success', "Imported {$created} new lesson(s), updated {$updated} existing lesson(s).");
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
        $this->order = 0;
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
