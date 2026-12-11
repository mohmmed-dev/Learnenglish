<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use App\Models\Lesson;
use App\Models\Playlist;
use App\Models\Tag;
use App\Services\YouTubeService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\WithFileUploads;

#[Layout('layout.admin')]
#[Title('Manage Lessons')]
class ManageLessons extends Component
{
    use WithFileUploads;

    public string $search = '';

    // Form fields
    public string $youtubeInput = '';

    public string $title = '';

    public string $slug = '';

    public string $description = '';

    public string $image_url = '';

    public string $youtube_url = '';

    public ?int $category_id = null;

    public ?int $playlist_id = null;

    public array $selectedTags = [];

    public bool $is_public = true;

    public string $language = 'en';

    public string $type = 'video';

    public ?string $level = null;

    public string $youtube_channel_id = '';

    public ?int $order = null;

    public ?int $time = null;

    // File uploads
    public $audioFile = null;

    public $textFile = null;

    public string $existingAudioUrl = '';

    public string $existingFileUrl = '';

    // Body JSON (lines with timing)
    public array $bodyLines = [];

    // UI state
    public ?int $editingId = null;

    public bool $showModal = false;

    public ?int $confirmingDelete = null;

    public bool $fetchingYoutube = false;

    public string $youtubeError = '';

    public string $activeTab = 'info'; // info, media, body

    protected function rules(): array
    {
        $uniqueRule = $this->editingId
            ? "unique:lessons,slug,{$this->editingId}"
            : 'unique:lessons,slug';

        return [
            'title' => 'required|string|max:255',
            'slug' => "required|string|max:255|{$uniqueRule}",
            'description' => 'nullable|string|max:5000',
            'image_url' => 'nullable|url|max:1000',
            'youtube_url' => 'nullable|url|max:1000',
            'category_id' => 'nullable|exists:categories,id',
            'playlist_id' => 'nullable|exists:playlists,id',
            'is_public' => 'boolean',
            'language' => 'required|string|max:20',
            'type' => 'required|string|max:50',
            'level' => 'nullable|string|max:50',
            'youtube_channel_id' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:0',
            'time' => 'nullable|integer|min:0',
            'audioFile' => 'nullable|file|extensions:mp3,wav,ogg,m4a|max:51200',
            'textFile' => 'nullable|file|extensions:txt,srt,vtt|max:5120',
            'selectedTags' => 'array',
            'selectedTags.*' => 'exists:tags,id',
        ];
    }

    public function updatedTitle(): void
    {
        if (! $this->editingId) {
            $this->slug = Str::slug($this->title);
        }
    }

    /**
     * Fetch video details from YouTube API.
     */
    public function fetchYoutube(): void
    {
        $this->youtubeError = '';

        if (empty($this->youtubeInput)) {
            $this->youtubeError = 'Please enter a YouTube URL or video ID.';

            return;
        }

        $this->fetchingYoutube = true;

        try {
            $yt = app(YouTubeService::class);
            $data = $yt->getVideoDetails($this->youtubeInput);

            if (! $data) {
                $this->youtubeError = 'Could not fetch video details. Check the URL/ID and your API key.';
                $this->fetchingYoutube = false;

                return;
            }

            $this->title = $data['title'];
            $this->slug = Str::slug($data['title']);
            $this->description = $data['description'];
            $this->image_url = $data['thumbnail'];
            $this->youtube_url = $data['youtube_url'];
            $this->time = (int) ($data['duration_seconds'] ?? 0);
            $this->youtube_channel_id = (string) ($data['youtube_channel_id'] ?? '');
        } catch (\Exception $e) {
            $this->youtubeError = 'Error fetching from YouTube: '.$e->getMessage();
        }

        $this->fetchingYoutube = false;
    }

    /**
     * When a playlist is selected, inherit its language/type/level/channel
     * and continue the lesson order inside that playlist.
     */
    public function updatedPlaylistId(): void
    {
        if (! $this->playlist_id) {
            return;
        }

        $playlist = Playlist::find($this->playlist_id);

        if (! $playlist) {
            return;
        }

        $this->language = $playlist->language ?: 'en';
        $this->type = $playlist->type ?: 'video';
        $this->level = $playlist->level;

        if ($this->youtube_channel_id === '') {
            $this->youtube_channel_id = (string) ($playlist->youtube_channel_id ?? '');
        }

        if (! $this->order) {
            $this->order = ((int) $playlist->lessons()->max('order')) + 1;
        }
    }

