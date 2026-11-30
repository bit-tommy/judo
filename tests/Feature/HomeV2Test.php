<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Náhled nového designu úvodní stránky na /v2 (pages/home-v2, layout cinematic),
 * který si klient prohlíží na ostrém webu, zatímco „/" zůstává na starém designu.
 */
class HomeV2Test extends TestCase
{
    use RefreshDatabase;

    public function test_preview_renders_on_new_layout_with_homepage_content(): void
    {
        $this->get('/v2')
            ->assertOk()
            ->assertSee('Big+Shoulders+Display', false)
            ->assertSee('Bojové umění.')
            ->assertSee('Od chrámu Eishoji')
            ->assertSee('Systém Kódókan Judo')
            ->assertSee('Přímá linie')
            ->assertSee('Kdy a kde trénujeme')
            ->assertSee('Než přijdete poprvé')
            ->assertSee('Přijmout vše');
    }

    public function test_preview_is_hidden_from_search_engines(): void
    {
        $this->get('/v2')->assertSee('<meta name="robots" content="noindex, nofollow"/>', false);

        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/v2');
    }

    public function test_original_homepage_stays_on_old_design(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('Big+Shoulders+Display', false)
            ->assertDontSee('noindex', false);
    }

    public function test_preview_has_single_inquiry_form_in_dialog(): void
    {
        $html = $this->get('/v2')->getContent();

        $this->assertSame(1, preg_match_all('/<div [^>]*id="inquiry"/', $html), 'Formulář má být jen jednou (v dialogu layoutu).');
        $this->assertStringContainsString('<dialog id="inquiry-dialog"', $html);
        $this->assertSame(1, preg_match_all('/<section [^>]*id="rozvrh"/', $html));
    }

    public function test_calendar_in_dialog_mode_books_through_dialog_without_spa_links(): void
    {
        Livewire::test('training-calendar', ['inlineForm' => false])
            ->assertDontSee('id="inquiry"', false)
            ->assertSee('data-inquiry :data-training="t.form" :data-date="detail?.iso"', false)
            ->assertDontSee('wire:navigate', false);

        // Stará úvodní stránka: formulář pod kalendářem, beze změny.
        Livewire::test('training-calendar')
            ->assertSee('id="inquiry"', false)
            ->assertSee('@click="book(detail.iso, t)"', false);
    }

    public function test_preview_has_no_japanese_characters(): void
    {
        $html = $this->get('/v2')->getContent();

        $this->assertDoesNotMatchRegularExpression('/[\p{Han}\p{Hiragana}\p{Katakana}]/u', $html);
    }

    public function test_every_local_asset_on_preview_exists(): void
    {
        $html = $this->get('/v2')->getContent();

        preg_match_all('/(?:src|href)="([^"]+)"|srcset="([^"]+)"|url\(\'([^\']+)\'\)/', $html, $matches, PREG_SET_ORDER);

        $paths = collect($matches)
            ->flatMap(function (array $match) {
                if (! empty($match[2])) {
                    return collect(explode(',', $match[2]))->map(fn (string $candidate) => strtok(trim($candidate), ' '));
                }

                return [$match[1] ?: ($match[3] ?? '')];
            })
            ->map(fn (string $url) => parse_url($url, PHP_URL_PATH) ?? '')
            ->filter(fn (string $path) => preg_match('#^/(images|js)/#', $path))
            ->unique();

        $this->assertNotEmpty($paths);

        foreach ($paths as $path) {
            $this->assertFileExists(public_path(ltrim($path, '/')), "Na /v2 chybí soubor {$path}");
        }
    }

    public function test_links_to_live_pages_are_full_page_loads(): void
    {
        $html = $this->get('/v2')->getContent();

        // Žádný odkaz s wire:navigate (cookie lišta ho v náhledu vynechá); pojistkou je skript
        // layoutu, který by ho ze serverem vykresleného DOM odebral před startem Livewire.
        $this->assertSame(0, preg_match_all('/<a [^>]*wire:navigate/', $html));
        $this->assertStringContainsString("removeAttribute('wire:navigate')", $html);
        $this->assertStringContainsString('href="'.route('v2.cookies').'"', $html);
    }
}
