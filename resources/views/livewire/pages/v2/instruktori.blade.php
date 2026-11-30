<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

/*
 * Trenéři v novém designu (náhled /v2/instruktori). PHP část je shodná se živou stránkou
 * pages/instruktori — mění se jen layout a markup. Fotky = responzivní sady
 * public/images/v2/instruktori-*, střídá je slideshow layoutu (.slideshow).
 */
new #[Layout('components.layouts.cinematic', ['metaDescription' => 'Trenéři Judo Clubu Raion-ryu – zkušení trenéři Kódókan Judo a Hiko-ryu Taijutsu, kteří vedou tréninky v Praze 8 a ve Vodochodech.'])]
#[Title('Trenéři | Judo Club Raion-ryu')]
class extends Component {}; ?>

@php
    // Fotky vedoucího školy Filipa Rubínka pro slideshow: [název sady, šířky, šířka a výška největší varianty].
    $filipPhotos = [
        ['instruktori-filip', [450, 700, 902], 902, 1021],
        ['instruktori-filipp', [450, 700, 1000], 1000, 1522],
        ['instruktori-filip1', [450, 700, 1000], 1000, 1502],
        ['instruktori-filip2', [450, 700, 1000], 1000, 1500],
        ['instruktori-filip3', [450, 700, 1000], 1000, 1500],
        ['instruktori-filip4', [450, 700, 1000], 1000, 1500],
    ];

    // Trenérský tým — fotky (sady 400/700 px, zuzka1 je menší originál), stupně, body a certifikáty jako na živé stránce.
    $team = [
        [
            'name' => 'Ing. Zuzka Skálová',
            'grade' => '1. dan jiu-jitsu · 2. kyu judo',
            'photos' => [
                ['instruktori-zuzka1', [400, 540], 540, 837, null],
                ['instruktori-zuzka-skalova', [400, 700], 700, 933, null],
            ],
            'list' => ['Trenérka III. třídy judo i jiu-jitsu', 'Členka JC Raion-Ryu'],
            'certs' => ['skalova-certifikat.jpeg', 'skalova-1dan-jiujitsu.jpeg'],
            'certName' => 'Zuzka Skálová',
        ],
        [
            'name' => 'Ing. Lukáš Fiala',
            'grade' => '1. dan Judo',
            'photos' => [
                ['instruktori-lukas', [400, 700], 700, 933, null],
                ['instruktori-lukas2', [400, 700], 700, 972, null],
            ],
            'list' => ['Člen ČSJu (Český svaz juda)', 'Instruktor pro dospělé', 'Člen asociace WIBK, kde získal 2. dan Judo', 'Trenér a zkušební komisař III. třídy ČSJu'],
            'certs' => [],
            'certName' => null,
        ],
        [
            'name' => 'Zuzka Ratajová',
            'grade' => '1. kyu Judo',
            'photos' => [
                ['instruktori-ratajova', [400, 700], 700, 933, null],
                ['instruktori-rata', [400, 700], 700, 933, null],
                ['instruktori-rt', [400, 700], 700, 1552, '50% 12%'],
            ],
            'list' => ['Členka ČSJu (Český svaz juda)', 'Instruktorka / trenérka pro děti i dospělé', 'III. třída Judo ČSJu'],
            'certs' => ['ratajova-trenerska-trida.jpeg', 'ratajova-1kyu-judo.jpeg'],
            'certName' => 'Zuzka Ratajová',
        ],
    ];
@endphp