    /**
     * Validate uploaded audio file immediately so errors surface on selection.
     */
    public function updatedAudioFile(): void
    {
        if (! $this->audioFile) {
            return;
        }

        $this->resetValidation('audioFile');
        $this->validateOnly('audioFile');
    }

    /**
     * Parse uploaded text file and generate body JSON lines.
     */
    public function updatedTextFile(): void
    {
        if (! $this->textFile) {
            return;
        }

        $this->resetValidation('textFile');
        $this->validateOnly('textFile');

        try {
            $content = $this->readUploadedTextContent($this->textFile);

            if (trim($content) === '') {
                $this->addError('textFile', 'Could not read the uploaded file contents (file is empty or unreadable).');

                return;
            }

            // Ensure valid UTF-8 so Livewire JSON serialization never fails on Windows-1256 / UTF-16 files
            if (! mb_check_encoding($content, 'UTF-8')) {
                $detected = mb_detect_encoding($content, ['UTF-8', 'UTF-16LE', 'UTF-16BE', 'Windows-1256', 'ISO-8859-1'], true);
                $content = mb_convert_encoding($content, 'UTF-8', $detected ?: 'UTF-8');
            }

            $extension = strtolower($this->textFile->getClientOriginalExtension());

            if (in_array($extension, ['srt', 'vtt']) || str_contains($content, '-->')) {
                $this->bodyLines = $this->parseSrtVtt($content);
            } else {
                // Plain text: each line becomes an entry
                $normalized = str_replace(["\r\n", "\r"], "\n", $content);
                // Remove UTF-8 BOM if present
                $normalized = preg_replace('/^\xEF\xBB\xBF/', '', $normalized);
                $lines = array_filter(explode("\n", $normalized), fn ($l) => trim($l) !== '');
                $this->bodyLines = [];
                foreach (array_values($lines) as $i => $line) {
                    $this->bodyLines[] = [
                        'index' => $i + 1,
                        'start' => '',
                        'end' => '',
                        'text' => trim($line),
                    ];
                }
            }

            if (empty($this->bodyLines)) {
                $this->addError('textFile', 'No lines or subtitle timestamps could be parsed from this file.');

                return;
            }

            // Auto-switch to the Body tab so the user sees the parsed lines immediately
            $this->activeTab = 'body';
        } catch (\Throwable $e) {
            $this->addError('textFile', 'Error parsing file: '.$e->getMessage());
        }
    }

    /**
     * Read temporary uploaded file contents safely across Livewire storage configurations.
     */
    protected function readUploadedTextContent($file): string
    {
        if (method_exists($file, 'get')) {
            try {
                $content = $file->get();
                if (! empty($content)) {
                    return $content;
                }
            } catch (\Throwable $e) {
                // Continue to fallbacks
            }
        }

        if (method_exists($file, 'readStream')) {
            try {
                $stream = $file->readStream();
                if (is_resource($stream)) {
                    $content = stream_get_contents($stream);
                    fclose($stream);
                    if (! empty($content)) {
                        return $content;
                    }
                }
            } catch (\Throwable $e) {
                // Continue to fallbacks
            }
        }

        if (method_exists($file, 'getRealPath')) {
            $realPath = $file->getRealPath();
            if ($realPath && @file_exists($realPath)) {
                $content = @file_get_contents($realPath);
                if (! empty($content)) {
                    return $content;
                }
            }
        }

        $disk = FileUploadConfiguration::disk();
        $rawPath = method_exists($file, 'path') ? $file->path() : null;
        if ($rawPath) {
            if (Storage::disk($disk)->exists($rawPath)) {
                return (string) Storage::disk($disk)->get($rawPath);
            }
            $tmpPath = FileUploadConfiguration::path(basename($rawPath));
            if (Storage::disk($disk)->exists($tmpPath)) {
                return (string) Storage::disk($disk)->get($tmpPath);
            }
        }

        return '';
    }

