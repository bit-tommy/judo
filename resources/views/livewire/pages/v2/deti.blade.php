<?php
use Livewire\Volt\Component;
use Livewire\Attributes\{Layout, Title};

/*
 * Tréninky dětí v novém designu (náhled /v2/treninky-deti). PHP část je shodná se živou
 * stránkou pages/deti — mění se jen layout a markup. Formulář z popupu živé stránky
 * nahrazuje dialog layoutu (tlačítka [data-inquiry]).
 */
new #[Layout('components.layouts.cinematic', [
    'metaDescription' => 'Tréninky dětí v JC Raion-ryu – Kódókan Judo pro děti od pěti let v Praze a Vodochodech. První dva tréninky zdarma, hravou formou a vždy bezpečně.',
])]
#[Title('Tréninky dětí | Judo Club Raion-ryu')]
class extends Component {}; ?>

@php
    // Fotky z tréninků dětí (stejné jako na živé stránce, public/images/deti) jako responzivní
    // sady public/images/v2/deti-foto-{n}-{600|1000}. Snímky na šířku (a velmi úzký č. 3) se
    // v rámu na výšku ukážou celé, okraje vyplní jejich rozmazaná kopie (.is-contain).
    $detiPhotos = [
        ['n' => 1,  'height' => 664],
        ['n' => 2,  'height' => 1333],
        ['n' => 3,  'height' => 2216, 'contain' => true],
        ['n' => 4,  'height' => 451],
        ['n' => 5,  'height' => 1333],
        ['n' => 6,  'height' => 667],
        ['n' => 7,  'height' => 750],
        ['n' => 8,  'height' => 750],
        ['n' => 9,  'height' => 1333],
        ['n' => 10, 'height' => 1333],
        ['n' => 11, 'height' => 1333],
        ['n' => 12, 'height' => 1333],
    ];
@endphp

