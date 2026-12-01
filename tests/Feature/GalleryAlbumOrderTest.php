<?php

namespace Tests\Feature;

use App\Models\GalleryAlbum;
use App\Support\GalleryAlbums;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Galerie (/galerie i náhled /v2/galerie) řadí alba od nejnovějších podle
 * roku a měsíce — alba ze scraperu i alba nahraná přes administraci dohromady.
 */
class GalleryAlbumOrderTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function galleryPages(): array
    {
        return [
            'živá galerie' => ['/galerie'],
            'náhled v2' => ['/v2/galerie'],
        ];
    }

    #[DataProvider('galleryPages')]
    public function test_albums_are_listed_newest_first_by_year_and_month(string $url): void
    {
        // Pořadí ze scraperu je záměrně rozházené; Červen a Červenec se nesmí plést.
        config(['content.gallery.albums' => [
            $this->scraperAlbum('Scraper únor 2026', 'Únor 2026'),
            $this->scraperAlbum('Scraper březen 2025', 'Březen 2025'),
            $this->scraperAlbum('Scraper červen 2024', 'Červen 2024'),
            $this->scraperAlbum('Scraper září 2025', 'Září 2025'),
            $this->scraperAlbum('Scraper červenec 2024', 'Červenec 2024'),
        ]]);

        // Alba z administrace se dřív lepila na konec svého roku.
        GalleryAlbum::factory()->create(['title' => 'Admin září 2026', 'date_label' => 'Září 2026', 'year' => 2026]);
        GalleryAlbum::factory()->create(['title' => 'Admin srpen 2026', 'date_label' => 'Srpen 2026', 'year' => 2026]);
        GalleryAlbum::factory()->create(['title' => 'Admin prosinec 2025', 'date_label' => 'Prosinec 2025', 'year' => 2025]);

        $this->get($url)->assertOk()->assertSeeInOrder([
            'Admin září 2026',
            'Admin srpen 2026',
            'Scraper únor 2026',
            'Admin prosinec 2025',
            'Scraper září 2025',
            'Scraper březen 2025',
            'Scraper červenec 2024',
            'Scraper červen 2024',
        ]);
    }

    public function test_albums_from_the_same_month_put_newest_admin_upload_first(): void
    {
        config(['content.gallery.albums' => [
            $this->scraperAlbum('Scraper květen A', 'Květen 2024'),
            $this->scraperAlbum('Scraper květen B', 'Květen 2024'),
        ]]);
        GalleryAlbum::factory()->create(['title' => 'Admin květen starší', 'date_label' => 'Květen 2024', 'year' => 2024]);
        GalleryAlbum::factory()->create(['title' => 'Admin květen novější', 'date_label' => 'Květen 2024', 'year' => 2024]);

        $this->assertSame(
            ['Admin květen novější', 'Admin květen starší', 'Scraper květen A', 'Scraper květen B'],
            array_column(GalleryAlbums::newestFirst(), 'title'),
        );
    }

    public function test_month_is_read_from_czech_date_label(): void
    {
        $this->assertSame(1, GalleryAlbums::month('Leden 2020'));
        $this->assertSame(6, GalleryAlbums::month('Červen 2020'));
        $this->assertSame(7, GalleryAlbums::month('Červenec 2020'));
        $this->assertSame(9, GalleryAlbums::month('září 2020'));
        $this->assertSame(12, GalleryAlbums::month('Prosinec 2020'));
        $this->assertSame(0, GalleryAlbums::month('2020'));
        $this->assertSame(0, GalleryAlbums::month(''));
    }

    public function test_real_scraper_albums_are_ordered_by_month_within_each_year(): void
    {
        $keys = array_map(
            fn (array $album) => $album['year'] * 100 + GalleryAlbums::month($album['date']),
            GalleryAlbums::newestFirst(),
        );

        $sorted = $keys;
        rsort($sorted);

        $this->assertNotEmpty($keys);
        $this->assertSame($sorted, $keys);
        $this->assertNotContains(0, array_map(fn (int $key) => $key % 100, $keys), 'Některé album má popisek data, ze kterého nejde přečíst měsíc.');
    }

    /**
     * @return array{slug: string, title: string, date: string, year: int, cats: array<int, string>, photos: int, videos: int, cover: null, data: string}
     */
    private function scraperAlbum(string $title, string $dateLabel): array
    {
        $year = (int) substr($dateLabel, -4);
        $slug = Str::slug($title);

        return [
            'slug' => $slug,
            'title' => $title,
            'date' => $dateLabel,
            'year' => $year,
            'cats' => ['seminare'],
            'photos' => 3,
            'videos' => 0,
            'cover' => null,
            'data' => "/galerie-media/{$year}/{$slug}/album.json",
        ];
    }
}