<div class="v2-instruktori">
<style>
  /* ─── Stránka „Trenéři" (v2) — scopováno pod .v2-instruktori ─────────────── */
  .v2-instruktori .inst-role { font-family: var(--sans); font-size: 17px; font-weight: 600; color: var(--ink-mid); margin-top: 8px; }

  /* ─── VEDOUCÍ ŠKOLY ─── */
  .v2-instruktori .filip-layout { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.3fr); gap: 48px; align-items: start; margin-top: 40px; }
  .v2-instruktori .filip-show { position: relative; aspect-ratio: 3/4; overflow: hidden; background: var(--bg-alt); }
  .v2-instruktori .filip-show .slide img { object-position: 50% 25%; }

  /* Hodnosti: sazba jako na diplomu, ne ovládací prvek — žádný rámeček, výplň ani hover. */
  .v2-instruktori .rank-list { display: flex; flex-wrap: wrap; gap: 18px 40px; margin: 0 0 28px; }
  .v2-instruktori .rank { display: flex; flex-direction: column-reverse; }
  .v2-instruktori .rank dd { font-family: var(--display); font-weight: 800; text-transform: uppercase; font-size: 1.625rem; line-height: 1.05; letter-spacing: .01em; color: var(--ink); }
  .v2-instruktori .rank dt { font-size: 14px; line-height: 1.4; color: var(--ink-mid); margin-top: 4px; }
  .v2-instruktori .li-certs { margin-bottom: 28px; }
  .v2-instruktori .li-intro { font-size: 16px; line-height: 1.75; color: var(--ink-mid); max-width: 62ch; }
  .v2-instruktori .li-intro strong { color: var(--ink); font-weight: 700; }

  .v2-instruktori .fact-list { display: grid; border-top: 1px solid var(--rule); margin-top: 28px; }
  .v2-instruktori .fact-list li { font-size: 14.5px; line-height: 1.65; color: var(--ink-mid); padding: 14px 0 14px 24px; border-bottom: 1px solid var(--rule); position: relative; }
  .v2-instruktori .fact-list li::before { content: ''; position: absolute; left: 0; top: 20px; width: 7px; height: 7px; background: var(--accent); transform: rotate(45deg); }
  .v2-instruktori .fact-list li strong { color: var(--ink); font-weight: 700; }

  @media (max-width: 900px) { .v2-instruktori .filip-layout { grid-template-columns: 1fr; gap: 32px; } }

  /* ─── TRENÉRSKÝ TÝM ─── */
  .v2-instruktori .inst-team { background: var(--bg-alt); }
  .v2-instruktori .team-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 40px; margin-top: 48px; }
  .v2-instruktori .team-card { border-top: 1px solid var(--ink); padding-top: 24px; }
  .v2-instruktori .team-photo { position: relative; aspect-ratio: 4/5; overflow: hidden; background: var(--bg); }
  .v2-instruktori .team-photo .slide img { object-position: var(--team-pos, 50% 25%); }
  .v2-instruktori .team-card h3 { font-weight: 800; font-size: clamp(24px, 2.4vw, 30px); line-height: 1.05; margin-top: 20px; }
  .v2-instruktori .team-grade { font-family: var(--display); font-weight: 800; text-transform: uppercase; font-size: 1.25rem; line-height: 1.1; color: var(--accent-muted); margin-top: 8px; }
  .v2-instruktori .team-card .fact-list { margin-top: 18px; }
  .v2-instruktori .team-card .fact-list li { font-size: 14px; padding-block: 11px; }
  .v2-instruktori .team-card .fact-list li::before { top: 17px; }
  .v2-instruktori .team-certs { margin-top: 20px; }

  @media (max-width: 1000px) { .v2-instruktori .team-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 640px) { .v2-instruktori .team-grid { grid-template-columns: 1fr; gap: 48px; } }

  /* ─── CTA PANEL ─── */
  .v2-instruktori .inst-cta { display: flex; flex-direction: column; align-items: flex-start; }
  .v2-instruktori .inst-cta .btn-primary { margin-top: 18px; }
</style>

<header class="page-head">
  <div class="frame">
    <h1>Trenéři.</h1>
    <p class="page-lead page-sub">
      Lidé, kteří předávají tradiční Judo dál. Mistři kata, sebeobrany i práce s dětmi — profesionálové na svém místě
      s osobním přístupem ke každému cvičenci.
    </p>
  </div>
</header>

