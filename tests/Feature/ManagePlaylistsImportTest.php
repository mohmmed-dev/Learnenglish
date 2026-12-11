<?php

namespace Tests\Feature;

use App\Livewire\Admin\ManagePlaylists;
use App\Models\Playlist;
use App\Models\User;
use App\Services\YouTubeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ManagePlaylistsImportTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create(['is_adman' => true]);
    }

    public function test_youtube_import_inherits_playlist_settings_and_video_metadata(): void
    {
        $this->app->instance(YouTubeService::class, new class extends YouTubeService
        {
            public function getPlaylistVideos(string $urlOrId): ?array
            {
                return [
                    'playlist_id' => 'PL-test',
                    'title' => 'Test Playlist',
                    'description' => 'Test description',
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

        Livewire::actingAs($this->adminUser())
            ->test(ManagePlaylists::class)
            ->call('openCreate')
            ->set('name', 'Imported Playlist')
            ->set('slug', 'imported-playlist')
            ->set('description', 'Imported from YouTube')
            ->set('language', 'ar')
            ->set('type', 'podcast')
            ->set('level', 'B1')
            ->set('youtubePlaylistUrl', 'https://www.youtube.com/playlist?list=PL-test')
            ->call('importFromYoutube')
            ->assertHasNoErrors();

        $playlist = Playlist::where('slug', 'imported-playlist')->firstOrFail();

        $this->assertSame('ar', $playlist->language);
        $this->assertSame('podcast', $playlist->type);
        $this->assertSame('B1', $playlist->level);
        $this->assertSame('UC-video-channel', $playlist->youtube_channel_id);
        $this->assertSame(420, $playlist->time);

        $lessons = $playlist->lessons()->get();

        $this->assertCount(2, $lessons);
        $this->assertSame([1, 2], $lessons->pluck('order')->all());
        $this->assertSame([120, 300], $lessons->pluck('time')->all());
        $this->assertSame(['ar', 'ar'], $lessons->pluck('language')->all());
        $this->assertSame(['podcast', 'podcast'], $lessons->pluck('type')->all());
        $this->assertSame(['B1', 'B1'], $lessons->pluck('level')->all());
        $this->assertSame('UC-video-channel', $lessons->first()->youtube_channel_id);
    }
}
