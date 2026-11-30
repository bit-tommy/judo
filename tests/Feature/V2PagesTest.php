<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\Price;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Náhled nového designu (/v2 + podstránky /v2/…, layout cinematic) — všechny stránky
 * jsou skryté vyhledávačům, odkazy zůstávají uvnitř náhledu a stránky z databáze
 * ukazují totéž co jejich živé protějšky na layoutu `landing`.
 */
class V2PagesTest extends TestCase
{
    use RefreshDatabase;

    private string $documentsDir;

    private string $mediaDir;

    private string $attachmentsDir;

    protected function setUp(): void
    {
        parent::setUp();

        // Soubory se nikdy nesmí zapisovat do public/ — testy běží v tmp.
        $this->documentsDir = sys_get_temp_dir().'/judo-test-docs-'.uniqid();
        $this->mediaDir = sys_get_temp_dir().'/judo-test-media-'.uniqid();
        $this->attachmentsDir = sys_get_temp_dir().'/judo-test-akce-'.uniqid();
        File::ensureDirectoryExists($this->documentsDir);
        File::ensureDirectoryExists($this->mediaDir);
        File::ensureDirectoryExists($this->attachmentsDir);
        config([
            'documents.path' => $this->documentsDir,
            'gallery.media_path' => $this->mediaDir,
            'events.attachments_path' => $this->attachmentsDir,
        ]);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->documentsDir);
        File::deleteDirectory($this->mediaDir);
        File::deleteDirectory($this->attachmentsDir);

        parent::tearDown();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function previewPages(): array
    {
        return [
            'úvod' => ['/v2', '/'],
            'trenéři' => ['/v2/instruktori', '/instruktori'],
            'tréninky dětí' => ['/v2/treninky-deti', '/treninky-deti'],
            'akce' => ['/v2/akce', '/akce'],
            'ceník' => ['/v2/cenik', '/cenik'],
            'galerie' => ['/v2/galerie', '/galerie'],
            'ke stažení' => ['/v2/ke-stazeni', '/ke-stazeni'],
            'pobyt mistrů' => ['/v2/pobyt-japonskych-mistru', '/pobyt-japonskych-mistru'],
            'cookies' => ['/v2/cookies', '/cookies'],
        ];
    }

    #[DataProvider('previewPages')]
    public function test_preview_page_renders_on_new_layout_and_is_noindex(string $url, string $original): void
    {
        $this->get($url)
            ->assertOk()
            ->assertSee('Big+Shoulders+Display', false)
            ->assertSee('<meta name="robots" content="noindex, nofollow"/>', false)
            ->assertSee('href="'.url($original).'">Původní web</a>', false);
    }

    #[DataProvider('previewPages')]
    public function test_original_page_stays_on_old_design(string $url, string $original): void
    {
        $this->get($original)
            ->assertOk()
            ->assertDontSee('Big+Shoulders+Display', false)
            ->assertDontSee('/v2', false);
    }

    #[DataProvider('previewPages')]
    public function test_preview_page_has_no_japanese_characters(string $url, string $original): void
    {
        $this->assertDoesNotMatchRegularExpression('/[\p{Han}\p{Hiragana}\p{Katakana}]/u', $this->get($url)->getContent());
    }

    #[DataProvider('previewPages')]
    public function test_every_local_image_and_script_on_preview_page_exists(string $url, string $original): void
    {
        $html = $this->get($url)->getContent();

        preg_match_all('/(?:src|href)="([^"]+)"|srcset="([^"]+)"|url\(\'([^\']+)\'\)/', $html, $matches, PREG_SET_ORDER);

        $paths = collect($matches)
            ->flatMap(function (array $match) {
                if (! empty($match[2])) {
                    return collect(explode(',', $match[2]))->map(fn (string $candidate) => strtok(trim($candidate), ' '));
                }

                return [$match[1] ?: ($match[3] ?? '')];
            })
            ->map(fn (string $value) => parse_url($value, PHP_URL_PATH) ?? '')
            ->filter(fn (string $path) => preg_match('#^/(images|js)/#', $path))
            ->unique();

        $this->assertNotEmpty($paths);

        foreach ($paths as $path) {
            $this->assertFileExists(public_path(ltrim(rawurldecode($path), '/')), "Na {$url} chybí soubor {$path}");
        }
    }

