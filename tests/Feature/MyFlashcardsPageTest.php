<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyFlashcardsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_my_flashcards_page_renders_the_livewire_component(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/en/my-flashcards')
            ->assertOk()
            ->assertSee(__('No flashcards yet!'));
    }

    public function test_saved_flashcards_are_listed_on_the_page(): void
    {
        $user = User::factory()->create();

        Cart::create([
            'user_id' => $user->id,
            'phrase' => 'A phrase saved by the user',
            'translation' => 'Test translation',
            'source_locale' => 'en',
            'target_locale' => 'ar',
        ]);

        $this->actingAs($user)
            ->get('/en/my-flashcards')
            ->assertOk()
            ->assertSee('A phrase saved by the user');
    }
}
