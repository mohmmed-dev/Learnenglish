<?php

namespace Tests\Feature;

use App\Livewire\Admin\ManageLessons;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\FileUploadConfiguration;
use Livewire\Livewire;
use Tests\TestCase;

class ManageLessonsUploadTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create(['is_adman' => true]);
    }

    public function test_livewire_temporary_upload_config_allows_50mb(): void
    {
        $rules = FileUploadConfiguration::rules();

        $this->assertContains('max:51200', $rules);
        $this->assertSame('local', config('livewire.temporary_file_upload.disk'));
    }

    public function test_admin_can_upload_audio_and_srt_and_save_lesson(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $admin = $this->adminUser();

        $audio = UploadedFile::fake()->create('podcast.mp3', 2048, 'audio/mpeg');
        $srt = UploadedFile::fake()->createWithContent(
            'transcript.srt',
            "1\n00:00:01,000 --> 00:00:04,500\nHello and welcome.\n\n2\n00:00:05,000 --> 00:00:08,000\nLet us practice English.\n"
        );

        Livewire::actingAs($admin)
            ->test(ManageLessons::class)
            ->call('openCreate')
            ->set('title', 'Podcast Episode 1')
            ->set('audioFile', $audio)
            ->set('textFile', $srt)
            ->assertHasNoErrors()
            ->assertSet('activeTab', 'body')
            ->assertCount('bodyLines', 2)
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showModal', false);

        $lesson = Lesson::where('slug', 'podcast-episode-1')->first();
        $this->assertNotNull($lesson);
        $this->assertNotEmpty($lesson->audio_url);
        $this->assertNotEmpty($lesson->file_url);
        $this->assertCount(2, $lesson->body);
        Storage::disk('public')->assertExists($lesson->audio_url);
        Storage::disk('public')->assertExists($lesson->file_url);
    }

    public function test_admin_can_upload_m4a_with_video_mp4_mime_and_short_vtt_timestamps(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $admin = $this->adminUser();

        $m4a = UploadedFile::fake()->create('episode.m4a', 1024, 'video/mp4');
        $vtt = UploadedFile::fake()->createWithContent(
            'captions.vtt',
            "WEBVTT\n\n00:01.200 --> 00:04.800\nShort timestamp cue.\n"
        );

        Livewire::actingAs($admin)
            ->test(ManageLessons::class)
            ->call('openCreate')
            ->set('title', 'VTT Short Timestamps')
            ->set('audioFile', $m4a)
            ->set('textFile', $vtt)
            ->assertHasNoErrors()
            ->assertCount('bodyLines', 1)
            ->call('save')
            ->assertHasNoErrors();

        $lesson = Lesson::where('slug', 'vtt-short-timestamps')->first();
        $this->assertNotNull($lesson);
        $this->assertSame('00:01.200', $lesson->body[0]['start']);
        $this->assertSame('Short timestamp cue.', $lesson->body[0]['text']);
    }

    public function test_admin_can_upload_plain_txt_body_file(): void
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $admin = $this->adminUser();

        $txt = UploadedFile::fake()->createWithContent(
            'script.txt',
            "First line of lesson.\nSecond line of lesson.\n"
        );

        Livewire::actingAs($admin)
            ->test(ManageLessons::class)
            ->call('openCreate')
            ->set('title', 'Plain Text Lesson')
            ->set('textFile', $txt)
            ->assertHasNoErrors()
            ->assertCount('bodyLines', 2)
            ->call('save')
            ->assertHasNoErrors();

        $lesson = Lesson::where('slug', 'plain-text-lesson')->first();
        $this->assertNotNull($lesson);
        $this->assertCount(2, $lesson->body);
        $this->assertSame('First line of lesson.', $lesson->body[0]['text']);
    }
}