    #[DataProvider('previewPages')]
    public function test_links_on_preview_page_stay_inside_preview(string $url, string $original): void
    {
        Event::factory()->create();
        Document::factory()->create();

        $html = $this->get($url)->getContent();

        // „Původní web" je jediný záměrný odkaz ven z náhledu.
        $html = preg_replace('/<a href="[^"]*">Původní web<\/a>/', '', $html);

        // Jen skutečné href (ne Alpine vazby :href / x-bind:href).
        preg_match_all('/<a\s[^>]*?(?<![:\w-])href="([^"]+)"/', $html, $matches);

        $host = parse_url(url('/'), PHP_URL_HOST);
        // Soubory a služby, které nemají /v2 obdobu (stažení, přílohy akcí, .ics, média galerie).
        $allowed = '#^/(v2(/|$)|stahnout/|akce/soubor/|akce/[^/]+/kalendar\.ics|galerie-media/|images/|dokumenty/)#';

        foreach (array_unique($matches[1]) as $href) {
            $href = html_entity_decode($href);
            $parts = parse_url($href);

            if (isset($parts['scheme']) && ! in_array($parts['scheme'], ['http', 'https'], true)) {
                continue; // tel:, mailto:
            }
            if (isset($parts['host']) && $parts['host'] !== $host) {
                continue; // externí web
            }
            if (! isset($parts['path']) || $parts['path'] === '') {
                continue; // kotva na téže stránce
            }

            $this->assertMatchesRegularExpression($allowed, $parts['path'], "Odkaz {$href} na {$url} vede mimo náhled /v2");
        }

        $this->assertSame(0, preg_match_all('/<a [^>]*wire:navigate/', $html), "Na {$url} je odkaz s wire:navigate");
    }

    #[DataProvider('previewPages')]
    public function test_anchor_links_on_preview_page_point_to_existing_ids(string $url, string $original): void
    {
        $html = $this->get($url)->getContent();
        $homeHtml = $url === '/v2' ? $html : $this->get('/v2')->getContent();
        $idsOn = fn (string $page) => preg_match_all('/\sid="([^"]+)"/', $page, $m) ? $m[1] : [];
        $pageIds = $idsOn($html);
        $homeIds = $idsOn($homeHtml);
        $homePath = parse_url(route('home.v2'), PHP_URL_PATH);
        $pagePath = parse_url(url($url), PHP_URL_PATH);

        preg_match_all('/<a\s[^>]*?(?<![:\w-])href="([^"]*#[^"]+)"/', $html, $matches);

        foreach (array_unique($matches[1]) as $href) {
            $parts = parse_url(html_entity_decode($href));
            $fragment = $parts['fragment'] ?? '';
            $path = $parts['path'] ?? '';

            if ($path === '' || $path === $pagePath) {
                $this->assertContains($fragment, $pageIds, "Kotva {$href} na {$url} nemá cíl na téže stránce");
            } elseif ($path === $homePath) {
                $this->assertContains($fragment, $homeIds, "Kotva {$href} na {$url} nemá cíl na /v2");
            }
        }
    }

    public function test_preview_pages_are_not_in_sitemap(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/v2');
    }

    public function test_pricing_shows_the_same_prices_as_the_live_page(): void
    {
        $this->get('/v2/cenik')->assertOk()->assertSee('Ceník právě aktualizujeme');

        $visible = Price::factory()->create(['title' => 'Judo testovací skupina']);
        $hidden = Price::factory()->hidden()->create(['title' => 'Skrytá položka ceníku']);

        foreach (['/cenik', '/v2/cenik'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee($visible->title)
                ->assertSee($visible->amountLabel())
                ->assertDontSee($hidden->title);
        }
    }

    public function test_downloads_show_the_same_documents_as_the_live_page(): void
    {
        $visible = Document::factory()->create(['title' => 'Přihláška testovací']);
        $external = Document::factory()->external()->create(['title' => 'Externí odkaz testovací']);
        $hidden = Document::factory()->hidden()->create(['title' => 'Skrytý dokument']);

        foreach (['/ke-stazeni', '/v2/ke-stazeni'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee($visible->title)
                ->assertSee($external->title)
                ->assertSee(route('documents.download', $visible), false)
                ->assertDontSee($hidden->title);
        }
    }

    public function test_events_show_the_same_upcoming_and_past_events_as_the_live_page(): void
    {
        file_put_contents($this->attachmentsDir.'/prihlaska.pdf', '%PDF-1.4 test');

        $upcoming = Event::factory()->create([
            'title' => 'Letní soustředění testovací',
            'attachment_path' => 'prihlaska.pdf',
            'attachment_name' => 'Přihláška.pdf',
            'attachment_size' => 2048,
        ]);
        $past = Event::factory()->past()->create(['title' => 'Proběhlý turnaj testovací']);

        foreach (['/akce', '/v2/akce'] as $url) {
            $this->get($url)->assertOk()
                ->assertSee($upcoming->title)
                ->assertSee($past->title)
                ->assertSee(route('events.calendar', $upcoming), false)
                ->assertSee(route('events.attachment', $upcoming), false)
                ->assertSee(route('events.attachment', [$upcoming, 'inline' => 1]), false);
        }

        // Dotaz k akci jde přes dialog layoutu se zprávou, kterou formulář pozná podle předpony.
        $this->get('/v2/akce')->assertSee('data-message="Dotaz k akci', false);
    }

    public function test_gallery_shows_the_same_albums_as_the_live_page(): void
    {
        $album = GalleryAlbum::factory()->create(['title' => 'Album testovací galerie']);

        foreach (['/galerie', '/v2/galerie'] as $url) {
            $this->get($url)->assertOk()->assertSee($album->title);
        }
    }
}
