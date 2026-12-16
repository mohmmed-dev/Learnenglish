<?php

namespace App\Livewire\Admin;

use App\Jobs\GenerateYoutubePlaylistContentJob;
use App\Jobs\TranslateContentJob;
use App\Models\Category;
use App\Models\Playlist;
use App\Models\Tag;
use App\Services\YouTubeService;
use Illuminate\Contracts\View\View;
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

    public function importFromYoutube(YouTubeService $youtube): void
    {
        $this->validate([
            'youtubePlaylistUrl' => 'required|string|max:500',
            'importTagIds' => 'array',
            'importTagIds.*' => 'integer|exists:tags,id',
        ]);

        $this->isImporting = true;
        $this->importResult = null;

        // Dispatch AI job to create/import playlist and do the rest asynchronously.
        GenerateYoutubePlaylistContentJob::dispatch(
            youtubePlaylistUrl: $this->youtubePlaylistUrl,
            categoryId: $this->category_id,
            tagIds: collect($this->importTagIds)->map(fn ($id) => (int) $id)->all(),
            isPublic: $this->importIsPublic,
        );

        $this->youtubePlaylistUrl = '';
        $this->isImporting = false;
        session()->flash('success', 'تم إرسال مهمة إنشاء/استيراد قائمة التشغيل عبر AI. شغّل queue worker لمتابعة التنفيذ.');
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

    public function improvePlaylist(int $id): void
    {
        $playlist = Playlist::findOrFail($id);

        GenerateYoutubePlaylistContentJob::dispatch(existingPlaylistId: $playlist->id);
        TranslateContentJob::dispatch(['ar', 'es', 'pt']);

        session()->flash('success', 'تم dispatch وظيفة التحسين العام والترجمة (ar/es/pt). تحقق من queue worker.');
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