    /**
     * Parse SRT/VTT subtitle format (supports HH:MM:SS.mmm and MM:SS.mmm).
     */
    protected function parseSrtVtt(string $content): array
    {
        $lines = [];

        // Remove UTF-8 BOM if present
        $content = preg_replace('/^\xEF\xBB\xBF/', '', $content);

        // Normalize line endings
        $content = str_replace(["\r\n", "\r"], "\n", $content);

        // Remove VTT headers, region, note, and style blocks
        $content = preg_replace('/^WEBVTT[^\n]*\n+/si', '', $content);
        $content = preg_replace('/(?:STYLE|NOTE|REGION)\s*\n.*?\n\n/si', '', $content);

        // Split into subtitle blocks by two or more newlines
        $blocks = preg_split('/\n\s*\n+/', trim($content));

        $index = 1;
        foreach ($blocks as $block) {
            $parts = array_values(array_filter(explode("\n", trim($block)), fn ($p) => trim($p) !== ''));

            if (empty($parts)) {
                continue;
            }

            // Find the line containing the time arrow '-->'
            $timingIndex = -1;
            foreach ($parts as $idx => $part) {
                if (str_contains($part, '-->')) {
                    $timingIndex = $idx;
                    break;
                }
            }

            if ($timingIndex === -1) {
                continue;
            }

            $timingLine = $parts[$timingIndex];
            if (preg_match('/((?:\d{1,2}:)?\d{1,2}:\d{2}[.,]\d{1,3})\s*-->\s*((?:\d{1,2}:)?\d{1,2}:\d{2}[.,]\d{1,3})/', $timingLine, $m)) {
                $start = str_replace(',', '.', $m[1]);
                $end = str_replace(',', '.', $m[2]);

                // Text is everything after the timing line
                $textParts = array_slice($parts, $timingIndex + 1);
                $text = implode(' ', $textParts);

                // Strip HTML / VTT tags like <c>, <b>, <i>, <v Speaker>, <00:01:02.300>, etc.
                $text = strip_tags($text);
                $text = preg_replace('/<\/?[^>]+>/', '', $text);
                $text = trim(preg_replace('/\s+/', ' ', $text));

                if ($text !== '') {
                    $lines[] = [
                        'index' => $index++,
                        'start' => $start,
                        'end' => $end,
                        'text' => $text,
                    ];
                }
            }
        }

        return $lines;
    }

    public function addBodyLine(): void
    {
        $this->bodyLines[] = [
            'index' => count($this->bodyLines) + 1,
            'start' => '',
            'end' => '',
            'text' => '',
        ];
    }

    public function removeBodyLine(int $index): void
    {
        unset($this->bodyLines[$index]);
        $this->bodyLines = array_values($this->bodyLines);
        // Re-index
        foreach ($this->bodyLines as $i => &$line) {
            $line['index'] = $i + 1;
        }
    }

    public function openCreate(): void
    {
        $this->resetForm();
        $this->showModal = true;
        $this->activeTab = 'info';
    }

    public function openEdit(int $id): void
    {
        $this->resetForm();
        $lesson = Lesson::with('tags')->findOrFail($id);
        $this->editingId = $lesson->id;
        $this->title = $lesson->title;
        $this->slug = $lesson->slug;
        $this->description = $lesson->description ?? '';
        $this->image_url = $lesson->image_url ?? '';
        $this->youtube_url = $lesson->youtube_url ?? '';
        $this->category_id = $lesson->category_id;
        $this->playlist_id = $lesson->playlist_id;
        $this->selectedTags = $lesson->tags->pluck('id')->toArray();
        $this->is_public = $lesson->is_public;
        $this->language = $lesson->language ?: 'en';
        $this->type = $lesson->type ?: 'video';
        $this->level = $lesson->level;
        $this->youtube_channel_id = (string) ($lesson->youtube_channel_id ?? '');
        $this->order = (int) ($lesson->order ?? 0);
        $this->time = (int) ($lesson->time ?? 0);
        $this->existingAudioUrl = $lesson->audio_url ?? '';
        $this->existingFileUrl = $lesson->file_url ?? '';
        $this->bodyLines = $lesson->body ?? [];
        $this->showModal = true;
        $this->activeTab = 'info';
    }

