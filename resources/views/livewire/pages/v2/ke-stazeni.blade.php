<?php

use App\Enums\DocumentGroup;
use App\Models\Document;
use Livewire\Attributes\{Layout, Title};
use Livewire\Volt\Component;

/*
 * Ke stažení v novém designu (náhled /v2/ke-stazeni). PHP část je shodná se živou
 * stránkou pages/ke-stazeni — mění se jen layout a markup.
 */
new #[Layout('components.layouts.cinematic', [
    'metaDescription' => 'Dokumenty Judo Clubu Raion-ryu ke stažení – přihlášky, vnitřní řád, informace pro členy klubu a rodiče.',
])]
#[Title('Ke stažení | Judo Club Raion-ryu')]
class extends Component {
    public function with(): array
    {
        // Dokumenty spravuje administrace (sekce Dokumenty); stahování jde
        // přes počítací routu documents.download.
        $documents = Document::visible()->ordered()->get()->groupBy(fn (Document $d) => $d->group->value);

        return [
            'groups' => collect(DocumentGroup::ordered())
                ->map(fn (DocumentGroup $group) => [
                    'enum' => $group,
                    'documents' => $documents->get($group->value, collect()),
                ])
                ->filter(fn (array $group) => $group['documents']->isNotEmpty())
                ->values(),
        ];
    }

    /** Český popisek počtu („4 soubory", „6 souborů", „2 odkazy"). */
    public function countLabel(DocumentGroup $group, int $count): string
    {
        $isLink = $group === DocumentGroup::Externi;

        $word = match (true) {
            $count === 1 => $isLink ? 'odkaz' : 'soubor',
            $count >= 2 && $count <= 4 => $isLink ? 'odkazy' : 'soubory',
            default => $isLink ? 'odkazů' : 'souborů',
        };

        return $count.' '.$word;
    }
}; ?>

<div class="v2-ke-stazeni">
<style>
  /* ─── Stránka „Ke stažení" (v2) — vlasové mřížky jako výpis akcí, štítek typu souboru ── */
  .v2-ke-stazeni .dl-group + .dl-group { margin-top: 72px; }
  .v2-ke-stazeni .dl-group-head {
    display: flex; align-items: baseline; gap: 12px 16px; flex-wrap: wrap;
    padding-bottom: 18px; margin-bottom: 24px; border-bottom: 1px solid var(--ink);
  }
  .v2-ke-stazeni .dl-group-num { font-family: var(--display); font-weight: 800; font-size: 22px; line-height: 1; color: var(--accent); }
  .v2-ke-stazeni .dl-group-head .section-title { font-size: clamp(26px, 3vw, 38px); }
  .v2-ke-stazeni .dl-count { margin-left: auto; font-size: 13px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: var(--ink-mid); }

  .v2-ke-stazeni .dl-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1px; background: var(--rule); border: 1px solid var(--rule); }
  .v2-ke-stazeni .dl-item {
    display: flex; align-items: center; gap: 20px; padding: 22px 26px;
    background: var(--bg); color: var(--ink); text-decoration: none;
    transition: background-color 160ms var(--ease-out);
  }
  /* Lichý poslední dokument přes celou šířku — jinak by v mřížce zbyla šedá díra. */
  .v2-ke-stazeni .dl-item:last-child:nth-child(odd) { grid-column: 1 / -1; }
  .v2-ke-stazeni .dl-ext {
    flex-shrink: 0; min-width: 52px; padding: 7px 8px; text-align: center;
    font-size: 11px; font-weight: 700; letter-spacing: .08em; line-height: 1;
    background: var(--accent); color: #fff;
  }
  .v2-ke-stazeni .dl-item.is-external .dl-ext { background: transparent; color: var(--ink-mid); outline: 1px dashed var(--ink-mid); outline-offset: -1px; }
  .v2-ke-stazeni .dl-text { flex: 1; min-width: 0; }
  .v2-ke-stazeni .dl-name { display: block; font-size: 16px; font-weight: 600; line-height: 1.35; }
  .v2-ke-stazeni .dl-meta { display: block; margin-top: 3px; font-size: 13px; line-height: 1.5; color: var(--ink-mid); }
  .v2-ke-stazeni .dl-arrow { flex-shrink: 0; font-size: 18px; color: var(--accent-muted); transition: translate 160ms var(--ease-out); }
  @media (hover: hover) and (pointer: fine) {
    .v2-ke-stazeni .dl-item:hover { background: var(--bg-alt); }
    .v2-ke-stazeni .dl-item:hover .dl-arrow { translate: 0 2px; }
    .v2-ke-stazeni .dl-item.is-external:hover .dl-arrow { translate: 2px -2px; }
  }
  .v2-ke-stazeni .dl-item:focus-visible { outline: 2px solid var(--accent); outline-offset: -2px; }

  .v2-ke-stazeni .note { margin-top: 16px; font-size: 14px; color: var(--ink-mid); display: flex; align-items: center; gap: 10px; }
  .v2-ke-stazeni .note::before { content: ''; display: block; width: 18px; height: 1px; background: var(--accent); flex-shrink: 0; }

  .v2-ke-stazeni .dl-empty { border: 1px dashed var(--rule); padding: 42px 28px; text-align: center; color: var(--ink-mid); font-size: 15px; }
  .v2-ke-stazeni .dl-empty p { margin-inline: auto; }
  .v2-ke-stazeni .dl-empty .btn-ghost { margin-top: 20px; }

  @media (max-width: 780px) {
    .v2-ke-stazeni .dl-grid { grid-template-columns: 1fr; }
    .v2-ke-stazeni .dl-item { gap: 16px; padding: 18px 20px; }
    .v2-ke-stazeni .dl-group + .dl-group { margin-top: 56px; }
    .v2-ke-stazeni .dl-count { margin-left: 0; width: 100%; }
  }
