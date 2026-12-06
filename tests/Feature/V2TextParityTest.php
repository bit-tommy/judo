<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\Price;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Náhled /v2 mění jen vzhled — texty musí zůstat 1:1 jako na živém webu (rozhodnutí
 * klienta, prosinec 2026). Test porovná viditelný text obsahu každé /v2 stránky s její
 * živou předlohou oběma směry a popisky hlavičky a patičky náhledu s textem živé stránky.
 * Hlídá přepsané, zkrácené, doplněné i vypuštěné věty; velmi krátký vymyšlený popisek
 * (slovo, které na živé stránce stojí jinde) projít může — nové texty se proto nepíšou vůbec.
 *
 * Záměrné výjimky:
 * - drobečková navigace živých stránek (nový design ji nemá),
 * - „Původní web" (odkaz náhledu na starý design) a skryté „(otevře se v novém okně)",
 * - názvy písem na /cookies (náhled načítá jiná písma, živá věta by tam nebyla pravdivá).
 */
class V2TextParityTest extends TestCase
{
    use RefreshDatabase;

    /** Věta o písmech na /cookies: živý web → náhled. */
    private const FONT_SENTENCE = ['Noto Serif a Noto Sans', 'Big Shoulders Display a Public Sans'];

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
     * @return array<string, array{string, string, bool}>
     */
    public static function pagesWithDataStates(): array
    {
        $pages = [
            'úvod' => ['/', '/v2'],
            'trenéři' => ['/instruktori', '/v2/instruktori'],
            'tréninky dětí' => ['/treninky-deti', '/v2/treninky-deti'],
            'akce' => ['/akce', '/v2/akce'],
            'ceník' => ['/cenik', '/v2/cenik'],
            'galerie' => ['/galerie', '/v2/galerie'],
            'ke stažení' => ['/ke-stazeni', '/v2/ke-stazeni'],
            'pobyt mistrů' => ['/pobyt-japonskych-mistru', '/v2/pobyt-japonskych-mistru'],
            'cookies' => ['/cookies', '/v2/cookies'],
        ];

        $cases = [];
        foreach ($pages as $name => [$live, $preview]) {
            $cases["{$name} (prázdná databáze)"] = [$live, $preview, false];
            $cases["{$name} (s daty)"] = [$live, $preview, true];
        }

        return $cases;
    }

    #[DataProvider('pagesWithDataStates')]
    public function test_preview_page_has_exactly_the_live_text(string $live, string $preview, bool $seeded): void
    {
        if ($seeded) {
            $this->seedContent();
        }

        $liveNodes = $this->contentTextNodes($this->get($live)->assertOk()->getContent());
        $previewNodes = $this->contentTextNodes($this->get($preview)->assertOk()->getContent());

        $liveNodes = array_map(fn (string $text) => str_replace(self::FONT_SENTENCE[0], self::FONT_SENTENCE[1], $text), $liveNodes);

        $liveText = ' '.implode(' ', $liveNodes).' ';
        $previewText = ' '.implode(' ', $previewNodes).' ';

        // Každý textový uzel musí mít protějšek na druhé stránce, a to tolikrát, kolikrát se opakuje
        // (zachytí i vypuštěný duplicitní blok). Porovnává se proti souvislému textu, protože stejná
        // věta může být v jiném designu rozdělená do jiných prvků (např. <br> v nadpisu).
        $added = $this->unmatched($previewNodes, $liveText);
        $missing = $this->unmatched($liveNodes, $previewText);

        $this->assertSame([], $added, "Na {$preview} je text, který na {$live} není.");
        $this->assertSame([], $missing, "Na {$preview} chybí text, který je na {$live}.");
    }

    public function test_preview_header_and_footer_use_only_live_labels(): void
    {
        $liveText = ' '.implode(' ', $this->textNodes($this->get('/')->getContent(), [])).' ';

        $html = $this->get('/v2')->getContent();
        $chrome = [];
        foreach (['//header[contains(@class, "site-header")]', '//nav[@id="mobile-menu"]', '//footer[contains(@class, "site-footer")]'] as $query) {
            $chrome = [...$chrome, ...$this->textNodes($html, [], $query)];
        }

        $this->assertNotEmpty($chrome);

        $added = array_values(array_filter(
            $chrome,
            fn (string $text) => ! in_array($text, ['Původní web', '☰', '✕'], true) && ! str_contains($liveText, $text),
        ));

        $this->assertSame([], $added, 'Hlavička nebo patička náhledu má text, který živý web nemá.');
    }

