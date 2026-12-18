<?php

namespace Tests\Feature;

use App\Jobs\GenerateYoutubePlaylistContentJob;
use App\Jobs\TranslateContentJob;
use App\Livewire\Admin\ManagePlaylists;
use App\Models\Playlist;
use App\Models\User;
use App\Services\YouTubeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;
use Tests\TestCase;

class ManagePlaylistsImportTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create(['is_adman' => true]);
    }

    private function fakeYouTube(): void
    {
        $this->app->instance(YouTubeService::class, new class extends YouTubeService
        {
            public function getPlaylistVideos(string $urlOrId): ?array
            {
                return [
                    'playlist_id' => 'PL-test',
                    'title' => 'Test Playlist',
                    'description' => 'Test description',
                    'youtube_channel_id' => 'UC-playlist-channel',
                    'items' => [
                        [
                            'title' => 'Video One',
                            'description' => 'First video',
                            'thumbnail' => 'https://example.com/1.jpg',
                            'youtube_url' => 'https://www.youtube.com/watch?v=aaaaaaaaaaa',
                            'duration' => '2:00',
                            'duration_seconds' => 120,
                            'youtube_channel_id' => 'UC-video-channel',
                            'position' => 0,
                        ],
                        [
                            'title' => 'Video Two',
                            'description' => 'Second video',
                            'thumbnail' => 'https://example.com/2.jpg',
                            'youtube_url' => 'https://www.youtube.com/watch?v=bbbbbbbbbbb',
                            'duration' => '5:00',
                            'duration_seconds' => 300,
                            'youtube_channel_id' => 'UC-video-channel',
                            'position' => 1,
                        ],
                    ],
                ];
            }
        });
    }

    public function test_youtube_import_adds_playlist_directly_with_channel_ids_and_pending_flags(): void
    {
        $this->fakeYouTube();

        Livewire::actingAs($this->adminUser())
            ->test(ManagePlaylists::class)
            ->call('openCreate')
            ->set('youtubePlaylistUrl', 'https://www.youtube.com/playlist?list=PL-test')
            ->call('importFromYoutube')
            ->assertHasNoErrors();

        $playlist = Playlist::where('slug', 'test-playlist')->firstOrFail();

        $this->assertSame('UC-playlist-channel', $playlist->youtube_channel_id);
        $this->assertSame(420, (int) $playlist->time);
        $this->assertFalse((bool) $playlist->is_ai_work);
        $this->assertFalse((bool) $playlist->is_transliterate);

        $lessons = $playlist->lessons()->orderBy('order')->get();
        $this->assertCount(2, $lessons);
        $this->assertSame([1, 2], $lessons->pluck('order')->all());
        $this->assertSame([120, 300], $lessons->pluck('time')->map(fn ($v) => (int) $v)->all());
        $this->assertSame(['UC-video-channel', 'UC-video-channel'], $lessons->pluck('youtube_channel_id')->all());
        $this->assertSame([false, false], $lessons->pluck('is_ai_work')->map(fn ($v) => (bool) $v)->all());
        $this->assertSame([false, false], $lessons->pluck('is_transliterate')->map(fn ($v) => (bool) $v)->all());
    }

    public function test_improve_playlist_dispatches_ai_and_translation_jobs_when_pending(): void
    {
        Queue::fake();

        $playlist = Playlist::create([
            'name' => 'Pending Playlist',
            'slug' => 'pending-playlist',
            'description' => 'Desc',
            'language' => 'en',
            'type' => 'video',
            'order' => 0,
            'time' => 0,
            'is_ai_work' => false,
            'is_transliterate' => false,
        ]);

        Livewire::actingAs($this->adminUser())
            ->test(ManagePlaylists::class)
            ->call('improvePlaylist', $playlist->id);

        Queue::assertPushed(GenerateYoutubePlaylistContentJob::class);
    }

    public function test_improve_playlist_skips_jobs_when_already_processed(): void
    {
        Queue::fake();

        $playlist = Playlist::create([
            'name' => 'Done Playlist',
            'slug' => 'done-playlist',
            'description' => 'Desc',
            'language' => 'en',
            'type' => 'video',
            'order' => 0,
            'time' => 0,
            'title_translations' => ['ar' => 'عنوان', 'es' => 'Titulo', 'pt' => 'Titulo'],
            'description_translations' => ['ar' => 'وصف', 'es' => 'Descripcion', 'pt' => 'Descricao'],
            'is_ai_work' => true,
            'is_transliterate' => true,
        ]);

        Livewire::actingAs($this->adminUser())
            ->test(ManagePlaylists::class)
            ->call('improvePlaylist', $playlist->id);

        Queue::assertNothingPushed();
    }

    public function test_improve_playlist_dispatches_translation_only_when_ai_done(): void
    {
        Queue::fake();

        $playlist = Playlist::create([
            'name' => 'Translated Later',
            'slug' => 'translated-later',
            'description' => 'Desc',
            'language' => 'en',
            'type' => 'video',
            'order' => 0,
            'time' => 0,
            'is_ai_work' => true,
            'is_transliterate' => false,
        ]);

        Livewire::actingAs($this->adminUser())
            ->test(ManagePlaylists::class)
            ->call('improvePlaylist', $playlist->id);

        Queue::assertPushed(TranslateContentJob::class);
        Queue::assertNotPushed(GenerateYoutubePlaylistContentJob::class);
    }
}
