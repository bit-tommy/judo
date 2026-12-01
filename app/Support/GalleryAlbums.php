<?php

namespace App\Support;

use App\Models\GalleryAlbum;

/**
 * Alba veřejné galerie (/galerie i náhled /v2/galerie): alba ze scraperu
 * (config/content/gallery.php) + alba nahraná přes administraci (DB),
 * seřazená od nejnovějších.
 *
 * Datum alba je u obou zdrojů popisek „Měsíc RRRR" (např. „Září 2026"),
 * řadí se tedy podle roku a měsíce. Ve stejném měsíci jdou napřed alba
 * z administrace (nejnovější nahrané první), pak alba ze scraperu
 * v pořadí, v jakém je vypsal Rajče.
 */
final class GalleryAlbums
{
    /** Měsíce v popiscích alb (stejný seznam používá administrace galerie). */
    private const MONTHS = [
        'leden' => 1, 'únor' => 2, 'březen' => 3, 'duben' => 4, 'květen' => 5, 'červen' => 6,
        'červenec' => 7, 'srpen' => 8, 'září' => 9, 'říjen' => 10, 'listopad' => 11, 'prosinec' => 12,
    ];

    /**
     * @return array<int, array{slug: string, title: string, date: string, year: int, cats: array<int, string>, photos: int, videos: int, cover: ?string, data: string}>
     */
    public static function newestFirst(): array
    {
        $adminAlbums = GalleryAlbum::query()
            ->orderByDesc('id')
            ->get()
            ->map(fn (GalleryAlbum $album) => $album->toPublicArray());

        // Řazení je stabilní (PHP 8), shodné měsíce si drží pořadí zdrojů.
        return $adminAlbums
            ->concat(config('content.gallery.albums', []))
            ->sortByDesc(fn (array $album) => (int) $album['year'] * 100 + self::month($album['date'] ?? ''))
            ->values()
            ->all();
    }

    /**
     * Číslo měsíce z popisku „Měsíc RRRR"; neznámý popisek = 0 (album jde na konec svého roku).
     */
    public static function month(string $dateLabel): int
    {
        $firstWord = mb_strtolower((string) strtok(trim($dateLabel), ' '));

        return self::MONTHS[$firstWord] ?? 0;
    }
}