{{-- VEDOUCÍ ŠKOLY: FILIP RUBÍNEK --}}
<section class="section frame" id="filip" style="padding-top: 0;">
  <h2 class="section-title" data-reveal>Filip Rubínek</h2>
  <p class="inst-role" data-reveal>Renshi · Vedoucí školy</p>

  <div class="filip-layout">
    <div class="filip-show slideshow" role="group" aria-label="Fotografie Filipa Rubínka">
      @foreach ($filipPhotos as $i => [$name, $widths, $width, $height])
        <x-ui.picture
          :class="$i === 0 ? 'slide is-active' : 'slide'"
          :name="$name" :widths="$widths" sizes="(max-width: 900px) 100vw, 40vw"
          :width="$width" :height="$height" alt="Filip Rubínek"
          :eager="$i === 0" />
      @endforeach
      <div class="slideshow-dots" aria-hidden="true">
        @foreach ($filipPhotos as $i => $photo)
          <span class="slideshow-dot{{ $i === 0 ? ' is-active' : '' }}"></span>
        @endforeach
      </div>
    </div>

    <div>
      <dl class="rank-list">
        <div class="rank"><dt>Hiko-ryu Taijutsu</dt><dd>6. dan</dd></div>
        <div class="rank"><dt>Kódókan Judo (ČSJu)</dt><dd>3. dan</dd></div>
        <div class="rank"><dt>Balintawak B3</dt><dd>2. level</dd></div>
      </dl>

      <div class="li-certs">
        <x-ui.certificates :images="['filip-6dan-hikoryu.jpeg', 'filip-renshi.jpeg', 'filip-3dan-judo.jpeg', 'filip-balintawak.jpeg']" name="Filip Rubínek" />
      </div>

      <p class="li-intro" data-reveal>
        Titul <strong>Renshi</strong> a 6. dan v japonském samurajském systému boje Hiko-ryu Taijutsu mu udělil osobně
        velmistr <strong>Koshiro Tanaka</strong>, jehož je od roku 2017 osobním žákem. Judu se věnuje od roku 2000.
      </p>

      <ul class="fact-list bio-list">
        <li>Člen <strong>Kodokan Judo Institute</strong>, Tokio, Japonsko</li>
        <li>Člen Kolégia Danů ČSJu, trenér II. třídy, zkušební komisař II. třídy</li>
        <li>Lektor pro rozvoj kat, sebeobrany a průpravných metodických cviků pro ČR v rámci Kolégia ČSJu</li>
        <li>Osobní žák velmistra Koshiro Tanaky (Hiko-ryu Taijutsu, Japonsko) od roku 2017</li>
        <li>Reiki mistr III. stupně Ueshieho systému</li>
        <li>Zaměstnání: <strong>Městská Policie hl. m. Prahy</strong> — výcvikový instruktor policejní sebeobrany a taktiky; 2007–2013 Pohotovostní útvar — SOP (speciální jednotka MP Praha)</li>
        <li>Bývalý student Fakulty tělesné výchovy a sportu UK Praha — trenérská škola, specializace Judo</li>
        <li>Bronzový medailista MČR 2015 — Goshin jutsu no kata</li>
        <li><strong>Březen/duben 2016</strong> — 19denní stáž v Japonsku, Tokio, institut Kodokan Judo a Kenkukai ne-waza</li>
        <li><strong>Březen/duben 2019</strong> — 15denní stáž v Japonsku, Tokio, u velmistra Tanaky (Hiko-ryu Taijutsu) a Kodokan Judo institut</li>
        <li>Stříbrný medailista MČR Jiu-jitsu 2019 · bronz kime-no-kata MČR Jiu-jitsu 2019</li>
      </ul>
    </div>
  </div>
</section>

{{-- TRENÉRSKÝ TÝM --}}
<section class="section inst-team" id="tym">
  <div class="frame">
    <h2 class="section-title" data-reveal>Trenérský tým</h2>

    <div class="team-grid">
      @foreach ($team as $person)
        <article class="team-card" data-reveal>
          <div class="team-photo slideshow" role="group" aria-label="Fotografie — {{ $person['name'] }}">
            @foreach ($person['photos'] as $i => [$name, $widths, $width, $height, $position])
              <x-ui.picture
                :class="$i === 0 ? 'slide is-active' : 'slide'"
                :style="$position ? '--team-pos: '.$position.';' : null"
                :name="$name" :widths="$widths" sizes="(max-width: 640px) 100vw, (max-width: 1000px) 50vw, 380px"
                :width="$width" :height="$height" :alt="$person['name']" />
            @endforeach
            @if (count($person['photos']) > 1)
              <div class="slideshow-dots" aria-hidden="true">
                @foreach ($person['photos'] as $i => $photo)
                  <span class="slideshow-dot{{ $i === 0 ? ' is-active' : '' }}"></span>
                @endforeach
              </div>
            @endif
          </div>
          <h3>{{ $person['name'] }}</h3>
          <div class="team-grade">{{ $person['grade'] }}</div>
          <ul class="fact-list inst-list">
            @foreach ($person['list'] as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>
          @if ($person['certs'])
            <div class="team-certs">
              <x-ui.certificates :images="$person['certs']" :name="$person['certName']" />
            </div>
          @endif
        </article>
      @endforeach
    </div>
  </div>
</section>

{{-- CTA --}}
<section class="section frame">
  <div class="panel inst-cta" data-reveal>
    <h3>Trénink s naším týmem</h3>
    <p>Přijďte si první trénink vyzkoušet zdarma — stačí dorazit.</p>
    <button type="button" class="btn-primary btn-sm" data-inquiry>Napsat nám</button>
  </div>
</section>

</div>