</style>

<header class="page-head">
  <div class="frame">
    <h1>Ke stažení.</h1>
    <p class="page-lead page-sub">Přihlášky, klubové dokumenty a studijní materiály k technikám. Soubory ve formátu PDF — stačí kliknout a stáhnout.</p>
  </div>
</header>

<section class="section frame" style="padding-top: 0;">
  @forelse ($groups as $group)
    <div class="dl-group">
      <div class="dl-group-head">
        <span class="dl-group-num" aria-hidden="true">{{ $group['enum']->number() }}</span>
        <h2 class="section-title" data-reveal>{{ $group['enum']->label() }}</h2>
        <span class="dl-count">{{ $this->countLabel($group['enum'], $group['documents']->count()) }}</span>
      </div>
      <div class="dl-grid">
        @foreach ($group['documents'] as $document)
          @if ($document->isExternal())
            <a class="dl-item is-external" href="{{ $document->href() }}" target="_blank" rel="noopener" wire:key="dl-{{ $document->id }}">
              <span class="dl-ext">WWW</span>
              <span class="dl-text">
                <span class="dl-name">{{ $document->title }}</span>
                @if ($document->meta)<span class="dl-meta">{{ $document->meta }}</span>@endif
              </span>
              <span class="dl-arrow" aria-hidden="true">↗</span><span class="visually-hidden"> (otevře se v novém okně)</span>
            </a>
          @else
            <a class="dl-item" href="{{ $document->href() }}" target="_blank" rel="noopener" wire:key="dl-{{ $document->id }}">
              <span class="dl-ext">PDF</span>
              <span class="dl-text">
                <span class="dl-name">{{ $document->title }}</span>
                @if ($document->meta)<span class="dl-meta">{{ $document->meta }}</span>@endif
              </span>
              <span class="dl-arrow" aria-hidden="true">↓</span>
            </a>
          @endif
        @endforeach
      </div>
      @if ($group['enum'] === \App\Enums\DocumentGroup::Externi)
        <p class="note">Externí odkazy vedou na stránky Českého svazu juda (czechjudo.org).</p>
      @endif
    </div>
  @empty
    <div class="dl-empty" data-reveal>
      <p>Dokumenty právě připravujeme. Potřebujete přihlášku? Napište nám a pošleme ji.</p>
      <button type="button" class="btn-ghost" data-inquiry>Napsat nám</button>
    </div>
  @endforelse
</section>

</div>