    /**
     * Texty z $nodes, které se v $otherText nevyskytují aspoň tolikrát, kolikrát jsou v $nodes.
     *
     * @param  array<int, string>  $nodes
     * @return array<int, string>
     */
    private function unmatched(array $nodes, string $otherText): array
    {
        $unmatched = [];
        foreach (array_count_values($nodes) as $text => $count) {
            if (substr_count($otherText, (string) $text) < $count) {
                $unmatched[] = (string) $text;
            }
        }

        return $unmatched;
    }

    private function seedContent(): void
    {
        file_put_contents($this->attachmentsDir.'/prihlaska.pdf', '%PDF-1.4 test');

        Price::factory()->create(['title' => 'Judo testovací skupina', 'note' => 'Poznámka k ceně']);
        Price::factory()->hidden()->create();
        Document::factory()->create(['title' => 'Přihláška testovací']);
        Document::factory()->external()->create(['title' => 'Externí odkaz testovací']);
        Event::factory()->create([
            'title' => 'Letní soustředění testovací',
            'attachment_path' => 'prihlaska.pdf',
            'attachment_name' => 'Přihláška.pdf',
            'attachment_size' => 2048,
        ]);
        Event::factory()->past()->create(['title' => 'Proběhlý turnaj testovací']);
        GalleryAlbum::factory()->create(['title' => 'Album testovací galerie']);
    }

    /**
     * Viditelný text obsahu stránky: bez hlavičky, navigace, patičky, cookie lišty,
     * formuláře poptávky (sdílená komponenta) a drobečkové navigace.
     *
     * @return array<int, string>
     */
    private function contentTextNodes(string $html): array
    {
        return $this->textNodes($html, [
            '//header[contains(@class, "site-header")]',
            '//nav', '//footer', '//dialog', '//form',
            '//*[@id="cookie-consent"]', '//*[@id="inquiry"]',
            '//*[contains(concat(" ", @class, " "), " cookie-bar ")]',
            '//*[contains(concat(" ", @class, " "), " floating-cta ")]',
            '//*[contains(concat(" ", @class, " "), " breadcrumb ")]',
            '//*[contains(concat(" ", @class, " "), " gp-breadcrumb ")]',
            '//*[contains(concat(" ", @class, " "), " skip-link ")]',
        ]);
    }

    /**
     * Neprázdné textové uzly (normalizované mezery) v rámci $scope bez podstromů $exclude.
     *
     * @param  array<int, string>  $exclude
     * @return array<int, string>
     */
    private function textNodes(string $html, array $exclude, string $scope = '//body'): array
    {
        $document = new DOMDocument;
        libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8">'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        $xpath = new DOMXPath($document);

        $alwaysExcluded = [
            '//script', '//style', '//svg', '//template', '//noscript', '//select',
            '//*[contains(concat(" ", @class, " "), " visually-hidden ")]',
        ];
        foreach ([...$alwaysExcluded, ...$exclude] as $query) {
            foreach (iterator_to_array($xpath->query($query)) as $node) {
                $node->parentNode?->removeChild($node);
            }
        }

        $texts = [];
        foreach (iterator_to_array($xpath->query($scope)) as $root) {
            $this->collectText($root, $texts);
        }

        return $texts;
    }

    /**
     * @param  array<int, string>  $texts
     */
    private function collectText(DOMNode $node, array &$texts): void
    {
        foreach ($node->childNodes as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                $text = trim(preg_replace('/\s+/u', ' ', str_replace("\u{00A0}", ' ', $child->textContent)));
                if ($text !== '' && preg_match('/\p{L}/u', $text)) {
                    $texts[] = $text;
                }
            } elseif ($child instanceof DOMElement) {
                $this->collectText($child, $texts);
            }
        }
    }
}
