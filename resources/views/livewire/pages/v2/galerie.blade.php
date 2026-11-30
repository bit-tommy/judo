<?php

use Livewire\Volt\Component;
use Livewire\Attributes\{Layout, Title};

/*
 * Galerie v novém designu (náhled /v2/galerie). PHP část i klientský skript jsou
 * shodné se živou stránkou pages/gallery-page — mění se layout, markup a CSS.
 * Jediná změna ve skriptu: zámek stránky pod overlayem/lightboxem jde přes
 * window.__inertAllExcept / __releaseInert z layoutu cinematic (zastaví i Lenis).
 * Wrapper si drží třídu .galerie-page — skript podle ní hledá všechny prvky.
 */
new #[Layout('components.layouts.cinematic', [
    'metaDescription' => 'Fotogalerie a videa Judo Clubu Raion-ryu – semináře, soustředění, tábory, závody, ukázky a pobyty japonských mistrů od roku 2010.',
])]
#[Title('Galerie | Judo Club Raion-ryu')]
class extends Component {
    public function with(): array
    {
        $g = config('content.gallery', ['categories' => [], 'albums' => []]);

        // Alba ze scraperu (config) + alba nahraná přes administraci (DB).
        // Obě sady mají identický tvar pole, klientský JS se nemění.
        $albums = collect($g['albums'])
            ->concat(\App\Models\GalleryAlbum::query()->get()->map(fn ($a) => $a->toPublicArray()))
            ->sortByDesc('year')
            ->values()
            ->all();

        // Counts for the filter chips (computed server-side).
        $catCounts = [];
        foreach ($g['categories'] as $slug => $label) {
            $catCounts[$slug] = collect($albums)->filter(fn ($a) => in_array($slug, $a['cats']))->count();
        }
        $years = collect($albums)->pluck('year')->filter()->unique()->sortDesc()->values();

        return [
            'categories'  => $g['categories'],
            'catCounts'   => $catCounts,
            'albums'      => $albums,
            'years'       => $years,
            'totalAlbums' => count($albums),
            'totalPhotos' => collect($albums)->sum('photos'),
            'totalVideos' => collect($albums)->sum('videos'),
        ];
    }
}; ?>