    public function save(): void
    {
        try {
            $this->validate();
        } catch (ValidationException $e) {
            $keys = array_keys($e->errors());
            if (array_intersect($keys, ['audioFile', 'textFile'])) {
                $this->activeTab = 'media';
            } else {
                $this->activeTab = 'info';
            }
            throw $e;
        }

        $wasEditing = (bool) $this->editingId;
        $disk = config('filesystems.default');

        // Playlist settings are the single source of truth for its lessons.
        $playlist = $this->playlist_id ? Playlist::find($this->playlist_id) : null;

        $language = $playlist?->language ?: ($this->language ?: 'en');
        $type = $playlist?->type ?: ($this->type ?: 'video');
        $level = $playlist ? $playlist->level : ($this->level ?: null);
        $youtubeChannelId = $this->youtube_channel_id
            ?: (string) ($playlist?->youtube_channel_id ?? '');

        $order = (int) $this->order;
        if ($order === 0 && $playlist) {
            $order = ((int) $playlist->lessons()
                ->when($this->editingId, fn ($q) => $q->whereKeyNot($this->editingId))
                ->max('order')) + 1;
        }

        $data = [
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'youtube_url' => $this->youtube_url,
            'category_id' => $this->category_id,
            'playlist_id' => $this->playlist_id,
            'is_public' => $this->is_public,
            'language' => $language,
            'type' => $type,
            'level' => $level,
            'youtube_channel_id' => $youtubeChannelId,
            'order' => $order,
            'time' => (int) $this->time,
            'body' => ! empty($this->bodyLines) ? $this->bodyLines : null,
        ];

        // Fetch existing lesson if editing to track old files
        $existingLesson = $this->editingId ? Lesson::find($this->editingId) : null;

        // Handle audio upload (replace old audio if new one is uploaded)
        if ($this->audioFile) {
            if ($existingLesson && $existingLesson->audio_url) {
                $this->deleteStoredFile($existingLesson->audio_url);
            }
            $data['audio_url'] = $this->audioFile->store('lessons/audio', $disk);
        }

        // Handle text file upload (replace old file if new one is uploaded)
        if ($this->textFile) {
            if ($existingLesson && $existingLesson->file_url) {
                $this->deleteStoredFile($existingLesson->file_url);
            }
            $data['file_url'] = $this->textFile->store('lessons/files', $disk);
        }

        $lesson = Lesson::updateOrCreate(
            ['id' => $this->editingId],
            $data
        );

        // Sync tags
        $lesson->tags()->sync($this->selectedTags);

        $this->resetForm();
        $this->showModal = false;
        session()->flash('success', $wasEditing ? 'Lesson updated.' : 'Lesson created.');
    }

    public function confirmDelete(int $id): void
    {
        $this->confirmingDelete = $id;
    }

    public function delete(int $id): void
    {
        $lesson = Lesson::findOrFail($id);

        // Delete associated files from storage / S3
        if ($lesson->audio_url) {
            $this->deleteStoredFile($lesson->audio_url);
        }
        if ($lesson->file_url) {
            $this->deleteStoredFile($lesson->file_url);
        }

        $lesson->tags()->detach();
        $lesson->delete();

        $this->confirmingDelete = null;
        session()->flash('success', 'Lesson deleted.');
    }

    /**
     * Delete file from storage disk safely across both local and S3.
     */
    protected function deleteStoredFile(?string $filePath): void
    {
        if (empty($filePath)) {
            return;
        }

        $defaultDisk = config('filesystems.default');

        // Delete from the default configured disk (e.g. s3 or public)
        try {
            if (Storage::disk($defaultDisk)->exists($filePath)) {
                Storage::disk($defaultDisk)->delete($filePath);
            }
        } catch (\Throwable $e) {
            // Log or ignore if already gone
        }

        // Also check 'public' disk fallback in case files were stored locally previously
        if ($defaultDisk !== 'public') {
            try {
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            } catch (\Throwable $e) {
                // Ignore fallback error
            }
        }
    }

    public function cancelDelete(): void
    {
        $this->confirmingDelete = null;
    }

    protected function resetForm(): void
    {
        $this->editingId = null;
        $this->youtubeInput = '';
        $this->title = '';
        $this->slug = '';
        $this->description = '';
        $this->image_url = '';
        $this->youtube_url = '';
        $this->category_id = null;
        $this->playlist_id = null;
        $this->selectedTags = [];
        $this->is_public = true;
        $this->language = 'en';
        $this->type = 'video';
        $this->level = null;
        $this->youtube_channel_id = '';
        $this->order = null;
        $this->time = null;
        $this->audioFile = null;
        $this->textFile = null;
        $this->existingAudioUrl = '';
        $this->existingFileUrl = '';
        $this->bodyLines = [];
        $this->youtubeError = '';
        $this->activeTab = 'info';
        $this->resetValidation();
    }

    public function render(): View
    {
        $lessons = Lesson::query()
            ->when($this->search, fn ($q) => $q->where('title', 'like', "%{$this->search}%"))
            ->with(['category', 'playlist', 'tags'])
            ->latest()
            ->paginate(15);

        $categories = Category::orderBy('name')->get();
        $playlists = Playlist::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('livewire.admin.manage-lessons', compact('lessons', 'categories', 'playlists', 'tags'));
    }
}
