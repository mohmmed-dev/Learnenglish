<?php

namespace Tests\Feature;

use App\Models\Lesson;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocalizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_four_locales_render_frontend_pages_with_correct_direction_and_hreflangs(): void
    {
        $expectedDirs = [
            'en' => 'ltr',
            'ar' => 'rtl',
            'es' => 'ltr',
            'pt' => 'ltr',
        ];

        foreach ($expectedDirs as $locale => $dir) {
            $response = $this->get("/{$locale}");
            $response->assertOk();
            $response->assertSee("lang=\"{$locale}\" dir=\"{$dir}\"", false);
            $response->assertSee('hreflang="en"', false);
            $response->assertSee('hreflang="ar"', false);
            $response->assertSee('hreflang="es"', false);
            $response->assertSee('hreflang="pt"', false);
            $response->assertSee('hreflang="x-default"', false);

            $this->get("/{$locale}/lessons")->assertOk();
            $this->get("/{$locale}/playlists")->assertOk();
            $this->get("/{$locale}/categories")->assertOk();
            $this->get("/{$locale}/privacy-policy")->assertOk();
            $this->get("/{$locale}/terms-of-use")->assertOk();
            $this->get("/{$locale}/contact-us")->assertOk();
        }
    }

    public function test_spanish_and_portuguese_translations_render_on_pages(): void
    {
        $this->get('/es/contact-us')
            ->assertOk()
            ->assertSee('Contáctanos')
            ->assertSee('Enviar mensaje');

        $this->get('/pt/contact-us')
            ->assertOk()
            ->assertSee('Fale Conosco')
            ->assertSee('Enviar mensagem');
    }

    public function test_set_locale_switches_url_prefix_and_sets_cookie(): void
    {
        foreach (['en', 'ar', 'es', 'pt'] as $targetLocale) {
            $response = $this->from('/en/lessons')->get("/set-locale/{$targetLocale}");
            $response->assertRedirect(url("/{$targetLocale}/lessons"));
            $response->assertCookie('locale', $targetLocale);
        }

        $this->get('/set-locale/fr')->assertNotFound();
    }

    public function test_flashcards_save_target_locale_for_spanish_and_portuguese(): void
    {
        $user = User::factory()->create();
        $lesson = Lesson::create([
            'title' => 'Sample Lesson',
            'slug' => 'sample-lesson',
            'is_public' => true,
        ]);

        $this->actingAs($user)
            ->postJson('/es/carts', [
                'phrase' => 'Nice to meet you',
                'translation' => 'Mucho gusto',
                'lesson_id' => $lesson->id,
            ])
            ->assertCreated();

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'phrase' => 'Nice to meet you',
            'source_locale' => 'en',
            'target_locale' => 'es',
        ]);

        $this->actingAs($user)
            ->postJson('/pt/carts', [
                'phrase' => 'Good morning',
                'translation' => 'Bom dia',
                'lesson_id' => $lesson->id,
            ])
            ->assertCreated();

        $this->assertDatabaseHas('carts', [
            'user_id' => $user->id,
            'phrase' => 'Good morning',
            'source_locale' => 'en',
            'target_locale' => 'pt',
        ]);
    }

    public function test_sitemap_includes_all_four_locales(): void
    {
        $response = $this->get('/sitemap.xml?refresh=1');
        $response->assertOk();
        $response->assertSee('/en', false);
        $response->assertSee('/ar', false);
        $response->assertSee('/es', false);
        $response->assertSee('/pt', false);
    }
}
