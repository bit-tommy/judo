<?php

use App\Models\Price;
use Livewire\Attributes\{Layout, Title};
use Livewire\Volt\Component;

/*
 * Ceník v novém designu (náhled /v2/cenik). PHP část je shodná se živou stránkou
 * pages/cenik — mění se jen layout a markup.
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
  /* ─── Stránka „Ceník" (v2) — jen to, co .table a .panel z layoutu nepokrývají ── */
  .v2-cenik .price-table td small { display: block; color: var(--ink-mid); font-size: 13px; margin-top: 4px; }
  .v2-cenik .price-table td:first-child { font-weight: 600; color: var(--ink); }
  .v2-cenik .price-table td:last-child, .v2-cenik .price-table th:last-child { text-align: right; white-space: nowrap; }
  .v2-cenik .price-table td:last-child { font-family: var(--display); font-weight: 800; font-size: 26px; line-height: 1; }
  .v2-cenik .cenik-empty { border: 1px dashed var(--rule); padding: 40px 28px; text-align: center; color: var(--ink-mid); font-size: 15px; }
  .v2-cenik .cenik-cta-row { display: flex; align-items: center; gap: 16px; flex-wrap: wrap; margin-top: 32px; }

  /* Platba: číslo účtu je jediný hlasitý prvek, pod ním věcné poznámky. */
  .v2-cenik .pay-grid { display: grid; grid-template-columns: minmax(0, 7fr) minmax(0, 5fr); gap: 56px; align-items: start; margin-top: 40px; }
  .v2-cenik .pay-heading { font-family: var(--display); font-weight: 800; text-transform: uppercase; font-size: 24px; line-height: 1.1; color: var(--ink); margin-bottom: 20px; }
  .v2-cenik .pay-field dt { font-size: 13px; color: var(--ink-mid); margin-bottom: 6px; }
  .v2-cenik .pay-field + .pay-field { margin-top: 18px; padding-top: 18px; border-top: 1px solid var(--rule); }
  .v2-cenik .pay-field dd { font-size: 16px; line-height: 1.5; color: var(--ink); }
  .v2-cenik .pay-account { display: block; font-family: var(--display); font-weight: 800; letter-spacing: .01em; font-size: clamp(32px, 4.4vw, 60px); line-height: 1; user-select: all; overflow-wrap: anywhere; }
  .v2-cenik .pay-notes { border-top: 1px solid var(--ink); }
  .v2-cenik .pay-notes li { padding-block: 16px; border-bottom: 1px solid var(--rule); font-size: 15px; line-height: 1.7; color: var(--ink-mid); }
  .v2-cenik .pay-notes a { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; }
  .v2-cenik .cenik-help { display: flex; flex-direction: column; align-items: flex-start; }
  .v2-cenik .cenik-help .btn-primary { margin-top: 18px; }

  @media (max-width: 900px) { .v2-cenik .pay-grid { grid-template-columns: minmax(0, 1fr); gap: 40px; } }
  @media (max-width: 520px) {
    .v2-cenik .price-table th:nth-child(2), .v2-cenik .price-table td:nth-child(2) { display: none; }
    .v2-cenik .price-table td:last-child { font-size: 22px; }
  }
</style>

<header class="page-head">
  <div class="frame">
    <h1>Ceník.</h1>
    <p class="page-lead page-sub">
      Členské příspěvky za trénování v oddíle. První dva tréninky jsou zdarma — přijďte si to nezávazně vyzkoušet.
    </p>
  </div>
</header>

<section class="section frame" style="padding-top: 0;">
  <h2 class="section-title" data-reveal>Členské příspěvky</h2>

  @if ($prices->isEmpty())
    <p class="cenik-empty" data-reveal style="margin-top: 32px;">Ceník právě aktualizujeme — napište nám a rádi poradíme.</p>
  @else
    <div style="overflow-x: auto; margin-top: 32px;">
      <table class="table price-table">
        <caption class="visually-hidden">Ceník členských příspěvků</caption>
        <thead>
          <tr>
            <th scope="col">Trénink</th>
            <th scope="col">Období</th>
            <th scope="col">Cena</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($prices as $price)
            <tr wire:key="price-{{ $price->id }}">
              <td>
                {{ $price->title }}
                @if ($price->note)
                  <small>{{ $price->note }}</small>
                @endif
              </td>
              <td>{{ $price->period }}</td>
              <td>{{ $price->amountLabel() }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif

  <div class="cenik-cta-row">
    <button type="button" class="btn-primary" data-inquiry>Napsat nám</button>
    <a class="btn-ghost" href="{{ route('home.v2') }}#rozvrh">Rozvrh tréninků</a>
  </div>
</section>

<section class="section frame" style="padding-top: 0;">
  <h2 class="section-title" data-reveal>Platba</h2>

  <div class="pay-grid">
    <div data-reveal>
      <div class="panel">
        <dl>
          <div class="pay-field">
            <dt>Číslo účtu</dt>
            <dd><span class="pay-account">2703495387/2010</span></dd>
          </div>
          <div class="pay-field">
            <dt>Variabilní symbol</dt>
            <dd>Sdělíme vám po přihlášení.</dd>
          </div>
        </dl>
      </div>
      <ul class="pay-notes" style="margin-top: 32px;">
        <li>Příspěvky se hradí na začátku období na číslo účtu <strong>2703495387/2010</strong>. Variabilní symbol vám sdělíme po přihlášení.</li>
        <li>Přihlášku a další dokumenty najdete v sekci <a href="{{ route('v2.downloads') }}">Ke stažení</a>.</li>
        <li>Rozvrh tréninků a objednání zkušebního tréninku najdete na <a href="{{ route('home.v2') }}#rozvrh">úvodní stránce</a>.</li>
      </ul>
    </div>

    <div class="panel cenik-help" data-reveal>
      <h3>Nejste si jistí?</h3>
      <p>Napište nám — poradíme s výběrem skupiny i termínu. A první dva tréninky máte zdarma.</p>
      <button type="button" class="btn-primary btn-sm" data-inquiry>Napište nám</button>
    </div>
  </div>
</section>

</div>
