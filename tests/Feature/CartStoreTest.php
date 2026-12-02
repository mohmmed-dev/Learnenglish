<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CartStoreTest extends TestCase
{
    use RefreshDatabase;

    private function payload(Lesson $lesson): array
    {
        return [
            'phrase' => 'Could you say that again?',
            'translation' => 'Test translation',
            'lesson_id' => $lesson->id,
            'context' => null,
        ];
    }

    private function lesson(): Lesson
    {
        return Lesson::create([
            'title' => 'Test Lesson',
            'slug' => 'test-lesson',
            'is_public' => true,
        ]);
    }

    public function test_authenticated_user_can_save_a_flashcard(): void
    {
        $user = User::factory()->create();
        $lesson = $this->lesson();

        $response = $this->actingAs($user)->postJson('/en/carts', $this->payload($lesson));

        $response->assertCreated();
        $response->assertJsonPath('status', 'saved');
        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
            'phrase' => 'Could you say that again?',
        ]);
    }

    public function test_saving_the_same_phrase_twice_returns_a_duplicate(): void
    {
        $user = User::factory()->create();
        $lesson = $this->lesson();

        $this->actingAs($user)->postJson('/en/carts', $this->payload($lesson))->assertCreated();

        $response = $this->actingAs($user)->postJson('/en/carts', $this->payload($lesson));

        $response->assertOk();
        $response->assertJsonPath('status', 'duplicate');
        $this->assertDatabaseCount('carts', 1);
    }

    public function test_guests_cannot_save_a_flashcard(): void
    {
        $lesson = $this->lesson();

        $this->postJson('/en/carts', $this->payload($lesson))->assertUnauthorized();

        $this->assertDatabaseCount('carts', 0);
    }
}
