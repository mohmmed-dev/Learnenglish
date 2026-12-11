<?php

namespace Tests\Feature;

use App\Livewire\Admin\ManageLessons;
use App\Models\Lesson;
use App\Models\Playlist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ManageLessonsPlaylistInheritanceTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create(['is_adman' => true]);
    }

    private function playlist(): Playlist
    {
        return Playlist::create([
            'name' => 'Arabic Podcasts',
            'slug' => 'arabic-podcasts',
            'description' => 'A test playlist',
            'language' => 'ar',
            'type' => 'podcast',
            'level' => 'B1',
            'youtube_channel_id' => 'UC-test-channel',
            'order' => 3,
        ]);
    }

    public function test_lesson_inherits_playlist_settings_and_continues_ordering(): void
    {
        $admin = $this->adminUser();
        $playlist = $this->playlist();

        Livewire::actingAs($admin)
            ->test(ManageLessons::class)
            ->call('openCreate')
            ->set('title', 'First Lesson')
            ->set('playlist_id', $playlist->id)
            ->assertSet('language', 'ar')
            ->assertSet('type', 'podcast')
            ->assertSet('level', 'B1')
            ->assertSet('youtube_channel_id', 'UC-test-channel')
            ->assertSet('order', 1)
            ->call('save')
            ->assertHasNoErrors();

        Livewire::actingAs($admin)
            ->test(ManageLessons::class)
            ->call('openCreate')
            ->set('title', 'Second Lesson')
            ->set('playlist_id', $playlist->id)
            ->assertSet('order', 2)
            ->set('time', 245)
            ->call('save')
            ->assertHasNoErrors();

        $first = Lesson::where('title', 'First Lesson')->firstOrFail();
        $second = Lesson::where('title', 'Second Lesson')->firstOrFail();

        $this->assertSame('ar', $first->language);
        $this->assertSame('podcast', $first->type);
        $this->assertSame('B1', $first->level);
        $this->assertSame('UC-test-channel', $first->youtube_channel_id);
        $this->assertSame(1, $first->order);

        $this->assertSame(2, $second->order);
        $this->assertSame(245, $second->time);
        $this->assertSame('4:05', $second->formatted_time);
    }
}