<div class="galerie-page v2-galerie">
<style>
  /* ─── Stránka „Galerie" (v2) — scopováno pod .v2-galerie. Třídy gp-* a id gp-* čte skript,
     proto zůstávají; mění se jen jejich vzhled (tokeny layoutu cinematic). ─── */
  .v2-galerie svg, .v2-galerie img { display: block; }
  .v2-galerie [x-cloak] { display: none !important; }

  /* ─── ZÁHLAVÍ: čísla galerie ─── */
  .v2-galerie .v2-gp-stats { display: flex; flex-wrap: wrap; gap: 20px 56px; margin-top: 36px; padding-top: 24px; border-top: 1px solid var(--rule); }
  .v2-galerie .gp-stat-num { font-family: var(--display); font-size: clamp(32px, 3.6vw, 44px); font-weight: 800; line-height: 1; color: var(--ink); }
  .v2-galerie .gp-stat-label { font-size: 13px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--ink-mid); margin-top: 6px; }

  /* ─── FILTRY (lepí pod hlavičkou) ─── */
  .v2-galerie .gp-filterbar {
    position: sticky; top: var(--header-h); z-index: 80;
    background: rgba(247,244,239,.94); backdrop-filter: blur(12px);
    border-block: 1px solid var(--rule);
  }
  .v2-galerie .gp-filterbar-inner { display: flex; align-items: center; justify-content: space-between; gap: 12px 24px; flex-wrap: wrap; padding-block: 12px; }
  .v2-galerie .gp-filters { display: flex; align-items: center; gap: 12px 28px; flex-wrap: wrap; }
  .v2-galerie .gp-filter-group { display: flex; align-items: center; gap: 8px; }
  .v2-galerie .gp-filter-label { font-size: 12px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--ink-mid); margin-right: 4px; }
  .v2-galerie .gp-fbtn, .v2-galerie .gp-dd-trigger {
    font-family: var(--sans); font-size: 13px; font-weight: 600; letter-spacing: .03em;
    color: var(--ink-mid); background: transparent; border: 1px solid var(--rule);
    padding: 9px 16px; cursor: pointer; line-height: 1;
    transition: color .12s ease-out, background-color .12s ease-out, border-color .12s ease-out;
  }
  .v2-galerie .gp-fbtn.active { color: var(--bg); background: var(--ink); border-color: var(--ink); }
  .v2-galerie .gp-dd { position: relative; }
  .v2-galerie .gp-dd-trigger { display: inline-flex; align-items: center; justify-content: space-between; gap: 10px; min-width: 170px; }
  .v2-galerie .gp-dd-trigger.active { color: #fff; background: var(--accent); border-color: var(--accent); }
  .v2-galerie .gp-dd-caret { font-size: 9px; line-height: 1; transition: rotate 200ms var(--ease-out); }
  .v2-galerie .gp-dd-trigger[aria-expanded="true"] .gp-dd-caret { rotate: 180deg; }
  .v2-galerie .gp-dd-menu {
    position: absolute; top: calc(100% + 6px); left: 0; z-index: 50;
    background: var(--bg); border: 1px solid var(--ink); box-shadow: 0 16px 40px rgba(16,13,10,.18);
    padding: 6px; min-width: 260px; max-height: 60vh; overflow-y: auto;
  }
  .v2-galerie .gp-dd-menu--years { display: grid; grid-template-columns: repeat(3, 1fr); gap: 2px; min-width: 220px; }
  .v2-galerie .gp-dd-item {
    display: flex; align-items: center; justify-content: space-between; gap: 12px; width: 100%;
    font-family: var(--sans); font-size: 14px; color: var(--ink-mid); background: transparent; border: none;
    padding: 10px 12px; cursor: pointer; text-align: left;
    transition: background-color .12s ease-out, color .12s ease-out;
  }
  .v2-galerie .gp-dd-menu--years .gp-dd-item { justify-content: center; font-family: var(--display); font-weight: 800; font-size: 18px; }
  .v2-galerie .gp-dd-item.active { background: var(--accent); color: #fff; }
  .v2-galerie .gp-dd-item-count { font-size: 12px; opacity: .6; font-variant-numeric: tabular-nums; }
  .v2-galerie .gp-jump {
    display: inline-flex; align-items: center; gap: 8px; line-height: 1;
    font-family: var(--sans); font-size: 13px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase;
    color: #fff; background: var(--accent); border: 2px solid var(--accent); padding: 9px 18px; cursor: pointer;
    transition: background-color .12s ease-out, border-color .12s ease-out;
  }
  @media (hover: hover) and (pointer: fine) {
    .v2-galerie .gp-fbtn:not(.active):hover, .v2-galerie .gp-dd-trigger:not(.active):hover { color: var(--ink); border-color: var(--ink); }
    .v2-galerie .gp-dd-item:not(.active):hover { background: var(--bg-alt); color: var(--accent-muted); }
    .v2-galerie .gp-jump:hover { background: var(--accent-muted); border-color: var(--accent-muted); }
  }

  /* Tlačítko nahoru */
  .v2-galerie .gp-totop {
    position: fixed; bottom: 24px; right: 24px; z-index: 95;
    width: 46px; height: 46px; display: flex; align-items: center; justify-content: center;
    background: var(--ink-black); color: #fff; border: 1px solid rgba(255,255,255,.16); cursor: pointer;
    opacity: 0; visibility: hidden; translate: 0 8px;
    transition: opacity 200ms var(--ease-out), translate 200ms var(--ease-out), visibility 200ms, background-color .12s ease-out;
  }
  .v2-galerie .gp-totop.show { opacity: 1; visibility: visible; translate: 0 0; }

  /* ─── MŘÍŽKA ALB ─── */
  .v2-galerie .gp-gallery { padding-block: 56px 96px; }
  .v2-galerie .gp-empty { text-align: center; padding: 80px 20px; font-family: var(--display); font-size: 26px; font-weight: 800; text-transform: uppercase; color: var(--ink-mid); }
  .v2-galerie .gp-grid[data-layout="classic"] { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 44px 32px; }
  .v2-galerie .gp-grid[data-layout="classic"] .gp-cover { aspect-ratio: 4/3; }
  .v2-galerie .gp-grid[data-layout="classic"] .gp-cover img { width: 100%; height: 100%; object-fit: cover; }
  .v2-galerie .gp-grid[data-layout="mozaika"] { column-count: 3; column-gap: 32px; }
  .v2-galerie .gp-grid[data-layout="mozaika"] .gp-album { break-inside: avoid; margin-bottom: 40px; width: 100%; }
  .v2-galerie .gp-grid[data-layout="mozaika"] .gp-cover img { width: 100%; height: auto; }

  .v2-galerie .gp-album { display: block; width: 100%; padding: 0; text-align: left; background: transparent; border: none; cursor: pointer; font-family: var(--sans); color: inherit; }
  .v2-galerie .gp-album:focus-visible { outline-offset: 4px; }
  .v2-galerie .gp-cover { position: relative; overflow: hidden; width: 100%; background: var(--bg-alt); border: 1px solid transparent; transition: border-color .12s ease-out; }
  .v2-galerie .gp-cover img { transition: scale 600ms var(--ease-out-expo); }
  .v2-galerie .gp-cat {
    position: absolute; top: 0; left: 0; z-index: 3;
    font-size: 11px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase;
    color: #fff; background: var(--accent); padding: 6px 11px;
  }
  .v2-galerie .gp-count, .v2-galerie .gp-vflag {
    position: absolute; bottom: 0; z-index: 3; display: flex; align-items: center; gap: 7px;
    background: var(--ink-black); color: var(--bg);
    font-family: var(--display); font-size: 16px; font-weight: 800; letter-spacing: .03em; line-height: 1; padding: 7px 10px;
  }
  .v2-galerie .gp-count { left: 0; }
  .v2-galerie .gp-vflag { right: 0; background: var(--accent); color: #fff; }
  .v2-galerie .gp-meta { padding: 16px 0 0; border-top: 0; }
  .v2-galerie .gp-title {
    font-family: var(--display); font-size: clamp(19px, 1.7vw, 22px); font-weight: 800; text-transform: uppercase;
    line-height: 1.1; color: var(--ink); transition: color .12s ease-out; overflow-wrap: anywhere;
  }
  .v2-galerie .gp-date { font-size: 13px; color: var(--ink-mid); margin-top: 6px; }
  @media (hover: hover) and (pointer: fine) {
    .v2-galerie .gp-album:hover .gp-cover { border-color: var(--accent); }
    .v2-galerie .gp-album:hover .gp-cover img { scale: 1.04; }
    .v2-galerie .gp-album:hover .gp-title { color: var(--accent-muted); }
    .v2-galerie .gp-totop:hover { background: var(--accent); }
  }

  /* ─── VIDEA ─── */
  .v2-galerie .gp-videos { background: var(--bg-alt); scroll-margin-top: 72px; }
  .v2-galerie .gp-videos-lead { font-size: 17px; line-height: 1.7; color: var(--ink-mid); max-width: 62ch; margin: 16px 0 48px; }
  .v2-galerie .gp-vgrid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
  .v2-galerie .gp-vcard { display: flex; flex-direction: column; padding: 0; text-align: left; background: var(--bg); border: 1px solid var(--rule); cursor: pointer; font-family: var(--sans); color: inherit; transition: border-color .12s ease-out; }
  .v2-galerie .gp-vthumb { position: relative; aspect-ratio: 16/9; overflow: hidden; background: var(--ink-black); }
  .v2-galerie .gp-vthumb img { width: 100%; height: 100%; object-fit: cover; opacity: .85; transition: opacity 200ms var(--ease-out), scale 600ms var(--ease-out-expo); }
  .v2-galerie .gp-vplay { position: absolute; inset: 0; z-index: 2; display: flex; align-items: center; justify-content: center; }
  .v2-galerie .gp-vplay span { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; background: var(--accent); transition: scale 200ms var(--ease-out); }
  .v2-galerie .gp-vbody { padding: 18px 20px 22px; }
  .v2-galerie .gp-vtitle { font-family: var(--display); font-size: 19px; font-weight: 800; text-transform: uppercase; line-height: 1.12; color: var(--ink); }
  .v2-galerie .gp-vdate { font-size: 13px; color: var(--ink-mid); margin-top: 6px; }
  .v2-galerie .gp-videos-more { margin-top: 48px; display: flex; justify-content: center; }
  @media (hover: hover) and (pointer: fine) {
    .v2-galerie .gp-vcard:hover { border-color: var(--accent); }
    .v2-galerie .gp-vcard:hover .gp-vthumb img { opacity: 1; scale: 1.04; }
    .v2-galerie .gp-vcard:hover .gp-vplay span { scale: 1.08; }
  }

  /* ─── OVERLAY (album) + LIGHTBOX (foto/video) — leží uvnitř .galerie-page, skript je tam hledá ─── */
  .v2-galerie .gp-overlay, .v2-galerie .gp-lightbox { position: fixed; inset: 0; display: none; }
  .v2-galerie .gp-overlay { z-index: 1000; background: rgba(16,13,10,.97); flex-direction: column; overflow: hidden; color: var(--bg); }
  .v2-galerie .gp-overlay.open, .v2-galerie .gp-lightbox.open { display: flex; }
  @media (prefers-reduced-motion: no-preference) {
    .v2-galerie .gp-overlay.open, .v2-galerie .gp-lightbox.open { animation: v2-gp-in 240ms var(--ease-out) both; }
    @keyframes v2-gp-in { from { opacity: 0; } }
  }
  .v2-galerie .gp-ov-header {
    display: flex; align-items: flex-start; justify-content: space-between; gap: 24px; flex-shrink: 0;
    padding: 26px max(24px, calc((100% - 1240px) / 2)) 22px; border-bottom: 1px solid rgba(247,244,239,.12);
  }
  .v2-galerie .gp-ov-eyebrow { font-size: 12px; font-weight: 700; letter-spacing: .07em; text-transform: uppercase; color: #E8B3AE; margin-bottom: 10px; }
  .v2-galerie .gp-ov-title { font-family: var(--display); font-size: clamp(24px, 3vw, 36px); font-weight: 800; text-transform: uppercase; line-height: 1.05; color: var(--bg); }
  .v2-galerie .gp-ov-sub { font-size: 13px; color: rgba(247,244,239,.6); margin-top: 8px; }
  .v2-galerie .gp-close, .v2-galerie .gp-lb-close {
    width: 44px; height: 44px; flex-shrink: 0; cursor: pointer; font-size: 20px; line-height: 1;
    background: transparent; border: 1px solid rgba(247,244,239,.25); color: rgba(247,244,239,.8);
    transition: border-color .12s ease-out, color .12s ease-out, background-color .12s ease-out;
  }
  .v2-galerie .gp-ov-thumbs {
    flex: 1 1 auto; min-height: 0; overflow-y: auto; overscroll-behavior: contain;
    padding: 30px max(24px, calc((100% - 1240px) / 2)) 56px;
    display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 10px; align-content: start;
  }
  /* Poměr 4:3 přes padding-bottom — <button> v gridu ignoruje aspect-ratio. */
  .v2-galerie .gp-ov-thumb {
    position: relative; display: block; width: 100%; height: 0; padding: 0 0 75% 0;
    border: none; cursor: pointer; overflow: hidden; background: #2a2723;
    outline: 2px solid transparent; outline-offset: -2px; transition: outline-color .12s ease-out;
  }
  .v2-galerie .gp-ov-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
  .v2-galerie .gp-ov-thumb:focus-visible { outline-color: #fff; }
  .v2-galerie .gp-ov-thumb .gp-ov-vbadge { position: absolute; inset: 0; z-index: 2; display: flex; align-items: center; justify-content: center; }
  .v2-galerie .gp-ov-thumb .gp-ov-vbadge span { width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; background: var(--accent); }
  .v2-galerie .gp-ov-loading { grid-column: 1 / -1; padding: 40px; text-align: center; font-family: var(--display); font-size: 22px; font-weight: 800; text-transform: uppercase; color: rgba(247,244,239,.55); }

  .v2-galerie .gp-lightbox { z-index: 1100; background: rgba(10,8,6,.985); align-items: center; justify-content: center; }
  .v2-galerie .gp-lb-stage { max-width: min(90vw, 1400px); max-height: 82vh; display: flex; align-items: center; justify-content: center; }
  .v2-galerie .gp-lb-stage img, .v2-galerie .gp-lb-stage video { max-width: min(90vw, 1400px); max-height: 82vh; width: auto; height: auto; background: #000; }
  .v2-galerie .gp-lb-caption { position: fixed; bottom: 24px; left: 50%; translate: -50% 0; max-width: 80vw; text-align: center; color: rgba(247,244,239,.65); }
  .v2-galerie .gp-lb-counter { display: inline-block; font-family: var(--display); font-size: 18px; font-weight: 800; letter-spacing: .03em; color: #fff; background: var(--accent); padding: 4px 10px; }
  .v2-galerie .gp-lb-info { font-size: 13px; margin-top: 8px; }
  .v2-galerie .gp-lb-arrow {
    position: fixed; top: 50%; translate: 0 -50%; width: 56px; height: 56px;
    display: flex; align-items: center; justify-content: center; cursor: pointer;
    background: rgba(247,244,239,.06); border: 1px solid rgba(247,244,239,.2); color: #fff;
    transition: background-color .12s ease-out, border-color .12s ease-out;
  }
  .v2-galerie .gp-lb-prev { left: 32px; }
  .v2-galerie .gp-lb-next { right: 32px; }
  .v2-galerie .gp-lb-close { position: fixed; top: 24px; right: 32px; z-index: 2; }
  @media (hover: hover) and (pointer: fine) {
    .v2-galerie .gp-close:hover, .v2-galerie .gp-lb-close:hover { border-color: var(--accent); background: var(--accent); color: #fff; }
    .v2-galerie .gp-ov-thumb:hover { outline-color: var(--accent); }
    .v2-galerie .gp-lb-arrow:hover { background: var(--accent); border-color: var(--accent); }
  }

  @media (max-width: 1100px) {
    .v2-galerie .gp-grid[data-layout="classic"] { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .v2-galerie .gp-grid[data-layout="mozaika"] { column-count: 2; }
    .v2-galerie .gp-vgrid { grid-template-columns: 1fr 1fr; }
  }
  @media (max-width: 760px) {
    /* Na telefonu by lepicí lišta (tři řádky) zabrala čtvrtinu obrazovky — odroluje se. */
    .v2-galerie .gp-filterbar { position: static; }
    .v2-galerie .v2-gp-stats { gap: 16px 32px; }
    .v2-galerie .gp-gallery { padding-block: 40px 64px; }
    .v2-galerie .gp-grid[data-layout="classic"] { grid-template-columns: 1fr; gap: 36px; }
    .v2-galerie .gp-grid[data-layout="mozaika"] { column-count: 1; }
    .v2-galerie .gp-vgrid { grid-template-columns: 1fr; }
    .v2-galerie .gp-dd-trigger { min-width: 0; }
    .v2-galerie .gp-ov-thumbs { grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); }
    .v2-galerie .gp-lb-arrow { width: 44px; height: 44px; }
    .v2-galerie .gp-lb-prev { left: 12px; }
    .v2-galerie .gp-lb-next { right: 12px; }
    .v2-galerie .gp-lb-close { right: 12px; top: 12px; }
  }
</style>

{{-- ─── ZÁHLAVÍ ─── --}}
<header class="page-head">
  <div class="frame">
    <div class="section-eyebrow">Fotogalerie &amp; videa</div>
    <h1>Galerie z akcí</h1>
    <p class="page-lead">Semináře, soustředění, tábory, závody a ukázky bojových umění — i pobyty japonských mistrů u nás. Vyberte album a prolistujte fotky, nebo se podívejte na videa z tatami.</p>
    <div class="v2-gp-stats">
      <div><div class="gp-stat-num">{{ $totalAlbums }}</div><div class="gp-stat-label">Alb</div></div>
      <div><div class="gp-stat-num">{{ number_format($totalPhotos, 0, ',', ' ') }}</div><div class="gp-stat-label">Fotografií</div></div>
      <div><div class="gp-stat-num">{{ $totalVideos }}</div><div class="gp-stat-label">Videí</div></div>
      <div><div class="gp-stat-num">2010</div><div class="gp-stat-label">Od roku</div></div>
    </div>
  </div>
</header>

{{-- ─── FILTRY ─── --}}
<div class="gp-filterbar">
  <div class="gp-filterbar-inner frame">
    <div class="gp-filters">
      {{-- Kategorie --}}
      <div class="gp-filter-group" id="gp-filter-cats">
        <span class="gp-filter-label">Kategorie</span>
        <button type="button" class="gp-fbtn active" data-cat="all">Vše</button>
        <div class="gp-dd" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
          <button type="button" class="gp-dd-trigger" @click="open = !open" :aria-expanded="open.toString()">
            <span id="gp-cat-current">Vyberte kategorii</span>
            <span class="gp-dd-caret" aria-hidden="true">▾</span>
          </button>
          <div class="gp-dd-menu" x-show="open" x-cloak x-transition.opacity.duration.150ms @click="open = false">
            @foreach($categories as $slug => $label)
              @if(($catCounts[$slug] ?? 0) > 0)
                <button type="button" class="gp-dd-item" data-cat="{{ $slug }}">
                  <span>{{ $label }}</span><span class="gp-dd-item-count">{{ $catCounts[$slug] }}</span>
                </button>
              @endif
            @endforeach
          </div>
        </div>
      </div>
      {{-- Rok --}}
      <div class="gp-filter-group" id="gp-filter-years">
        <span class="gp-filter-label">Rok</span>
        <button type="button" class="gp-fbtn active" data-year="all">Vše</button>
        <div class="gp-dd" x-data="{ open: false }" @click.outside="open = false" @keydown.escape="open = false">
          <button type="button" class="gp-dd-trigger" @click="open = !open" :aria-expanded="open.toString()">
            <span id="gp-year-current">Vyberte rok</span>
            <span class="gp-dd-caret" aria-hidden="true">▾</span>
          </button>
          <div class="gp-dd-menu gp-dd-menu--years" x-show="open" x-cloak x-transition.opacity.duration.150ms @click="open = false">
            @foreach($years as $y)
              <button type="button" class="gp-dd-item" data-year="{{ $y }}">{{ $y }}</button>
            @endforeach
          </div>
        </div>
      </div>
    </div>
    <button type="button" class="gp-jump" id="gp-videos-jump">
      Videa
      <svg width="14" height="14" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 4v12M5 11l5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
  </div>
</div>

{{-- ─── ALBA ─── --}}
<section class="gp-gallery frame">
  <div class="gp-grid" id="gp-grid" data-layout="classic">
    @foreach($albums as $i => $a)
      <button class="gp-album"
              data-idx="{{ $i }}"
              data-cats="{{ implode(' ', $a['cats']) }}"
              data-year="{{ $a['year'] }}"
              data-src="{{ $a['data'] }}"
              data-title="{{ $a['title'] }}"
              data-cat="{{ $categories[$a['cats'][0]] ?? '' }}"
              data-sub="{{ $a['date'] }} · {{ $a['photos'] }} fotografií{{ $a['videos'] > 0 ? ' · ' . $a['videos'] . ' videí' : '' }}">
        <div class="gp-cover">
          @if($a['cover'])
            <img src="{{ $a['cover'] }}" alt="{{ $a['title'] }}" loading="lazy">
          @endif
          @if($categories[$a['cats'][0]] ?? false)
            <span class="gp-cat">{{ $categories[$a['cats'][0]] }}</span>
          @endif
          <span class="gp-count">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true"><rect x="1" y="2.5" width="12" height="9" stroke="currentColor" stroke-width="1.2"/><circle cx="4.6" cy="5.6" r="1.1" fill="currentColor"/><path d="M2 11l3.2-3 2.3 2 2.4-2.6L12 11" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round"/></svg>
            {{ $a['photos'] }}
          </span>
          @if($a['videos'] > 0)
            <span class="gp-vflag">▶ {{ $a['videos'] }}</span>
          @endif
        </div>
        <div class="gp-meta">
          <div class="gp-title">{{ $a['title'] }}</div>
          <div class="gp-date">{{ $a['date'] }}</div>
        </div>
      </button>
    @endforeach
  </div>
  <div class="gp-empty" id="gp-empty" style="display:none;">Pro zvolený filtr nejsou žádná alba.</div>
</section>

{{-- ─── VIDEA ─── --}}
<section class="gp-videos section">
  <div class="frame">
    <div class="section-eyebrow" data-reveal>Videogalerie</div>
    <h2 class="section-title" data-reveal>Videa z tréninků,<br>seminářů a soutěží</h2>
    <p class="gp-videos-lead" data-reveal>Záběry z ukázek, seminářů s japonskými mistry, táborů a závodů. Celkem {{ $totalVideos }} videí — klikněte pro přehrání.</p>
    <div class="gp-vgrid" id="gp-vgrid"></div>
    <div class="gp-videos-more" id="gp-videos-more" style="display:none;">
      <button class="btn-ghost gp-more-btn" id="gp-more-btn">Načíst další videa</button>
    </div>
  </div>
</section>

{{-- ─── OVERLAY: album → mřížka náhledů ─── --}}
<div class="gp-overlay" id="gp-overlay" aria-hidden="true">
  <div class="gp-ov-header">
    <div>
      <div class="gp-ov-eyebrow" id="gp-ov-eyebrow"></div>
      <div class="gp-ov-title" id="gp-ov-title"></div>
      <div class="gp-ov-sub" id="gp-ov-sub"></div>
    </div>
    <button class="gp-close" id="gp-ov-close" aria-label="Zavřít album">✕</button>
  </div>
  <div class="gp-ov-thumbs" id="gp-ov-thumbs"></div>
</div>

{{-- ─── LIGHTBOX: foto/video ─── --}}
<div class="gp-lightbox" id="gp-lightbox" aria-hidden="true">
  <button class="gp-lb-close" id="gp-lb-close" aria-label="Zavřít">✕</button>
  <button class="gp-lb-arrow gp-lb-prev" id="gp-lb-prev" aria-label="Předchozí">
    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M12.5 4L6.5 10l6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </button>
  <div class="gp-lb-stage" id="gp-lb-stage"></div>
  <button class="gp-lb-arrow gp-lb-next" id="gp-lb-next" aria-label="Další">
    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M7.5 4l6 6-6 6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
  </button>
  <div class="gp-lb-caption">
    <div class="gp-lb-counter" id="gp-lb-counter"></div>
    <div class="gp-lb-info" id="gp-lb-info"></div>
  </div>
</div>

{{-- ─── ZPĚT NAHORU ─── --}}
<button class="gp-totop" id="gp-totop" aria-label="Nahoru na začátek">
  <svg width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 16V4M5 9l5-5 5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
</button>

@verbatim
<script>
(function () {
  if (window.__galerieInit) return;        // jen jednou (Livewire SPA navigace)
  window.__galerieInit = true;

  const $ = (s, r = document) => r.querySelector(s);
  const root = () => document.querySelector('.galerie-page');

  let curCat = 'all', curYear = 'all';
  const albumCache = {};          // src -> {photos, videos, title, date}
  let lbMedia = [];               // aktuální sada v lightboxu
  let lbIndex = 0;
  let lbContext = '';             // 'album' | 'videos'

  /* ─── ZÁMEK STRÁNKY (v2) ───
     Layout cinematic: __inertAllExcept zamkne body i Lenis (jinak by kolečko rolovalo stránkou
     za overlayem) a zbytek stránky skryje asistivním technologiím. Otevřený je vždy jen horní
     panel (lightbox nad overlayem) — proto se zámek před přepnutím uvolní a nastaví znovu. */
  function lockPage(el) {
    if (window.__inertAllExcept) { if (window.__releaseInert) window.__releaseInert(); window.__inertAllExcept(el); }
    else document.body.style.overflow = 'hidden';
  }
  function unlockPage() {
    if (window.__releaseInert) window.__releaseInert();
    else document.body.style.overflow = '';
  }

  /* ─── FILTRY (dropdowny + stav v URL) ─── */
  function applyFilters() {
    const r = root(); if (!r) return;
    let shown = 0;
    r.querySelectorAll('.gp-album').forEach(card => {
      const cats = (card.dataset.cats || '').split(' ');
      const okCat  = curCat === 'all' || cats.includes(curCat);
      const okYear = curYear === 'all' || card.dataset.year === curYear;
      const vis = okCat && okYear;
      card.style.display = vis ? '' : 'none';
      if (vis) shown++;
    });
    const empty = $('#gp-empty', r);
    if (empty) empty.style.display = shown ? 'none' : 'block';
  }
  function setCat(slug, updateURL = true) {
    const r = root(); const grp = $('#gp-filter-cats', r);
    curCat = slug && slug !== 'all' && grp.querySelector(`.gp-dd-item[data-cat="${slug}"]`) ? slug : 'all';
    grp.querySelector('.gp-fbtn').classList.toggle('active', curCat === 'all');
    let label = 'Vyberte kategorii';
    grp.querySelectorAll('.gp-dd-item').forEach(it => {
      const on = it.dataset.cat === curCat;
      it.classList.toggle('active', on);
      if (on) label = it.querySelector('span').textContent;
    });
    grp.querySelector('.gp-dd-trigger').classList.toggle('active', curCat !== 'all');
    $('#gp-cat-current', r).textContent = curCat === 'all' ? 'Vyberte kategorii' : label;
    applyFilters(); if (updateURL) syncURL();
  }
  function setYear(val, updateURL = true) {
    const r = root(); const grp = $('#gp-filter-years', r); val = String(val || 'all');
    curYear = val !== 'all' && grp.querySelector(`.gp-dd-item[data-year="${val}"]`) ? val : 'all';
    grp.querySelector('.gp-fbtn').classList.toggle('active', curYear === 'all');
    grp.querySelectorAll('.gp-dd-item').forEach(it => it.classList.toggle('active', it.dataset.year === curYear));
    grp.querySelector('.gp-dd-trigger').classList.toggle('active', curYear !== 'all');
    $('#gp-year-current', r).textContent = curYear === 'all' ? 'Vyberte rok' : curYear;
    applyFilters(); if (updateURL) syncURL();
  }
  function syncURL() {
    const p = new URLSearchParams();
    if (curCat !== 'all') p.set('kategorie', curCat);
    if (curYear !== 'all') p.set('rok', curYear);
    const qs = p.toString();
    history.replaceState(null, '', qs ? location.pathname + '?' + qs : location.pathname);
  }
  function fromURL() {
    const p = new URLSearchParams(location.search);
    setCat(p.get('kategorie') || 'all', false);
    setYear(p.get('rok') || 'all', false);
  }
  function wireFilters() {
    const r = root();
    $('#gp-filter-cats', r).addEventListener('click', e => {
      const b = e.target.closest('[data-cat]'); if (b) setCat(b.dataset.cat);
    });
    $('#gp-filter-years', r).addEventListener('click', e => {
      const b = e.target.closest('[data-year]'); if (b) setYear(b.dataset.year);
    });
  }

  /* ─── ALBUM OVERLAY ─── */
  async function openAlbum(card) {
    const r = root();
    const src = card.dataset.src;
    $('#gp-ov-eyebrow', r).textContent = card.dataset.cat || '';
    $('#gp-ov-title', r).textContent = card.dataset.title || '';
    $('#gp-ov-sub', r).textContent = card.dataset.sub || '';
    const wrap = $('#gp-ov-thumbs', r);
    wrap.innerHTML = '<div class="gp-ov-loading">Načítám fotky…</div>';
    openOverlay();

    let data = albumCache[src];
    if (!data) {
      try { data = await (await fetch(src)).json(); albumCache[src] = data; }
      catch (e) { wrap.innerHTML = '<div class="gp-ov-loading">Album se nepodařilo načíst.</div>'; return; }
    }
    const media = buildMedia(data);
    wrap.innerHTML = '';
    media.forEach((m, i) => {
      const t = document.createElement('button');
      t.className = 'gp-ov-thumb';
      const img = document.createElement('img');
      img.loading = 'lazy'; img.src = m.poster; img.alt = m.caption || '';
      t.appendChild(img);
      if (m.type === 'video') {
        const b = document.createElement('span'); b.className = 'gp-ov-vbadge';
        b.innerHTML = '<span><svg width="16" height="16" viewBox="0 0 20 20" fill="none"><path d="M7 5l8 5-8 5z" fill="#fff"/></svg></span>';
        t.appendChild(b);
      }
      t.addEventListener('click', () => openLightbox(media, i, 'album', card.dataset.title));
      wrap.appendChild(t);
    });
  }
  function buildMedia(data) {
    const out = [];
    (data.photos || []).forEach(p => out.push({ type: 'img', src: p.f, poster: p.t, caption: p.c || '' }));
    (data.videos || []).forEach(v => out.push({ type: 'video', src: v.s, poster: v.p, caption: v.t || '' }));
    return out;
  }
  function openOverlay() {
    const ov = $('#gp-overlay', root());
    ov.classList.add('open'); ov.setAttribute('aria-hidden', 'false');
    lockPage(ov);
  }
  function closeOverlay() {
    const ov = $('#gp-overlay', root());
    ov.classList.remove('open'); ov.setAttribute('aria-hidden', 'true');
    if (!$('#gp-lightbox', root()).classList.contains('open')) unlockPage();
  }

  /* ─── LIGHTBOX ─── */
  function openLightbox(media, index, context, label) {
    lbMedia = media; lbIndex = index; lbContext = label || '';
    renderLightbox();
    const lb = $('#gp-lightbox', root());
    lb.classList.add('open'); lb.setAttribute('aria-hidden', 'false');
    lockPage(lb);
  }
  function renderLightbox() {
    const r = root();
    const m = lbMedia[lbIndex];
    const stage = $('#gp-lb-stage', r);
    stage.innerHTML = '';
    if (m.type === 'video') {
      const v = document.createElement('video');
      v.src = m.src; v.controls = true; v.autoplay = true; v.playsInline = true; v.poster = m.poster || '';
      stage.appendChild(v);
    } else {
      const img = document.createElement('img');
      img.src = m.src; img.alt = m.caption || '';
      stage.appendChild(img);
    }
    $('#gp-lb-counter', r).textContent = (lbIndex + 1) + ' / ' + lbMedia.length;
    $('#gp-lb-info', r).textContent = [lbContext, m.caption].filter(Boolean).join(' — ');
    const single = lbMedia.length < 2;
    $('#gp-lb-prev', r).style.display = single ? 'none' : '';
    $('#gp-lb-next', r).style.display = single ? 'none' : '';
  }
  function lbStep(d) {
    if (!lbMedia.length) return;
    lbIndex = (lbIndex + d + lbMedia.length) % lbMedia.length;
    renderLightbox();
  }
  function closeLightbox() {
    const lb = $('#gp-lightbox', root());
    const v = lb.querySelector('video'); if (v) v.pause();
    lb.classList.remove('open'); lb.setAttribute('aria-hidden', 'true');
    const ov = $('#gp-overlay', root());
    if (ov.classList.contains('open')) lockPage(ov); else unlockPage();
  }

  /* ─── VIDEA (sekce) ─── */
  let allVideos = [], vShown = 0;
  const V_BATCH = 24;
  async function initVideos() {
    const r = root(); const grid = $('#gp-vgrid', r); if (!grid) return;
    try { allVideos = await (await fetch('/galerie-media/videos.json')).json(); }
    catch (e) { grid.innerHTML = ''; return; }
    renderVideoBatch();
    $('#gp-more-btn', r).addEventListener('click', renderVideoBatch);
  }
  function renderVideoBatch() {
    const r = root(); const grid = $('#gp-vgrid', r);
    const slice = allVideos.slice(vShown, vShown + V_BATCH);
    slice.forEach((v, k) => {
      const idx = vShown + k;
      const card = document.createElement('button');
      card.className = 'gp-vcard';
      card.innerHTML =
        '<div class="gp-vthumb"><img loading="lazy" src="' + v.p + '" alt="">' +
        '<span class="gp-vplay"><span><svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M7 5l8 5-8 5z" fill="#fff"/></svg></span></span></div>' +
        '<div class="gp-vbody"><div class="gp-vtitle">' + escapeHtml(v.t || v.a) + '</div>' +
        '<div class="gp-vdate">' + escapeHtml(v.a) + (v.y ? ' · ' + v.y : '') + '</div></div>';
      card.addEventListener('click', () => {
        const media = allVideos.map(x => ({ type: 'video', src: x.s, poster: x.p, caption: x.t || x.a }));
        openLightbox(media, idx, 'videos', 'Videogalerie');
      });
      grid.appendChild(card);
    });
    vShown += slice.length;
    $('#gp-videos-more', r).style.display = vShown < allVideos.length ? 'flex' : 'none';
  }
  function escapeHtml(s) { return (s || '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c])); }

  /* ─── WIRE UP (per stránku / DOM) ─── */
  function init() {
    const r = root(); if (!r || r.dataset.ready) return; r.dataset.ready = '1';
    wireFilters();
    fromURL();                                   // stav filtrů z URL (sdílení odkazem)
    r.querySelectorAll('.gp-album').forEach(card =>
      card.addEventListener('click', () => openAlbum(card)));
    $('#gp-ov-close', r).addEventListener('click', closeOverlay);
    $('#gp-lb-close', r).addEventListener('click', closeLightbox);
    $('#gp-lb-prev', r).addEventListener('click', () => lbStep(-1));
    $('#gp-lb-next', r).addEventListener('click', () => lbStep(1));
    $('#gp-lightbox', r).addEventListener('click', e => { if (e.target.id === 'gp-lightbox') closeLightbox(); });
    $('#gp-videos-jump', r).addEventListener('click', () => {
      const v = r.querySelector('.gp-videos'); if (v) v.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    $('#gp-totop', r).addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    initVideos();
  }

  /* Globální listenery – jen jednou (přežijí Livewire SPA navigaci). */
  document.addEventListener('keydown', e => {
    const r = root(); if (!r) return;
    const lb = $('#gp-lightbox', r), ov = $('#gp-overlay', r);
    if (lb && lb.classList.contains('open')) {
      if (e.key === 'Escape') closeLightbox();
      else if (e.key === 'ArrowRight') lbStep(1);
      else if (e.key === 'ArrowLeft') lbStep(-1);
    } else if (ov && ov.classList.contains('open') && e.key === 'Escape') closeOverlay();
  });
  window.addEventListener('scroll', () => {
    const t = root() && document.getElementById('gp-totop');
    if (t) t.classList.toggle('show', window.scrollY > 600);
  }, { passive: true });
  document.addEventListener('livewire:navigated', init);

  if (document.readyState === 'loading')
    document.addEventListener('DOMContentLoaded', init);
  else init();
})();
</script>
@endverbatim
</div>
