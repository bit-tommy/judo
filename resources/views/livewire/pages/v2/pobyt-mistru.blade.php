<?php
use Livewire\Volt\Component;
use Livewire\Attributes\{Layout, Title};

new #[Layout('components.layouts.cinematic', [
    'metaDescription' => 'Pobyt japonských mistrů u nás – semináře Kódókan Judo pod vedením tradičních japonských učitelů, kteří k nám jezdí od roku 2004. Historie, fotografie a zážitky.',
])]
#[Title('Pobyt japonských mistrů u nás | Judo Club Raion-ryu')]
class extends Component {}; ?>

{{--
    Pobyt japonských mistrů v novém designu (náhled /v2/pobyt-japonskych-mistru).
    Texty jsou shodné se živou stránkou pages/kodokan/pobyt-mistru, mění se jen layout a markup.
    Úvodní fotka je z pražského hombu dojo 2022 — fotka ze živého hera (2015.jpg) má na kimonech
    výrazné japonské písmo. Čtvrtou dlaždici velmistra Tanaky obstarává slideshow layoutu.
--}}
<div class="v2-mistri">
<style>
  /* ─── Stránka „Pobyt japonských mistrů" (v2) — scopováno pod .v2-mistri ── */
  .v2-mistri .page-head .section-eyebrow { margin-bottom: 14px; }
  .v2-mistri .section-sub { font-size: 17px; line-height: 1.7; color: var(--ink-mid); margin-top: 16px; max-width: 62ch; }
  .v2-mistri .section-sub strong { color: var(--ink); font-weight: 700; }

  /* Profily mistrů: úzká fotka + text, strany se střídají (prohazují se šířky sloupců). */
  .v2-mistri .masters { margin-top: 48px; }
  .v2-mistri .master-row {
    display: grid; grid-template-columns: 220px minmax(0, 1fr); gap: 40px;
    padding-block: 44px; border-top: 1px solid var(--rule); align-items: start;
  }
  .v2-mistri .master-row:last-child { border-bottom: 1px solid var(--rule); }
  .v2-mistri .master-row:nth-child(even) { grid-template-columns: minmax(0, 1fr) 220px; }
  .v2-mistri .master-row:nth-child(even) > .master-photo-wrap { grid-column: 2; grid-row: 1; }
  .v2-mistri .master-row:nth-child(even) > .master-text { grid-column: 1; grid-row: 1; }
  .v2-mistri .master-photo { width: 100%; aspect-ratio: 3/4; object-fit: cover; border: 1px solid var(--rule); background: var(--bg-alt); }
  .v2-mistri .master-dan { font-size: 13px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--accent-muted); }
  .v2-mistri .master-name { font-size: clamp(24px, 2.6vw, 32px); font-weight: 900; line-height: 1.05; margin: 8px 0 4px; }
  .v2-mistri .master-specialty { font-size: 15px; font-weight: 600; color: var(--ink-mid); margin-bottom: 18px; }
  .v2-mistri .master-body { font-size: 15px; line-height: 1.75; color: var(--ink-mid); max-width: 62ch; }
  .v2-mistri .master-body + .master-body, .v2-mistri .achievements + .master-body { margin-top: 12px; }
  .v2-mistri .master-body strong { color: var(--ink); font-weight: 700; }
  .v2-mistri .achievements { margin: 14px 0 0; border-top: 1px solid var(--rule); max-width: 62ch; }
  .v2-mistri .achievements li {
    position: relative; padding: 10px 0 10px 22px; border-bottom: 1px solid var(--rule);
    font-size: 14.5px; line-height: 1.6; color: var(--ink-mid);
  }
  .v2-mistri .achievements li::before {
    content: ''; position: absolute; left: 0; top: 17px; width: 7px; height: 7px;
    background: var(--accent); transform: rotate(45deg);
  }
  .v2-mistri .achievements li strong { color: var(--ink); font-weight: 700; }
  .v2-mistri .memoriam {
    margin-top: 18px; padding: 14px 18px; border-left: 3px solid var(--accent); background: var(--bg-alt);
    font-size: 14px; line-height: 1.7; color: var(--ink-mid); max-width: 62ch;
  }
  .v2-mistri .memoriam strong { color: var(--accent-muted); font-weight: 700; }

  /* Velmistr Tanaka: text vlevo, mřížka 2 × 2 fotek vpravo (4. dlaždice = slideshow layoutu). */
  .v2-mistri .tanaka-section { background: var(--bg-alt); }
  .v2-mistri .tanaka-grid { display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr); gap: 56px; align-items: start; margin-top: 40px; }
  .v2-mistri .tanaka-body { font-size: 16px; line-height: 1.75; color: var(--ink-mid); }
  .v2-mistri .tanaka-body + .tanaka-body { margin-top: 16px; }
  .v2-mistri .tanaka-body strong { color: var(--ink); font-weight: 700; }
  .v2-mistri .tanaka-units { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 28px; }
  .v2-mistri .unit-chip {
    font-size: 12px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase;
    color: var(--ink); border: 1px solid var(--rule); background: var(--bg); padding: 7px 12px;
  }
  .v2-mistri .tanaka-photos { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
  .v2-mistri .tanaka-photos > img,
  .v2-mistri .tanaka-photos > .slideshow { width: 100%; aspect-ratio: 3/4; object-fit: cover; object-position: 50% 15%; overflow: hidden; background: var(--ink-black); }
  .v2-mistri .tanaka-photos .slide img { object-position: 50% 15%; }

  /* Společná cesta: datum vlevo, popis a fotky vpravo. */
  .v2-mistri .visits { margin-top: 48px; }
  .v2-mistri .visit-entry {
    display: grid; grid-template-columns: 220px minmax(0, 1fr); gap: 40px;
    padding-block: 40px; border-top: 1px solid var(--rule); align-items: start;
  }
  .v2-mistri .visit-entry:last-child { border-bottom: 1px solid var(--rule); }
  .v2-mistri .visit-date { font-size: 22px; font-weight: 800; line-height: 1.1; margin-bottom: 6px; }
  .v2-mistri .visit-place { font-size: 12px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--accent-muted); }
  .v2-mistri .tl-desc { font-size: 15px; line-height: 1.75; color: var(--ink-mid); max-width: 62ch; margin-bottom: 22px; }
  .v2-mistri .tl-desc strong { color: var(--ink); font-weight: 700; }
  .v2-mistri .photo-grid img { object-position: 50% 25%; }
  .v2-mistri .photo-grid.cols-1 { grid-template-columns: 1fr; }
  .v2-mistri .photo-grid.cols-1 img { aspect-ratio: 16/9; }

  /* Závěrečný červený pás. */
  .v2-mistri .close-band { padding-block: 88px; }
  .v2-mistri .close-band .section-eyebrow { color: rgba(255,255,255,.75); }
  .v2-mistri .close-band h2 { color: #fff; font-weight: 900; font-size: clamp(32px, 5vw, 56px); line-height: 1; margin-bottom: 20px; }
  .v2-mistri .close-band p { color: #fff; font-size: 17px; line-height: 1.7; max-width: 56ch; }
  .v2-mistri .close-actions { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 32px; }
  .v2-mistri .btn-ghost.on-band { border-color: #fff; color: #fff; }
  @media (hover: hover) and (pointer: fine) {
    .v2-mistri .btn-ghost.on-band:hover { background: #fff; color: var(--ink); }
  }

  @media (max-width: 960px) {
    .v2-mistri .tanaka-grid { grid-template-columns: minmax(0, 1fr); gap: 40px; }
  }
  @media (max-width: 700px) {
    .v2-mistri .master-row, .v2-mistri .master-row:nth-child(even),
    .v2-mistri .visit-entry { grid-template-columns: minmax(0, 1fr); gap: 20px; }
    .v2-mistri .master-row:nth-child(even) > .master-photo-wrap { grid-column: 1; grid-row: 1; }
    .v2-mistri .master-row:nth-child(even) > .master-text { grid-column: 1; grid-row: 2; }
    .v2-mistri .master-photo { aspect-ratio: 4/3; object-position: 50% 25%; }
    .v2-mistri .master-row, .v2-mistri .visit-entry { padding-block: 32px; }
    .v2-mistri .close-band { padding-block: 56px; }
  }
</style>

{{-- ─── ZÁHLAVÍ ─────────────────────────────────────────────────────────── --}}
<header class="page-head">
  <div class="frame">
    <p class="section-eyebrow">Od roku 2004</p>
    <h1>Pobyt japonských<br>mistrů u nás.</h1>
    <p class="page-lead lead">
      Tréninkové pobyty mistrů, kteří přinášejí tradiční Judo přímo z Japonska. Díky nim vedeme náš oddíl jiným směrem než ryze sportovním — cestou úcty, techniky a hloubky.
    </p>
  </div>
  <div class="page-photo-wrap">
    <div class="page-photo-frame">
      <x-ui.picture name="mistri-hero" :widths="[700, 1100, 1400]" sizes="100vw" :width="1400" :height="787"
                    alt="Praha hombu dojo 2022 — společná fotka v kimonech" :eager="true" img-style="object-position: 50% 55%;" />
    </div>
    <div class="hero-plaque-frame frame">
      <p class="hero-plaque">Praha hombu dojo 2022.</p>
    </div>
  </div>
</header>

{{-- ─── ÚVOD + PROFILY MISTRŮ ──────────────────────────────────────────── --}}
<section id="mistri" class="section frame">
  <p class="section-eyebrow" data-reveal>Tréninkový pobyt japonských mistrů</p>
  <h2 class="section-title" data-reveal>Judo jiným směrem<br>než ryze sportovním</h2>
  <p class="section-sub lead" data-reveal>
    Japonští mistři do naší republiky jezdí <strong>od roku 2004</strong>. Měli jsme možnost pod nimi několikrát ročně cvičit a od té doby se snažíme vést judo tradiční cestou. Dodnes spolupracujeme s lidmi, kteří se pravidelně vzdělávají v Japonsku, a s mistry, jejichž odkaz předáváme dál.
  </p>

  <div class="masters">
    {{-- Okada --}}
    <article class="master-row">
      <div class="master-photo-wrap">
        <img class="master-photo" src="{{ asset('images/mistri/toshikazu-okada.jpg') }}" width="806" height="1400" style="object-position: 50% 0;"
             alt="Toshikazu Okada Sensei" loading="lazy" decoding="async">
      </div>
      <div class="master-text" data-reveal>
        <span class="master-dan">7. Dan Kódókan Judo</span>
        <h3 class="master-name">Toshikazu Okada Sensei</h3>
        <div class="master-specialty">Judo-Kata · Ne-waza</div>
        <p class="master-body">
          Byl přímým žákem <strong>Tsunatany Ody senseie</strong> — mistra, který spolupracoval s Jigorem Kanem při zakládání Kódókanu, „kolébky juda“. Sensei Okada se specializoval na výuku Judo-Kata a techniky Ne-waza, tedy boj na zemi: držení, škrcení, páčení, přechody, úniky a kombinace.
        </p>
        <p class="master-body">
          Rád cestoval po celém světě a vyučoval v řadě škol. V Kódókanu v Tokiu působil jako expert v metodické skupině, která má na starosti výuku Kósen Juda.
        </p>
        <div class="memoriam">
          Dne 20. 12. 2014 nás mistr navždy opustil ve věku 80 let. Vzpomínáme a děkujeme, že nám ukázal cestu Juda, po které jej můžeme následovat. <strong>Nikdy nezapomeneme.</strong>
        </div>
      </div>
    </article>

    {{-- Kaida --}}
    <article class="master-row">
      <div class="master-photo-wrap">
        <img class="master-photo" src="{{ asset('images/mistri/kajda.jpg') }}" width="1400" height="932" style="object-position: 40% 30%;"
             alt="Toshio Kaida Sensei" loading="lazy" decoding="async">
      </div>
      <div class="master-text" data-reveal>
        <span class="master-dan">8. Dan Kódókan Judo</span>
        <h3 class="master-name">Toshio Kaida Sensei</h3>
        <div class="master-specialty">Kuzushi · Tai-sabaki</div>
        <p class="master-body">
          Sensei Kaida vychoval spoustu špičkových japonských judistů. V současné době je v penzi, přesto se ale stále věnuje cvičení juda. V Japonsku vede vlastní školu juda a kliniku.
        </p>
        <p class="master-body">
          V minulosti působil jako instruktor <strong>Tokijské metropolitní policie</strong>. Jeho specializací jsou mimo jiné různé formy Kuzushi a Tai-sabaki — vychýlení a obraty těla.
        </p>
      </div>
    </article>

    {{-- Kaji --}}
    <article class="master-row">
      <div class="master-photo-wrap">
        <img class="master-photo" src="{{ asset('images/mistri/20156.jpg') }}" width="1400" height="932" style="object-position: 45% 30%;"
             alt="Yasuaki Kaji Sensei" loading="lazy" decoding="async">
      </div>
      <div class="master-text" data-reveal>
        <span class="master-dan">5. Dan Judo · 4. Dan Ju-jutsu · 2. Dan Sambo · 2. Dan Combat Wrestling</span>
        <h3 class="master-name">Yasuaki Kaji Sensei</h3>
        <div class="master-specialty">Sebeobrana · Combat Wrestling · Bodyguarding</div>
        <p class="master-body">
          Mistr je stále aktivní závodník, účastní se mnoha šampionátů v Judo a Combat-Wrestlingu nejen v Japonsku. Mezi jeho úspěchy patří:
        </p>
        <ul class="achievements">
          <li><strong>Mistr světa v Combat Wrestlingu</strong></li>
          <li>místo na US International Combat Wrestling Championship (62 kg)</li>
          <li>místo na All Japan Masters in Combat Wrestling</li>
          <li>místo na All Japan Masters in Judo (66 kg, M4)</li>
        </ul>
        <p class="master-body">
          V Japonsku má vlastní dojo, kde vyučuje špičku Japonska — přijímá žáky pouze na speciální pozvánku. Má bohaté zkušenosti z oblasti sebeobrany a bodyguardingu. V minulosti byl <strong>velitelem ochranky japonské vlády</strong> a řadu let působil jako osobní strážce japonského ministerského předsedy. Vyučoval také speciální složky armády a policie.
        </p>
      </div>
    </article>

    {{-- Hirotaka Okada --}}
    <article class="master-row">
      <div class="master-photo-wrap">
        <img class="master-photo" src="{{ asset('images/mistri/20157.jpg') }}" width="1400" height="1145" style="object-position: 50% 20%;"
             alt="Seminář s Hirotaka Okada" loading="lazy" decoding="async">
      </div>
      <div class="master-text" data-reveal>
        <span class="master-dan">8. Dan Kódókan Judo</span>
        <h3 class="master-name">Hirotaka Okada Sensei</h3>
        <div class="master-specialty">Mistr světa 1987 &amp; 1991 · Olympijský bronz 1992</div>
        <p class="master-body">
          Mistr světa z let 1987 a 1991, bronzový medailista z OH 1992 a dlouholetý trenér japonské reprezentace.
        </p>
        <p class="master-body">
          Seminář trenérů v ČR s mistrem Okadou proběhl v Praze <strong>27. 10. 2013</strong> pod záštitou ČSJu. Spočíval v metodice nácviku technik v postoji i na zemi pro mládež ve věku osmi až dvanácti let, se zaměřením především na jejich bezpečné provádění.
        </p>
      </div>
    </article>

    {{-- Fujita --}}
    <article class="master-row">
      <div class="master-photo-wrap">
        <img class="master-photo" src="{{ asset('images/mistri/fujita.JPG') }}" width="1400" height="1047" style="object-position: 50% 25%;"
             alt="Fujita Sensei" loading="lazy" decoding="async">
      </div>
      <div class="master-text" data-reveal>
        <span class="master-dan">8. Dan Kódókan · Tokio</span>
        <h3 class="master-name">Fujita Sensei</h3>
        <div class="master-specialty">Goshin Jutsu · Kata</div>
        <p class="master-body">
          Fujita sensei je <strong>nejvýše postaveným expertem na Goshin Jutsu no kata</strong> — jeho žáci získávají zlaté medaile na mistrovství světa v této katě. Vyučuje všechny kata, specializuje se však na Goshin Jutsu.
        </p>
        <p class="master-body">
          Na fotografii jsou policisté Tokijské policie, kteří vystupují v jeho výukových videích a na mistrovství světa získávají zlaté medaile. Fujita sensei vede několik týmů a kata — především Goshin Jutsu — vyučuje po celém světě.
        </p>
        <p class="master-body">
          Soukromé lekce juda a Goshin Jutsu pod jeho vedením (8. dan) přímo v <strong>Kódókanu v Tokiu</strong> — v srdci světového juda. Jedinečná možnost čerpat z nejvyššího pramene tradiční výuky.
        </p>
      </div>
    </article>
  </div>
</section>

{{-- ─── VELMISTR TANAKA ────────────────────────────────────────────────── --}}
<section id="tanaka" class="section tanaka-section">
  <div class="frame">
    <p class="section-eyebrow" data-reveal>Velmistr</p>
    <h2 class="section-title" data-reveal>Koshiro Tanaka<br>Hiko-ryu Taijutsu</h2>

    <div class="tanaka-grid">
      <div data-reveal>
        <p class="tanaka-body">
          Hiko-ryu Taijutsu je rodinný styl velmistra Tanaky. Toto bojové umění vychází ze samurajského stylu jeho rodiny. Kořeny sahají k zakladateli Fujitovi Kogovi (Fuji-ryu), který vznikl z Daitó-ryu — jeho zakladatel, mistr Takeda, byl učitelem Morihei Ueshiby, zakladatele Aikida.
        </p>
        <p class="tanaka-body">
          Mistr Tanaka je velmi energický, výjimečný člověk a velký učitel. V 80. letech bojoval 6 let ve válce v Afghánistánu a v roce 2000 v Iráku, aby zjistil, zda je připraven zemřít. <strong>Obohatil tento styl o více než 1 000 technik</strong> a o zkušenosti z bitevních polí.
        </p>
        <p class="tanaka-body">
          Dodnes vyučuje speciální jednotky po celém světě. Spolupracujeme s ním od června roku 2016 ve spolupráci se Seiken dojo — Hiko-ryu v Budapešti. Vedoucí Hiko-ryu Taijutsu Czech <strong>Filip Rubínek sensei</strong> pod jeho vedením dosáhl titulu Renshi a 6. danu.
        </p>
        <ul class="tanaka-units" aria-label="Jednotky, které velmistr Tanaka vyučoval">
          <li class="unit-chip">USA · SWAT Team</li>
          <li class="unit-chip">USA · Marines</li>
          <li class="unit-chip">Thajsko · Protidrogová jednotka</li>
          <li class="unit-chip">Francie · Policie</li>
          <li class="unit-chip">Ochranka Dalajlámy</li>
          <li class="unit-chip">Vietnam · Filipíny</li>
        </ul>
      </div>

      <div class="tanaka-photos">
        <img src="{{ asset('images/mistri/tanaka-1.jpeg') }}" width="1296" height="1944" alt="Velmistr Koshiro Tanaka – Hiko-ryu Taijutsu" loading="lazy" decoding="async">
        <img src="{{ asset('images/mistri/tanaka-2.jpeg') }}" width="1296" height="1944" alt="Velmistr Koshiro Tanaka – Hiko-ryu Taijutsu" loading="lazy" decoding="async">
        <img src="{{ asset('images/mistri/tanaka-3.jpeg') }}" width="1944" height="1296" alt="Velmistr Koshiro Tanaka – Hiko-ryu Taijutsu" loading="lazy" decoding="async">
        {{-- 4. dlaždice = slideshow layoutu (stíračka, tečky) přes zbylé fotky. --}}
        @php
          $tanakaSlides = [
              ['tanaka-4.jpeg', 1296, 1944, false],
              ['tanaka-5.jpeg', 2000, 1128, true],
              ['tanaka-6.jpeg', 1128, 2000, false],
          ];
        @endphp
        <div class="slideshow" role="group" aria-label="Další fotografie velmistra Tanaky">
          @foreach ($tanakaSlides as $i => [$file, $w, $h, $contain])
            <div @class(['slide', 'is-active' => $i === 0, 'is-contain' => $contain])
                 @if ($contain) style="--slide-fill: url('{{ asset('images/mistri/'.$file) }}');" @endif>
              <img src="{{ asset('images/mistri/'.$file) }}" width="{{ $w }}" height="{{ $h }}" alt="Velmistr Koshiro Tanaka – Hiko-ryu Taijutsu" loading="lazy" decoding="async">
            </div>
          @endforeach
          <div class="slideshow-dots" aria-hidden="true">
            @foreach ($tanakaSlides as $i => $slide)
              <span class="slideshow-dot{{ $i === 0 ? ' is-active' : '' }}"></span>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ─── SPOLEČNÁ CESTA 2016–2025 ───────────────────────────────────────── --}}
@php
  // Stejné záznamy a fotky jako živá stránka; fotka „Praha hombu dojo 2022" je úvodní fotkou záhlaví.
  $visits = [
      [
          'date' => '2016 — 2017', 'place' => 'Japonsko · spolupráce s mistry', 'cols' => 'cols-2',
          'text' => 'Spolupráce s Kaji sensei od roku 2003 a s velmistrem Tanakou od roku 2016. Tréninkové pobyty přímo v Japonsku.',
          'photos' => [['IMG_3026.JPG', 1305, 1400, 'Japonsko 2016'], ['IMG_7662.JPG', 1400, 933, 'Trénink v Japonsku']],
      ],
      [
          'date' => 'Berlín 2017', 'place' => 'Mistři z Kódókanu', 'cols' => 'cols-2',
          'text' => 'Školení juda pod japonskými mistry z Kódókanu v Berlíně.',
          'photos' => [['00002.jpg', 1400, 982, 'Školení Berlín 2017'], ['000001.JPG', 1400, 789, 'Mistři z Kódókanu']],
      ],
      [
          'date' => 'Praha 2018', 'place' => 'Velmistr Tanaka & tým', 'cols' => '',
          'text' => 'Školení v Praze s velmistrem Tanakou a jeho týmem z Japonska. V květnu navázal policejní seminář Taijutsu.',
          'photos' => [['xxxx.jpg', 1400, 758, 'Školení Praha 2018'], ['DSCF0321.JPG', 1400, 1050, 'Policejní seminář Taijutsu'], ['DSCF0245.JPG', 1400, 1213, 'Policejní seminář Taijutsu 2018']],
      ],
      [
          'date' => 'Duben 2019', 'place' => 'Honbu Dójó · Tokio', 'cols' => 'cols-1',
          'text' => 'Celý tým Hiko-ryu Taijutsu Czech s velmistrem Tanakou v hlavním dojo v Tokiu.',
          'photos' => [['jj.jpg', 1400, 893, 'Tým Hiko-ryu Czech v Tokiu 2019']],
      ],
      [
          'date' => 'Květen — Červen 2022', 'place' => 'Budapešť & Praha', 'cols' => 'cols-2',
          'text' => 'Velmistr Tanaka opět v Evropě — Siken dojo v Budapešti a hombu dojo v Praze s českým Hiko týmem.',
          'photos' => [['FB_IMG_1653473518868.jpg', 1400, 739, 'Tanaka v Evropě 2022'], ['IMG_20220526_091718.jpg', 1400, 1105, 'Siken dojo Budapešť 2022']],
      ],
      [
          'date' => 'Listopad 2022', 'place' => 'Berlín · Školení Kata', 'cols' => 'cols-1',
          'text' => 'Školení kata pod mistry z Kódókanu — Motonari Sameshima sensei (8. dan, specialista na Ju-no kata) a Shuji Ohshima sensei (7. dan, mistr světa v Nage-no katě).',
          'photos' => [['IMG_20221104_171703.jpg', 1400, 787, 'Školení kata Berlín 2022']],
      ],
      [
          'date' => 'Květen 2025', 'place' => 'Praha · Seminář', 'cols' => '',
          'text' => 'Seminář s velmistrem Tanakou v Praze. Filip Rubínek sensei zde převzal <strong>6. dan a titul Renshi</strong> v Hiko-ryu Taijutsu.',
          'photos' => [
              ['praha-2025-1.jpeg', 1600, 1200, 'Seminář Praha 2025 — Hiko-ryu Taijutsu'],
              ['praha-2025-2.jpeg', 2048, 1365, 'Seminář Praha 2025 — 6. dan a titul Renshi'],
              ['praha-2025-3.jpeg', 3284, 2848, 'Seminář Praha 2025 — Filip Rubínek a velmistr Tanaka'],
              ['praha-2025-4.jpeg', 2040, 1530, 'Seminář Praha 2025 — Hiko-ryu Taijutsu'],
              ['praha-2025-5.jpeg', 2040, 1530, 'Seminář Praha 2025 — Hiko-ryu Taijutsu'],
          ],
      ],
  ];
@endphp
<section id="cesta" class="section frame">
  <p class="section-eyebrow" data-reveal>Galerie pobytů a seminářů</p>
  <h2 class="section-title" data-reveal>Společná cesta<br>2016 — 2025</h2>

  <div class="visits">
    @foreach ($visits as $visit)
      <div class="visit-entry">
        <div data-reveal>
          <h3 class="visit-date">{{ $visit['date'] }}</h3>
          <p class="visit-place">{{ $visit['place'] }}</p>
        </div>
        <div>
          <p class="tl-desc" data-reveal>{!! $visit['text'] !!}</p>
          <div class="photo-grid {{ $visit['cols'] }}">
            @foreach ($visit['photos'] as [$file, $w, $h, $alt])
              <figure>
                <img src="{{ asset('images/mistri/'.$file) }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $alt }}" loading="lazy" decoding="async">
              </figure>
            @endforeach
          </div>
        </div>
      </div>
    @endforeach
  </div>
</section>

{{-- ─── PŘIJĎTE NA TATAMI (červený pás) ────────────────────────────────── --}}
<section class="band close-band">
  <div class="frame">
    <p class="section-eyebrow" data-reveal>Přijďte na tatami</p>
    <h2 data-reveal>Trénujte v tradici<br>japonských mistrů.</h2>
    <p data-reveal>Zkušenosti z pobytů japonských mistrů přenášíme přímo do výuky našeho oddílu. Přijďte se podívat — bez závazků.</p>
    <div class="close-actions" data-reveal>
      <a class="btn-white" href="{{ route('home.v2') }}#kontakt">Kontakt &amp; tréninky</a>
      <a class="btn-ghost on-band" href="{{ route('home.v2') }}">Zpět na úvod</a>
    </div>
  </div>
</section>

</div>