<div class="v2-deti">
<style>
  /* ─── Stránka „Tréninky dětí" (v2) — scopováno pod .v2-deti ─────────────── */

  /* Záhlaví: tři čísla jako na úvodu (pečeť), hairline mřížka. */
  .v2-deti .deti-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 10rem)); margin-top: 32px; border-top: 1px solid var(--ink); }
  .v2-deti .deti-stat { padding: 16px 20px 0 0; }
  .v2-deti .deti-stat + .deti-stat { padding-left: 20px; border-left: 1px solid var(--rule); }
  .v2-deti .deti-stat-num { display: block; font-family: var(--display); font-weight: 800; font-size: 44px; line-height: 1; color: var(--accent); }
  .v2-deti .deti-stat-label { display: block; margin-top: 6px; font-size: 13px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--ink-mid); }

  /* Úvod + fotky. */
  .v2-deti .intro-grid { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, .95fr); gap: 64px; align-items: start; }
  .v2-deti .lead { font-size: 17px; line-height: 1.75; color: var(--ink-mid); margin-top: 20px; }
  .v2-deti .lead strong { color: var(--ink); }
  .v2-deti .pickup { display: grid; grid-template-columns: 26px minmax(0, 1fr); gap: 16px; margin-top: 32px; }
  .v2-deti .pickup svg { color: var(--accent); margin-top: 2px; }
  .v2-deti .pickup-title { font-family: var(--display); font-weight: 800; font-size: 22px; text-transform: uppercase; line-height: 1.1; margin-bottom: 6px; }
  .v2-deti .pickup-body { font-size: 15px; line-height: 1.7; color: var(--ink-mid); }
  .v2-deti .deti-show { margin: 0; }
  .v2-deti .deti-show .slideshow { aspect-ratio: 4/5; overflow: hidden; background: var(--bg-alt); }
  .v2-deti .deti-show .hero-plaque { margin-top: 0; }
  .v2-deti .deti-show-note { font-size: 12px; color: var(--ink-mid); margin-top: 10px; }

  /* Co s sebou: číslovaný seznam + panel o kimonu. */
  .v2-deti .equip-section { background: var(--bg-alt); }
  .v2-deti .equip-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 64px; align-items: start; }
  .v2-deti .equip-list { margin-top: 32px; border-top: 1px solid var(--ink); }
  .v2-deti .equip-list li { display: grid; grid-template-columns: 3rem minmax(0, 1fr); gap: 16px; align-items: baseline; padding-block: 16px; border-bottom: 1px solid var(--rule); font-size: 16px; line-height: 1.6; color: var(--ink-mid); }
  .v2-deti .equip-list strong { color: var(--ink); }
  .v2-deti .equip-num { font-family: var(--display); font-weight: 800; font-size: 24px; line-height: 1; color: var(--accent); }
  .v2-deti .gi-eyebrow { font-size: 13px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--accent-muted); margin-bottom: 10px; }
  .v2-deti .gi-title { font-family: var(--display); font-weight: 800; font-size: clamp(26px, 3vw, 34px); text-transform: uppercase; line-height: 1.04; margin-bottom: 18px; }
  .v2-deti .gi-body { font-size: 15px; line-height: 1.75; color: var(--ink-mid); max-width: none; }
  .v2-deti .gi-body + .gi-body { margin-top: 12px; }
  .v2-deti .gi-body strong { color: var(--ink); }
  .v2-deti .gi-panel { background: var(--bg); }

  /* Dvě skupiny. */
  .v2-deti .groups-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 56px; margin-top: 48px; }
  .v2-deti .group-card { border-top: 1px solid var(--ink); padding-top: 24px; }
  .v2-deti .group-tag { font-size: 13px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--accent-muted); }
  .v2-deti .group-name { font-family: var(--display); font-weight: 800; font-size: clamp(26px, 2.8vw, 36px); text-transform: uppercase; line-height: 1.04; margin: 8px 0 14px; }
  .v2-deti .group-body { font-size: 15px; line-height: 1.75; color: var(--ink-mid); }
  .v2-deti .group-list { margin-top: 20px; border-top: 1px solid var(--rule); }
  .v2-deti .group-list li { position: relative; padding: 12px 0 12px 24px; border-bottom: 1px solid var(--rule); font-size: 15px; line-height: 1.6; color: var(--ink-mid); }
  .v2-deti .group-list li::before { content: ''; position: absolute; left: 0; top: 19px; width: 7px; height: 7px; background: var(--accent); transform: rotate(45deg); }

  /* Závodní příprava + pás. */
  .v2-deti .comp-section { background: var(--bg-alt); }
  .v2-deti .comp-grid { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); gap: 64px; align-items: start; }
  .v2-deti .comp-body { font-size: 16px; line-height: 1.75; color: var(--ink-mid); margin-top: 18px; }
  .v2-deti .comp-body strong { color: var(--ink); }
  .v2-deti .belt-card { background: var(--bg); }
  .v2-deti .belt-label { font-size: 13px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--ink-mid); }
  .v2-deti .belt-visual { height: 22px; margin: 18px 0; border: 1px solid var(--rule); background: linear-gradient(90deg, #fff 0 50%, #E8C547 50% 100%); }
  .v2-deti .belt-grade { font-family: var(--display); font-weight: 900; font-size: 52px; line-height: 1; color: var(--ink); }
  .v2-deti .belt-sub { font-size: 15px; line-height: 1.7; color: var(--ink-mid); margin-top: 12px; max-width: none; }
  .v2-deti .belt-note { font-size: 14px; line-height: 1.65; color: var(--ink-mid); margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--rule); max-width: none; }

  /* Randori: jedna věta, velká. */
  .v2-deti .randori-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 64px; align-items: end; }
  .v2-deti .randori-quote { font-family: var(--display); font-weight: 900; text-transform: uppercase; font-size: clamp(40px, 6vw, 76px); line-height: .96; color: var(--ink); }
  .v2-deti .randori-body { font-size: 17px; line-height: 1.75; color: var(--ink-mid); }

  /* Červený pás s výzvou. */
  .v2-deti .band-cta { padding-block: 88px; }
  .v2-deti .band-cta .section-eyebrow { color: rgba(255,255,255,.8); }
  .v2-deti .band-cta h2 { margin-bottom: 20px; }
  .v2-deti .cta-body { font-size: 17px; line-height: 1.7; max-width: 56ch; margin-bottom: 32px; }
  .v2-deti .btn-outline-light {
    display: inline-flex; align-items: center; justify-content: center; gap: 10px;
    font-family: var(--sans); font-weight: 600; font-size: 15px; letter-spacing: .04em; text-transform: uppercase;
    text-decoration: none; padding: 16px 30px; border-radius: 2px; border: 2px solid #fff; color: #fff; line-height: 1;
    transition: background .12s ease-out, color .12s ease-out, transform .16s var(--ease-out);
  }
  .v2-deti .btn-outline-light:active { transform: scale(.97); }
  @media (hover: hover) and (pointer: fine) { .v2-deti .btn-outline-light:hover { background: #fff; color: var(--accent); } }

  @media (max-width: 900px) {
    .v2-deti .intro-grid, .v2-deti .equip-grid, .v2-deti .comp-grid, .v2-deti .randori-grid { grid-template-columns: minmax(0, 1fr); gap: 40px; }
    .v2-deti .band-cta { padding-block: 56px; }
  }
  @media (max-width: 700px) {
    .v2-deti .groups-grid { grid-template-columns: minmax(0, 1fr); gap: 40px; }
  }
  @media (max-width: 600px) {
    .v2-deti .btn-outline-light { padding: 14px 22px; font-size: 14px; }
    .v2-deti .deti-stat-num { font-size: 36px; }
  }
</style>

<header class="page-head">
  <div class="frame">
    <p class="section-eyebrow">Judo pro děti</p>
    <h1>Tréninky dětí</h1>
    <p class="page-lead page-sub">
      Přijímáme děti od pěti let. První dva tréninky jsou zdarma — stačí přijít, podívat se a vyzkoušet si tatami.
      Bez závazků, hravou formou a vždy bezpečně.
    </p>
    <div class="deti-stats">
      <div class="deti-stat"><span class="deti-stat-num">5+</span><span class="deti-stat-label">Věk od</span></div>
      <div class="deti-stat"><span class="deti-stat-num">2</span><span class="deti-stat-label">Tréninky zdarma</span></div>
      <div class="deti-stat"><span class="deti-stat-num">2</span><span class="deti-stat-label">Skupiny</span></div>
    </div>
  </div>
</header>

{{-- ÚVOD + FOTKY --}}
<section class="section frame" style="padding-top: 24px;">
  <div class="intro-grid">
    <div>
      <p class="section-eyebrow" data-reveal>Jak u nás děti trénují</p>
      <h2 class="section-title" data-reveal>Cesta začíná<br>na tatami</h2>
      <p class="lead" data-reveal>V našich oddílech přijímáme děti od <strong>pěti let věku</strong> a dále. První dva tréninky jsou <strong>zdarma</strong> — přijďte se nezávazně podívat. Cvičí se na boso na žíněnce (tatami), kterou společně postavíme a po tréninku zase uklidíme.</p>
      <p class="lead" data-reveal>Tréninky vždy přizpůsobujeme věku a úrovni dětí. I když jsme všichni na jednom prostoru, rozdělujeme je do dvou skupin — <em>přípravky</em> a <em>pokročilých</em> — a spojujeme se při společných činnostech jako rozcvička, hry nebo zápasy.</p>

      <div class="pickup" data-reveal>
        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" aria-hidden="true"><path d="M5 22v-8a8 8 0 0116 0v8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="13" cy="6" r="3.2" stroke="currentColor" stroke-width="1.6"/></svg>
        <div>
          <div class="pickup-title">Vyzvedáváme z družiny</div>
          <p class="pickup-body">Děti vyzvedáváme přímo z družiny v Praze na ZŠ&nbsp;P.&nbsp;Strozziho a odvádíme je rovnou na trénink.</p>
        </div>
      </div>
    </div>

    <figure class="deti-show">
      <div class="slideshow" data-caption-target="#deti-plaque" role="group" aria-label="Fotografie z tréninků dětí">
        @foreach ($detiPhotos as $i => $photo)
          @php
            $isContain = ($photo['contain'] ?? false) || $photo['height'] < 1000;
            $fill = $isContain ? "url('".asset("images/v2/deti-foto-{$photo['n']}-600.jpg")."')" : null;
            $slideClass = \Illuminate\Support\Arr::toCssClasses(['slide', 'is-active' => $i === 0, 'is-contain' => $isContain]);
          @endphp
          <x-ui.picture
            :class="$slideClass"
            :style="$fill ? '--slide-fill: '.$fill.';' : null"
            data-caption="Z tréninků dětí"
            :name="'deti-foto-'.$photo['n']" :widths="[600, 1000]" sizes="(max-width: 900px) 100vw, 45vw"
            :width="1000" :height="$photo['height']" alt="Děti na tréninku juda" />
        @endforeach
        <div class="slideshow-dots" aria-hidden="true">
          @foreach ($detiPhotos as $i => $photo)
            <span class="slideshow-dot{{ $i === 0 ? ' is-active' : '' }}"></span>
          @endforeach
        </div>
      </div>
      <p class="hero-plaque" id="deti-plaque">Z&nbsp;tréninků dětí</p>
      <figcaption class="deti-show-note">Foto: z tréninků dětí JC Raion-Ryu</figcaption>
    </figure>
  </div>
</section>

{{-- CO S SEBOU / GI --}}
<section class="section equip-section">
  <div class="frame equip-grid">
    <div>
      <p class="section-eyebrow" data-reveal>Co si vzít s sebou</p>
      <h2 class="section-title" data-reveal>Na první trénink<br>stačí málo</h2>
      <ul class="equip-list" data-reveal>
        <li><span class="equip-num" aria-hidden="true">01</span><span><strong>Přezůvky</strong> na cestu k tatami.</span></li>
        <li><span class="equip-num" aria-hidden="true">02</span><span><strong>Triko „na zničení“</strong> a volné tepláky bez zipu.</span></li>
        <li><span class="equip-num" aria-hidden="true">03</span><span><strong>Mikina</strong> na zimní období.</span></li>
        <li><span class="equip-num" aria-hidden="true">04</span><span><strong>Pití</strong> — nejlépe voda nebo neslazený čaj.</span></li>
        <li><span class="equip-num" aria-hidden="true">05</span><span>Cvičí se <strong>na boso</strong> přímo na tatami.</span></li>
      </ul>
    </div>
    <div class="panel gi-panel" data-reveal>
      <div class="gi-eyebrow">Judo-Gi · kimono</div>
      <div class="gi-title">Kimono řešíme<br>až po přihlášce</div>
      <p class="gi-body">Úbor k tréninku judistů se nazývá <strong>Judo-Gi</strong>, známější jako kimono. Žák jej získá po vyplnění přihlášky a zaplacení tréninků.</p>
      <p class="gi-body">Kimona mezi sebou <strong>zdarma točíme</strong>. Pokud nebude k dispozici požadovaná velikost, zakoupíme nové přes vedoucího klubu p.&nbsp;Rubínka — to si zájemce hradí sám.</p>
      <p class="gi-body">Po vyplnění přihlášky vám zašleme variabilní symbol a informace k platbě na příslušné období.</p>
    </div>
  </div>
</section>

{{-- DVĚ SKUPINY --}}
<section class="section frame">
  <p class="section-eyebrow" data-reveal>Dvě skupiny</p>
  <h2 class="section-title" data-reveal>Přípravka a pokročilí</h2>
  <p class="lead" data-reveal>Obě skupiny mají trénink přizpůsobený svým potřebám a věku. Spojené jsou při hromadných záležitostech — rozcvičce, hrách a zápasech.</p>
  <div class="groups-grid">
    <article class="group-card" data-reveal>
      <span class="group-tag">Přípravka</span>
      <h3 class="group-name">Pro nejmenší</h3>
      <p class="group-body">Zde se věnujeme těm nejmenším. Hodiny stavíme hravě a postupně — děti si zvykají na tatami a získávají základy.</p>
      <ul class="group-list">
        <li>Základní etika a pohyb po tatami</li>
        <li>Motorika, gymnastické a pohybové prvky</li>
        <li>Pády a průpravy na zemi i v postoji</li>
        <li>Základní techniky Judo na zemi i v postoji</li>
      </ul>
    </article>
    <article class="group-card" data-reveal>
      <span class="group-tag">Pokročilí</span>
      <h3 class="group-name">Vyšší principy juda</h3>
      <p class="group-body">Zde je již vyžadována etika a zdvořilostní formy, vyšší mentální pochopení juda. Větší důraz klademe na taktiku zápasu, boj a pohyb po tatami.</p>
      <ul class="group-list">
        <li>Vyšší principy juda, kata a úniky</li>
        <li>Škrcení a páky</li>
        <li>Sebeobrana</li>
        <li>Randori — cvičný zápas s pravidly</li>
      </ul>
    </article>
  </div>
</section>

{{-- ZÁVODNÍ PŘÍPRAVA --}}
<section class="section comp-section">
  <div class="frame comp-grid">
    <div>
      <p class="section-eyebrow" data-reveal>Závodní příprava</p>
      <h2 class="section-title" data-reveal>Závody nejsou<br>cílem — jsou cestou</h2>
      <p class="comp-body" data-reveal>V našem oddíle na závody jezdíme, ale ne v takové míře jako ostatní sportovní kluby. Pořádáme <strong>tréninkové srazy a campy</strong>, kde tato možnost je.</p>
      <p class="comp-body" data-reveal>Existují i klubové a oddílové závody mimo svaz, kterých se mohou zúčastnit i děti s&nbsp;bílým pásem.</p>
    </div>
    <div class="panel belt-card" data-reveal>
      <div class="belt-label">Minimální stupeň na závody svazu</div>
      <div class="belt-visual" aria-hidden="true"></div>
      <div class="belt-grade">6/5. kyu</div>
      <p class="belt-sub">Bíložlutý pás. Pro závody svazu musí být uhrazena licence svazu na příslušný rok.</p>
      <p class="belt-note">Klubové a oddílové závody mimo svaz jsou otevřené i začínajícím judistům s bílým pásem.</p>
    </div>
  </div>
</section>

{{-- RANDORI --}}
<section class="section frame">
  <p class="section-eyebrow" data-reveal>Randori · cvičný zápas</p>
  <div class="randori-grid">
    <blockquote class="randori-quote" data-reveal>„Být lepší, než včera.“</blockquote>
    <p class="randori-body" data-reveal>Randori pořádáme většinou každý trénink. Jeho smyslem je zdokonalit se v daných technikách — a den za dnem růst.</p>
  </div>
</section>

{{-- VÝZVA (červený pás) --}}
<section class="band band-cta">
  <div class="frame">
    <p class="section-eyebrow" data-reveal>Přijďte na tatami</p>
    <h2 data-reveal>První dva tréninky<br>jsou zdarma</h2>
    <p class="cta-body" data-reveal>Přihlaste dítě nezávazně. Po vyplnění přihlášky vám zašleme variabilní symbol a všechny informace k platbě na příslušné období.</p>
    <div class="band-actions" data-reveal>
      <button type="button" class="btn-white" data-inquiry>Přihlásit dítě</button>
      <a href="{{ route('v2.gallery') }}" class="btn-outline-light">Galerie z tréninků</a>
    </div>
  </div>
</section>

</div>
