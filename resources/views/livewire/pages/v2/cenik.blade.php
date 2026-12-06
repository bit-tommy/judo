<?php

use App\Models\Price;
use Livewire\Attributes\{Layout, Title};
use Livewire\Volt\Component;

/*
 * Ceník v novém designu (náhled /v2/cenik). PHP část i všechny texty jsou shodné se živou
 * stránkou pages/cenik — mění se jen layout a markup, žádný text se nepřidává ani nepřepisuje.
 */
new #[Layout('components.layouts.cinematic', [
    'metaDescription' => 'Ceník členských příspěvků Judo Clubu Raion-ryu — judo Praha 8, judo Vodochody a Hiko-ryu Taijutsu. První dva tréninky zdarma.',
])]
#[Title('Ceník | Judo Club Raion-ryu')]
class extends Component {
    public function with(): array
    {
        return [
            'prices' => Price::visible()->ordered()->get(),
        ];
    }
}; ?>

<div class="v2-cenik">
<style>
  /* ─── Stránka „Ceník" (v2) — texty 1:1 jako živá stránka pages/cenik, mění se jen vzhled ── */
  .v2-cenik .price-ledger { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); border-top: 1px solid var(--rule); border-left: 1px solid var(--rule); }
  .v2-cenik .price-card { display: flex; flex-direction: column; padding: 28px 28px 32px; border-right: 1px solid var(--rule); border-bottom: 1px solid var(--rule); }
  .v2-cenik .price-name { font-size: clamp(20px, 1.8vw, 24px); font-weight: 800; line-height: 1.1; }
  .v2-cenik .price-rule { width: 40px; height: 2px; background: var(--accent); margin: 18px 0 20px; }
  .v2-cenik .price-amount { font-family: var(--display); font-weight: 800; font-size: clamp(36px, 3.6vw, 48px); line-height: 1; color: var(--ink); }
  .v2-cenik .price-period { font-size: 14px; color: var(--ink-mid); margin-top: 6px; }
  .v2-cenik .price-note { font-size: 14px; line-height: 1.6; color: var(--ink-mid); margin-top: 14px; }
  .v2-cenik .cenik-empty { border: 1px dashed var(--rule); padding: 40px 28px; text-align: center; color: var(--ink-mid); font-size: 15px; }

  .v2-cenik .cenik-notes { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); gap: 56px; align-items: start; margin-top: 56px; }
  .v2-cenik .note-list { border-top: 1px solid var(--ink); }
  .v2-cenik .note-line { padding-block: 16px; border-bottom: 1px solid var(--rule); font-size: 15px; line-height: 1.7; color: var(--ink-mid); max-width: none; }
  .v2-cenik .note-line strong { color: var(--ink); }
  .v2-cenik .note-line a { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; }
  .v2-cenik .cenik-cta { display: flex; flex-direction: column; align-items: flex-start; }
  .v2-cenik .cenik-cta .btn-primary { margin-top: 18px; }

  @media (max-width: 900px) { .v2-cenik .cenik-notes { grid-template-columns: minmax(0, 1fr); gap: 40px; } }
</style>

<header class="page-head">
  <div class="frame">
    <p class="section-eyebrow">Klub</p>
    <h1>Ceník</h1>
    <p class="page-lead page-sub">Členské příspěvky za trénování v oddíle. První dva tréninky jsou zdarma — přijďte si to nezávazně vyzkoušet.</p>
  </div>
</header>

<section class="section frame" style="padding-top: 0;">
  @if ($prices->isEmpty())
    <div class="cenik-empty" data-reveal>Ceník právě aktualizujeme — napište nám a rádi poradíme.</div>
  @else
    <div class="price-ledger">
      @foreach ($prices as $price)
        <article class="price-card" wire:key="price-{{ $price->id }}" data-reveal>
          <h2 class="price-name">{{ $price->title }}</h2>
          <div class="price-rule" aria-hidden="true"></div>
          <div class="price-amount">{{ $price->amountLabel() }}</div>
          <div class="price-period">/ {{ $price->period }}</div>
          @if ($price->note)
            <p class="price-note">{{ $price->note }}</p>
          @endif
        </article>
      @endforeach
    </div>
  @endif

  <div class="cenik-notes">
    <div class="note-list" data-reveal>
      <div class="note-line">Příspěvky se hradí na začátku období na číslo účtu <strong>2703495387/2010</strong>. Variabilní symbol vám sdělíme po přihlášení.</div>
      <div class="note-line">Přihlášku a další dokumenty najdete v sekci <a href="{{ route('v2.downloads') }}">Ke stažení</a>.</div>
      <div class="note-line">Rozvrh tréninků a objednání zkušebního tréninku najdete na <a href="{{ route('home.v2') }}#rozvrh">úvodní stránce</a>.</div>
    </div>
    <div class="panel cenik-cta" data-reveal>
      <h3>Nejste si jistí?</h3>
      <p>Napište nám — poradíme s výběrem skupiny i termínu. A první dva tréninky máte zdarma.</p>
      <button type="button" class="btn-primary btn-sm" data-inquiry>Napište nám</button>
    </div>
  </div>
</section>

</div>
