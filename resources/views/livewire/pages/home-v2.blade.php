<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

/*
 * Náhled nového designu úvodní stránky (/v2) ke schválení klientem.
 * Layout cinematic převzatý ze sesterského webu kurzysebeobrany.cz. Texty jsou 1:1 ze
 * stávající úvodní stránky (pages/home-page), ve stejném pořadí sekcí — mění se jen
 * vzhled. Žádný text se nepřidává ani nepřepisuje (hlídá V2TextParityTest).
 * noindex + mimo sitemap; ostatní stránky webu zůstávají na layoutu `landing`,
 * proto sem nepatří žádný wire:navigate.
 */
new #[Layout('components.layouts.cinematic', ['noindex' => true, 'metaDescription' => 'Tradiční Kódókan Judo a Hiko-ryu Taijutsu v Praze 8 a ve Vodochodech. Tréninky pro děti, mládež i dospělé pod vedením japonských mistrů. Přijďte na tatami – bez závazků.'])]
#[Title('Judo Club Raion-ryu | Kódókan Judo Praha 8 & Vodochody')]
class extends Component {}; ?>

<div class="home-v2">

<!-- ─── HERO ───────────────────────────────────────────────────────────── -->
<!-- Slideshow jako pozadí vpravo, text na krémovém scrimu vlevo. -->
<style>
  .home-v2 .hero h1 .hero-accent { color: var(--accent); }
  .home-v2 .hero-body.is-first { margin-bottom: 16px; }
  .home-v2 .hero-stats { display: flex; flex-wrap: wrap; gap: 16px 40px; margin-top: 32px; padding-top: 20px; border-top: 1px solid var(--rule); }
  .home-v2 .hero-stat { display: flex; flex-direction: column; }
  .home-v2 .hero-stat-num { font-family: var(--display); font-weight: 800; font-size: clamp(28px, 3vw, 38px); line-height: 1; color: var(--ink); }
  .home-v2 .hero-stat-label { font-size: 12px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--ink-mid); margin-top: 6px; }
</style>
<section class="hero">
@php
// Pořadí snímků je pevné: první snímek je přednačten jako LCP obrázek v <head>
// (layouts/cinematic) — při jeho výměně uprav i tamní preload.
// 'fit' => 'contain': snímek na výšku nebo s lidmi až u okraje se ukáže celý,
// volné okraje vyplní jeho rozmazaná kopie (ořez by usekl hlavy).
// hero5 (plakát s japonským písmem) záměrně chybí — na webu nesmí být japonské znaky.
$slides = [
    ['name' => 'hero-rozcvicka', 'widths' => [800, 1200, 1600, 2000], 'width' => 2000, 'height' => 1500, 'position' => '50% 60%'],
    ['name' => 'hero-trener', 'widths' => [800, 1200, 1600], 'width' => 1600, 'height' => 1062, 'fit' => 'contain'],
    ['name' => 'hero-tatami', 'widths' => [800, 1200, 1600, 2000], 'width' => 2000, 'height' => 1500, 'position' => '50% 65%'],
    ['name' => 'hero-radost', 'widths' => [800, 1200, 1600], 'width' => 1600, 'height' => 1062, 'fit' => 'contain'],
    ['name' => 'hero-skok', 'widths' => [800, 1200], 'width' => 1200, 'height' => 1600, 'fit' => 'contain'],
    ['name' => 'hero-skupina', 'widths' => [800, 1200, 1600, 2000], 'width' => 2000, 'height' => 1500, 'fit' => 'contain'],
];
@endphp
  <div class="hero-bg slideshow" role="group" aria-label="Fotografie z tréninku">
    @foreach ($slides as $i => $slide)
      @php
        $contain = ($slide['fit'] ?? 'cover') === 'contain';
        $fill = $contain ? "url('".asset("images/v2/{$slide['name']}-".min($slide['widths']).'.jpg')."')" : null;
        $slideClass = \Illuminate\Support\Arr::toCssClasses(['slide', 'is-active' => $i === 0, 'is-contain' => $contain]);
      @endphp
      <x-ui.picture
        :class="$slideClass"
        :style="$fill ? '--slide-fill: '.$fill.';' : null"
        :name="$slide['name']" :widths="$slide['widths']" sizes="(max-width: 900px) 100vw, 60vw"
        :width="$slide['width']" :height="$slide['height']" alt="Trénink juda v JC Raion-Ryu"
        :eager="$i === 0"
        :img-style="isset($slide['position']) ? '--hero-pos: '.$slide['position'].';' : null" />
    @endforeach
    <div class="slideshow-dots" aria-hidden="true">
      @foreach ($slides as $i => $slide)
        <span class="slideshow-dot{{ $i === 0 ? ' is-active' : '' }}"></span>
      @endforeach
    </div>
  </div>
  <div class="frame">
  <div class="hero-text">
    <div class="hero-stagger">
      <div class="hero-kicker">Od roku 2010 · Praha 8 &amp; Vodochody</div>
      <h1>Bojové umění.<br>Tradice.<br><span class="hero-accent">Judo.</span></h1>
      <p class="hero-body is-first">
        Kódókan Judo není jen sport — je to cesta, bojové umění s možností soutěže. V naší škole navazujeme na tradiční formu výuky po vzoru zakladatele prof. Jigora Kana. Cvičíme pod vedením japonských mistrů, se kterými se setkáváme osobně. Máme pobočku na Praze 8 a v obci Vodochody.
      </p>
      <p class="hero-body">
        Kódókan Judo je tradiční japonské bojové umění, které založil profesor Jigoró Kanó v roce 1882. Judo překládáme jako „jemná cesta". Od roku 1964 se stalo Judo také olympijským sportem.
      </p>
      <div class="hero-actions">
        <a href="#kontakt" class="btn-primary">Začněte trénovat</a>
        <a href="#judo" class="btn-ghost">Poznat Judo</a>
      </div>
      <p class="hero-micronote">První trénink zdarma · bez závazků</p>
      <div class="hero-stats">
        <div class="hero-stat"><span class="hero-stat-num">2010</span><span class="hero-stat-label">Rok vzniku</span></div>
        <div class="hero-stat"><span class="hero-stat-num">5+</span><span class="hero-stat-label">Japonských mistrů</span></div>
        <div class="hero-stat"><span class="hero-stat-num">1882</span><span class="hero-stat-label">Vznik Kódókanu</span></div>
      </div>
    </div>
  </div>
  </div>
</section>

<!-- ─── MAXIMY ─────────────────────────────────────────────────────────── -->
<style>
  .home-v2 .maxims-section { background: var(--bg-alt); padding-block: 72px; }
  .home-v2 .maxims { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 0 48px; }
  .home-v2 .maxim { padding-top: 24px; border-top: 2px solid var(--ink); }
  .home-v2 .maxim-romaji { display: block; font-size: 13px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--accent-muted); margin-bottom: 10px; }
  .home-v2 .maxim-title { font-family: var(--display); font-size: clamp(22px, 2.2vw, 28px); font-weight: 800; text-transform: uppercase; line-height: 1.05; color: var(--ink); margin-bottom: 10px; }
  .home-v2 .maxims .maxim-body { font-size: 15px; line-height: 1.7; margin-bottom: 0; }
  @media (max-width: 860px) { .home-v2 .maxims { grid-template-columns: 1fr; gap: 32px; } }
</style>
<section class="maxims-section">
  <div class="frame maxims">
    <div class="maxim" data-reveal>
      <span class="maxim-romaji">Ju yoku go o seisu</span>
      <div class="maxim-title">Jemnost ovládá sílu</div>
      <p class="maxim-body">Základní princip Juda — technika a obratnost vítězí nad hrubou silou.</p>
    </div>
    <div class="maxim" data-reveal>
      <span class="maxim-romaji">Jita kyoei</span>
      <div class="maxim-title">Vzájemný prospěch a prosperita</div>
      <p class="maxim-body">Judo se cvičí ve dvojici — spolupráce je podmínkou růstu obou.</p>
    </div>
    <div class="maxim" data-reveal>
      <span class="maxim-romaji">Seiryoku zen yo</span>
      <div class="maxim-title">Minimální úsilí, maximální účinnost</div>
      <p class="maxim-body">Každý pohyb má svůj smysl. Nic navíc, nic zbytečně.</p>
    </div>
  </div>
</section>

<!-- ─── HISTORIE ───────────────────────────────────────────────────────── -->
<style>
  .home-v2 .history-grid { display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 64px; align-items: start; }
  .home-v2 .history-text { margin-top: 28px; }
  .home-v2 .about-body { font-size: 17px; line-height: 1.75; color: var(--ink-mid); }
  .home-v2 .about-body + .about-body { margin-top: 18px; }
  .home-v2 .about-body strong { color: var(--ink); }
  .home-v2 .history-grid .btn-ghost { margin-top: 32px; }
  .home-v2 .history-photo { margin: 0; }
  .home-v2 .history-photo img { display: block; width: 100%; height: auto; aspect-ratio: 1 / 2; object-fit: cover; object-position: 50% 20%; filter: grayscale(1); }
  .home-v2 .history-photo figcaption { font-size: 12px; color: var(--ink-mid); margin-top: 10px; line-height: 1.5; }
  @media (max-width: 860px) {
    .home-v2 .history-grid { grid-template-columns: 1fr; gap: 40px; }
    .home-v2 .history-photo { max-width: 280px; }
  }
</style>
<section id="judo" class="section frame">
  <div class="history-grid">
    <div>
      <p class="section-eyebrow" data-reveal>Historie</p>
      <h2 class="section-title" data-reveal>Od chrámu Eishoji<br>na naše tatami</h2>
      <div class="history-text" data-reveal>
        <p class="about-body">
          Kódókan Judo vzniklo v roce 1882, kdy profesor Jigoro Kano — sám zprvu terč šikany — otevřel školu v tokijském chrámu s devíti žáky. Vycházel z tradičního ju-jutsu a vytvořil umění dostupné každému: bezpečné, účinné, hluboce filozofické.
        </p>
        <p class="about-body">
          Do Československa přivezl Judo prof. František Smotlacha již v letech 1907–1910. Jigoro Kano naše území osobně navštívil třikrát — v letech 1933 a 1936. V roce 1964 se Judo stalo olympijským sportem.
        </p>
        <p class="about-body">
          Náš oddíl <strong>JC Raion-Ryu</strong> vznikl v září 2010 pod vedením senseie Filipa Rubínka, který osobně studoval pod japonskými mistry včetně velmistra Koshira Tanaky (10. dan), u nějž dosáhl titulu <em>Renshi</em> a hodnosti 6. dan.
        </p>
      </div>
      <a href="#mistri" class="btn-ghost">Japonští mistři u nás</a>
    </div>
    <figure class="history-photo" data-reveal>
      <x-ui.picture name="kano" :widths="[262]" sizes="300px" :width="262" :height="524" alt="Jigoro Kano, zakladatel juda" />
      <figcaption>Foto: Jigoro Kano / archiv / tatami Kódókan</figcaption>
    </figure>
  </div>
</section>

<!-- ─── TECHNIKY ───────────────────────────────────────────────────────── -->
<style>
  .home-v2 .tech-section { background: var(--bg-alt); }
  .home-v2 .tech-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); column-gap: 56px; margin-top: 48px; border-top: 1px solid var(--ink); }
  .home-v2 .tech-item { display: grid; grid-template-columns: 3rem minmax(0, 1fr); gap: 4px 20px; padding: 28px 0; border-bottom: 1px solid var(--rule); }
  .home-v2 .tech-num { grid-row: span 3; font-family: var(--display); font-weight: 800; font-size: 28px; line-height: 1; color: var(--accent); }
  .home-v2 .tech-item h3 { font-size: clamp(22px, 2.2vw, 28px); font-weight: 800; line-height: 1.05; }
  .home-v2 .tech-sub { font-size: 13px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: var(--ink-mid); }
  .home-v2 .tech-body { font-size: 15px; line-height: 1.7; color: var(--ink-mid); margin-top: 6px; }
  @media (max-width: 780px) { .home-v2 .tech-list { grid-template-columns: 1fr; } }
</style>
<section id="techniky" class="section tech-section">
  <div class="frame">
    <p class="section-eyebrow" data-reveal>Techniky</p>
    <h2 class="section-title" data-reveal>Systém Kódókan Judo</h2>
    @php
      $techniques = [
          ['Tachi-waza', 'Techniky boje v postoji', 'Hody rukama (Te-waza), bokem (Koshi-waza) a nohama (Ashi-waza). Základ soutěžního i tradičního juda.'],
          ['Ne-waza', 'Techniky na zemi', 'Souhrnný název boje na zemi. Rozlišuje se na techniky Katame-waza (znehybnění) — Osaekomi-waza (držení), Kansetsu-waza (páčení) a Shime-waza (škrcení).'],
          ['Kata', 'Přesně definované formy', 'Osm tradičních kat v Kódókanu. Od Nage no Kata po Koshiki no Kata. Cesta k pochopení principů juda.'],
          ['Sutemi-waza', 'Techniky strhů', 'Hody pomocí strhu, při nichž bojovník strhne soupeře k zemi a využije toho k hodu. Pokročilá škola juda.'],
          ['Goshin Jutsu', 'Moderní sebeobrana', '21 technik sebeobrany vzniklých po roce 1956. Zahrnuje obranu proti noži, tyči i střelné zbrani.'],
          ['Atemi-waza', 'Údery a kopy', 'Techniky úderů na citlivá místa. Součást tradičního juda, dnes zachovány v katách.'],
      ];
    @endphp
    <div class="tech-list">
      @foreach ($techniques as $i => [$name, $sub, $body])
        <article class="tech-item" data-reveal>
          <span class="tech-num">{{ sprintf('%02d', $i + 1) }}</span>
          <h3>{{ $name }}</h3>
          <span class="tech-sub">{{ $sub }}</span>
          <p class="tech-body">{{ $body }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>

<!-- ─── JUDO PRO DĚTI ──────────────────────────────────────────────────── -->
<style>
  .home-v2 .children-grid { display: grid; grid-template-columns: minmax(0, 5fr) minmax(0, 6fr); gap: 64px; align-items: start; }
  .home-v2 .children-show { margin: 0; position: sticky; top: calc(var(--header-h) + 24px); }
  .home-v2 .children-show .slideshow { aspect-ratio: 4 / 5; overflow: hidden; background: var(--bg-alt); }
  .home-v2 .children-text { margin-top: 28px; }
  .home-v2 .children-stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); margin-top: 36px; border: 1px solid var(--rule); }
  .home-v2 .children-stat { padding: 20px 16px; text-align: center; }
  .home-v2 .children-stat + .children-stat { border-left: 1px solid var(--rule); }
  .home-v2 .children-stat-num { font-family: var(--display); font-weight: 800; font-size: 32px; line-height: 1; color: var(--ink); }
  .home-v2 .children-stat-label { font-size: 12px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--ink-mid); margin-top: 6px; }
  .home-v2 .children-grid .btn-primary { margin-top: 32px; }
  .home-v2 .children-coach { margin: 72px auto 0; max-width: 300px; text-align: center; }
  .home-v2 .children-coach img { display: block; width: 100%; height: auto; }
  .home-v2 .children-coach figcaption { font-size: 13px; letter-spacing: .04em; color: var(--ink-mid); margin-top: 12px; }
  .home-v2 .children-benefits { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); margin-top: 72px; border-top: 1px solid var(--ink); }
  .home-v2 .children-benefit { padding: 28px 28px 8px 0; }
  .home-v2 .children-benefit + .children-benefit { padding-left: 28px; border-left: 1px solid var(--rule); }
  .home-v2 .children-benefit-icon { width: 40px; height: 40px; background: var(--accent); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; }
  .home-v2 .children-benefit-title { font-family: var(--display); font-size: 22px; font-weight: 800; text-transform: uppercase; line-height: 1.1; color: var(--ink); margin-bottom: 10px; }
  .home-v2 .children-benefit p { font-size: 15px; line-height: 1.7; color: var(--ink-mid); }
  @media (max-width: 900px) {
    .home-v2 .children-grid { grid-template-columns: 1fr; gap: 40px; }
    .home-v2 .children-show { position: static; }
    .home-v2 .children-benefits { grid-template-columns: 1fr; }
    .home-v2 .children-benefit, .home-v2 .children-benefit + .children-benefit { padding: 24px 0 8px; border-left: 0; border-top: 1px solid var(--rule); }
    .home-v2 .children-benefit:first-child { border-top: 0; }
  }
</style>
@php
  // Fotky dětí jako na živé úvodní stránce (public/images/deti), v2 sady deti-foto-{n}.
  // Snímky na šířku se v rámu na výšku ukážou celé (.is-contain), okraje vyplní rozmazaná kopie.
  $detiPhotos = [
      ['n' => 1, 'height' => 664], ['n' => 2, 'height' => 1333], ['n' => 3, 'height' => 2216, 'contain' => true],
      ['n' => 4, 'height' => 451], ['n' => 5, 'height' => 1333], ['n' => 6, 'height' => 667],
      ['n' => 7, 'height' => 750], ['n' => 8, 'height' => 750], ['n' => 9, 'height' => 1333],
      ['n' => 10, 'height' => 1333], ['n' => 11, 'height' => 1333], ['n' => 12, 'height' => 1333],
  ];
@endphp
<section id="deti" class="section frame">
  <div class="children-grid">
    <figure class="children-show">
      <div class="slideshow" role="group" aria-label="Fotografie dětí na tréninku">
        @foreach ($detiPhotos as $i => $photo)
          @php
            $isContain = ($photo['contain'] ?? false) || $photo['height'] < 1000;
            $fill = $isContain ? "url('".asset("images/v2/deti-foto-{$photo['n']}-600.jpg")."')" : null;
            $slideClass = \Illuminate\Support\Arr::toCssClasses(['slide', 'is-active' => $i === 0, 'is-contain' => $isContain]);
          @endphp
          <x-ui.picture
            :class="$slideClass"
            :style="$fill ? '--slide-fill: '.$fill.';' : null"
            :name="'deti-foto-'.$photo['n']" :widths="[600, 1000]" sizes="(max-width: 900px) 100vw, 45vw"
            :width="1000" :height="$photo['height']" alt="Děti na tréninku juda" />
        @endforeach
        <div class="slideshow-dots" aria-hidden="true">
          @foreach ($detiPhotos as $i => $photo)
            <span class="slideshow-dot{{ $i === 0 ? ' is-active' : '' }}"></span>
          @endforeach
        </div>
      </div>
    </figure>
    <div>
      <p class="section-eyebrow" data-reveal>Judo pro děti</p>
      <h2 class="section-title" data-reveal>Bezpečné umění<br>pro každé dítě</h2>
      <div class="children-text" data-reveal>
        <p class="about-body">
          Judo je ideálním sportem pro děti od <strong>5 let</strong> věku. Buduje nejen sebevědomí, koordinaci, respekt a úctu k ostatním, schopnost soustředění se a rozhodnutí, čest a vnitřní hodnoty, ale i návyky sebeobrany. Jedná se o čisté, bezpečné umění. Judo bylo světovou organizací UNESCO doporučeno pro mládež jako vhodný sport.
        </p>
        <p class="about-body">
          V našem oddílu JC Raion-Ryu bereme výuku dětí vážně. Tréninky jsou přizpůsobeny věku, vedeny hravou formou a zaměřeny na postupné budování techniky. Děti se u nás cítí dobře — a výsledky přicházejí samy.
        </p>
        <p class="about-body">
          Judo dětem dává víc než jen pohyb: učí je zvládat prohry, ctít pravidla a pomáhat si navzájem a další hodnoty, které zůstávají na celý život.
        </p>
      </div>
      <div class="children-stats" data-reveal>
        <div class="children-stat"><div class="children-stat-num">5+</div><div class="children-stat-label">Věk od</div></div>
        <div class="children-stat"><div class="children-stat-num">2×</div><div class="children-stat-label">Týdně</div></div>
        <div class="children-stat"><div class="children-stat-num">∞</div><div class="children-stat-label">Na celý život</div></div>
      </div>
      <a href="#kontakt" class="btn-primary">Přihlásit dítě</a>
    </div>
  </div>

  <figure class="children-coach" data-reveal>
    <x-ui.picture name="instruktori-filip" :widths="[450, 700, 902]" sizes="300px" :width="902" :height="1021" alt="Filip Rubínek" />
    <figcaption>Filip Rubínek — vedoucí trenér</figcaption>
  </figure>

  <div class="children-benefits">
    <div class="children-benefit" data-reveal>
      <div class="children-benefit-icon" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><circle cx="10" cy="10" r="8" stroke="white" stroke-width="1.5"/><path d="M10 6v4l3 2" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>
      </div>
      <div class="children-benefit-title">Koordinace &amp; pohyb</div>
      <p>Judo rozvíjí prostorovou orientaci, rovnováhu a celkovou motoriku. Děti se pohybují s jistotou a grácií.</p>
    </div>
    <div class="children-benefit" data-reveal>
      <div class="children-benefit-icon" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M10 3l2 5h5l-4 3 1.5 5L10 13l-4.5 3L7 11 3 8h5z" stroke="white" stroke-width="1.5" stroke-linejoin="round"/></svg>
      </div>
      <div class="children-benefit-title">Sebevědomí &amp; respekt</div>
      <p>Postupné zvládání technik buduje zdravé sebevědomí. Úklona před zápasem a po něm učí úctě k soupeři.</p>
    </div>
    <div class="children-benefit" data-reveal>
      <div class="children-benefit-icon" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"><path d="M6 10c0-2.2 1.8-4 4-4s4 1.8 4 4-1.8 4-4 4" stroke="white" stroke-width="1.5" stroke-linecap="round"/><path d="M10 3v2M10 15v2M3 10h2M15 10h2" stroke="white" stroke-width="1.5" stroke-linecap="round"/></svg>
      </div>
      <div class="children-benefit-title">Soustředění &amp; disciplína</div>
      <p>Rituály tréninku — nástup, ticho, pozornost — přirozeně trénují schopnost soustředit se. Efekt i ve škole.</p>
    </div>
  </div>
</section>

<!-- ─── JAPONŠTÍ MISTŘI ────────────────────────────────────────────────── -->
<style>
  .home-v2 .masters-section { background: var(--bg-alt); }
  .home-v2 .masters-intro { font-size: 17px; line-height: 1.7; color: var(--ink-mid); margin-top: 16px; }
  .home-v2 .masters-ledger { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); margin-top: 48px; border-top: 1px solid var(--rule); border-left: 1px solid var(--rule); }
  .home-v2 .master-cell { padding: 28px 28px 32px; border-right: 1px solid var(--rule); border-bottom: 1px solid var(--rule); }
  .home-v2 .master-dan { font-size: 13px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--accent-muted); }
  .home-v2 .master-name { font-family: var(--display); font-size: clamp(22px, 2vw, 26px); font-weight: 800; text-transform: uppercase; line-height: 1.1; margin: 8px 0 4px; }
  .home-v2 .master-specialty { font-size: 13px; color: var(--ink-mid); margin-bottom: 14px; }
  .home-v2 .master-body { font-size: 15px; line-height: 1.7; color: var(--ink-mid); }
  .home-v2 .master-more { position: relative; display: flex; flex-direction: column; justify-content: flex-end; gap: 8px; background: var(--ink-black); color: var(--bg); text-decoration: none; }
  .home-v2 .master-more .master-dan { color: rgba(247,244,239,.6); }
  .home-v2 .master-more .master-name { color: var(--bg); }
  .home-v2 .master-more-arrow { font-size: 28px; color: var(--accent); transition: translate 200ms var(--ease-out); }
  @media (hover: hover) and (pointer: fine) { .home-v2 .master-more:hover .master-more-arrow { translate: 6px 0; } }
  @media (max-width: 1000px) { .home-v2 .masters-ledger { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 640px) { .home-v2 .masters-ledger { grid-template-columns: 1fr; } .home-v2 .master-cell { padding: 24px 20px; } }
</style>
<section id="mistri" class="section masters-section">
  <div class="frame">
    <p class="section-eyebrow" data-reveal>Japonští mistři u nás</p>
    <h2 class="section-title" data-reveal>Přímá linie<br>z Kódókanu</h2>
    <p class="masters-intro" data-reveal>
      Od roku 2004 k nám pravidelně jezdí japonští mistři. Jejich přítomnost formuje náš přístup k judu — vedeme jej tradičním směrem, nikoli ryze sportovním. Každý seminář je nezapomenutelnou zkušeností.
    </p>
    @php
      // Těla jsou statické HTML řetězce (Tanaka má <em>Renshi</em> jako živá stránka).
      $masters = [
          ['7. Dan Judo', 'Toshikazu Okada Sensei', 'Kata · Ne-waza', 'Přímý žák Tsunatany Ody senseie — mistra, který spolupracoval přímo s Jigorem Kanem při zakládání Kódókanu. Sensei Okada byl expertem metodické skupiny Kódókanu pro výuku Kata. Navštívil nás opakovaně, dokud nezemřel 20. 12. 2014 ve věku 80 let. Vzpomínáme.'],
          ['8. Dan Judo', 'Oshio Kaida Sensei', 'Kuzushi · Tai-sabaki', 'Vychoval mnoho špičkových japonských judistů. Bývalý instruktor Tokijské metropolitní policie. Specializuje se na formy Kuzushi a Tai-sabaki — vychýlení a obraty těla. V penzi stále aktivně cvičí a vede vlastní školu v Japonsku.'],
          ['5. Dan Judo · 4. Dan Ju-jutsu', 'Yasuaki Kaji Sensei', 'Sebeobrana · Combat Wrestling', 'Aktivní závodník s tituly v Judo i Combat Wrestlingu. Velitel ochranky japonské vlády, osobní strážce japonského premiéra. Vyučoval speciální složky armády a policie. V Japonsku přijímá žáky pouze na pozvání.'],
          ['10. Dan Hiko-ryu Taijutsu', 'Velmistr Koshiro Tanaka', 'Samurajský styl · Bojové umění', 'Výjimečný učitel a bojovník. Původně samurajský styl FUJI-ryu rozšířil o více než 1 000 technik a vytvořil vlastní styl Hiko-ryu Taijutsu a Kodachi, který obohatil svými zkušenostmi z válečných polí. Vyučoval SWAT, MARINES, speciální jednotky v Evropě i Asii. Byl ochráncem Jeho Svatosti Dalajlámy. Je potomkem samurajské rodiny. Sensei Rubínek pod jeho vedením dosáhl titulu <em>Renshi</em> a 6. danu.'],
          ['8. Dan Judo', 'Hirotaka Okada Sensei', 'Mistrovství světa 1987 & 1991 · Olympijský bronz 1992', 'Mistr světa a olympijský medailista. Pod záštitou ČSJu vedl v Praze v roce 2013 seminář metodiky nácviku technik pro mládež 8–12 let, zaměřený na jejich bezpečné provádění. Dlouholetý trenér japonské reprezentace.'],
      ];
    @endphp
    <div class="masters-ledger">
      @foreach ($masters as [$dan, $name, $specialty, $body])
        <article class="master-cell" data-reveal>
          <span class="master-dan">{{ $dan }}</span>
          <h3 class="master-name">{{ $name }}</h3>
          <div class="master-specialty">{{ $specialty }}</div>
          <p class="master-body">{!! $body !!}</p>
        </article>
      @endforeach
      <a class="master-cell master-more" href="{{ route('v2.masters-stay') }}">
        <span class="master-dan">Galerie &amp; profily</span>
        <span class="master-name">Pobyt japonských mistrů u nás</span>
        <span class="master-more-arrow" aria-hidden="true">→</span>
      </a>
    </div>
  </div>
</section>

<!-- ─── TRÉNINK V JAPONSKU + VLADIMÍR LORENZ ───────────────────────────── -->
<style>
  .home-v2 .japan { overflow: hidden; }
  .home-v2 .japan-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 0; align-items: stretch; }
  .home-v2 .japan-left { padding: 96px 56px 96px 0; }
  .home-v2 .japan-photo { margin-top: 32px; }
  .home-v2 .japan-photo img { display: block; width: 100%; height: auto; aspect-ratio: 4 / 3; object-fit: cover; }
  .home-v2 .japan-quote { margin-top: 40px; padding-top: 32px; border-top: 1px solid var(--rule); }
  .home-v2 .japan-quote blockquote { font-size: 19px; line-height: 1.6; color: var(--ink); padding-left: 18px; border-left: 2px solid var(--accent); max-width: 52ch; }
  .home-v2 .japan-quote-author { font-size: 12px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--ink-mid); margin-top: 12px; }
  .home-v2 .japan-right { position: relative; background: var(--ink-black); color: var(--bg); padding: 96px 56px; }
  .home-v2 .japan-right::after { content: ''; position: absolute; top: 0; bottom: 0; left: 100%; width: 100vw; background: var(--ink-black); }
  .home-v2 .japan-right .section-eyebrow { color: var(--accent); }
  .home-v2 .japan-right .section-title { color: #fff; }
  .home-v2 .lorenz-portrait { float: right; width: min(42%, 220px); margin: 0 0 20px 28px; }
  .home-v2 .lorenz-portrait img { display: block; width: 100%; height: auto; filter: grayscale(1); }
  .home-v2 .japan-right-body { font-size: 16px; line-height: 1.75; color: rgba(247,244,239,.78); }
  .home-v2 .japan-right-body:first-of-type { margin-top: 24px; }
  .home-v2 .japan-right-body + .japan-right-body { margin-top: 20px; }
  .home-v2 .lorenz-stats { clear: both; display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-top: 48px; padding-top: 24px; border-top: 1px solid rgba(247,244,239,.18); }
  .home-v2 .lorenz-stat-num { font-family: var(--display); font-weight: 800; font-size: 32px; line-height: 1; color: #fff; }
  .home-v2 .lorenz-stat-label { font-size: 12px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: rgba(247,244,239,.55); margin-top: 6px; }
  @media (max-width: 960px) {
    .home-v2 .japan-grid { grid-template-columns: 1fr; width: 100%; }
    .home-v2 .japan-left { padding: 64px 24px; }
    .home-v2 .japan-right { padding: 64px 24px; }
    .home-v2 .japan-right::after { display: none; }
  }
</style>
<section id="japonsko" class="japan">
  <div class="frame japan-grid">
    <div class="japan-left">
      <p class="section-eyebrow" data-reveal>Trénink v Japonsku</p>
      <h2 class="section-title" data-reveal>Přímo ve škole<br>Kódókan v Tokiu</h2>
      <div class="history-text" data-reveal>
        <p class="about-body">
          V letech 2016 a 2019 absolvovali někteří instruktoři klubu studijní pobyty v Japonsku. Tréninky probíhaly přímo ve škole Kódókan v Tokiu i v dalších tradičních školách v okolí.
        </p>
        <p class="about-body">
          Zkušenosti z tréninků přenášíme do výuky v našem klubu. Tato přímá spojitost s japonskou tradicí odlišuje JC Raion-Ryu od většiny českých oddílů.
        </p>
      </div>
      <div class="japan-photo" data-reveal>
        <x-ui.picture name="japonsko-2016" :widths="[600, 1000]" sizes="(max-width: 960px) 100vw, 45vw" :width="1000" :height="1073"
                      alt="Instruktor klubu s japonským trenérem při pobytu v Japonsku" />
      </div>
      <div class="japan-quote" data-reveal>
        <p class="section-eyebrow">Osobní odkaz</p>
        <blockquote>
          „Měl jsem možnost mistra Vladimíra Lorenze zažít osobně v letech 2004–2010. Nikdy nezapomenu na jeho odkaz. Děkuji!"
        </blockquote>
        <p class="japan-quote-author">— Filip Rubínek, sensei · 6. dan</p>
      </div>
    </div>
    <div class="japan-right">
      <figure class="lorenz-portrait" data-reveal>
        <x-ui.picture name="lorenz" :widths="[500, 900]" sizes="220px" :width="900" :height="1352" alt="Vladimír Lorenz" />
      </figure>
      <p class="section-eyebrow" data-reveal>Vladimír Lorenz</p>
      <h2 class="section-title" data-reveal>Legenda<br>českého juda</h2>
      <p class="japan-right-body" data-reveal>
        Vladimír Lorenz (1925–2010), držitel 8. danu Judo, byl klíčovou postavou bojových umění v ČR. Za druhé světové války člen protifašistického odboje. Osobní sekretář a žák japonského mistra Dr. Yunyu Kitayami, který mu zprostředkoval setkání s legendou — Kyuze Mifune (10. dan).
      </p>
      <p class="japan-right-body" data-reveal>
        Zakladatel Aikido v Česku, zakladatel oddílu Judo v Hradci Králové a dalších oddílů po celé ČR. Nezapomenutelná osobnost, jejíž odkaz žije dál.
      </p>
      <div class="lorenz-stats" data-reveal>
        <div><div class="lorenz-stat-num">8. dan</div><div class="lorenz-stat-label">Kódókan Judo</div></div>
        <div><div class="lorenz-stat-num">1925–2010</div><div class="lorenz-stat-label">Osobní legenda</div></div>
      </div>
    </div>
  </div>
</section>

<!-- ─── KONTAKT: červený pás s úvodem + čtyři bloky kontaktů ───────────── -->
<!-- Tři fotky v celku (bez ořezu) v jedné řadě: sloupce mají poměr podle poměru stran snímků,
     takže vyjdou stejně vysoké. Černobíle, ať na červené nekřičí barvy haly. -->
<style>
  .home-v2 .band-home { padding-block: 88px; }
  .home-v2 .band-home-intro { display: grid; grid-template-columns: 1.1fr .9fr; gap: 24px 48px; align-items: end; margin-bottom: 48px; }
  .home-v2 .band-home .section-eyebrow { color: rgba(255,255,255,.8); }
  .home-v2 .band-home-intro h2 { margin-bottom: 0; }
  .home-v2 .band-home-lead { font-size: 17px; line-height: 1.7; color: #fff; }
  .home-v2 .band-home-lead + .band-support { margin-top: 14px; font-weight: 700; max-width: none; }
  .home-v2 .band-gallery { display: grid; grid-template-columns: .75fr 2.217fr .75fr; gap: 16px; }
  .home-v2 .band-gallery img { display: block; width: 100%; height: auto; filter: grayscale(1); }
  .home-v2 .contact-ledger { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); border-top: 1px solid var(--ink); }
  .home-v2 .contact-cell { padding: 28px 28px 8px 0; }
  .home-v2 .contact-cell + .contact-cell { padding-left: 28px; border-left: 1px solid var(--rule); }
  .home-v2 .contact-cell-title { font-size: 13px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--accent-muted); margin-bottom: 10px; }
  .home-v2 .contact-cell-name { font-family: var(--display); font-size: 22px; font-weight: 800; text-transform: uppercase; line-height: 1.1; margin-bottom: 12px; color: var(--ink); }
  .home-v2 .contact-cell p { font-size: 15px; line-height: 1.75; color: var(--ink-mid); }
  .home-v2 .contact-cell p strong { color: var(--ink); font-weight: 600; }
  .home-v2 .map-pin { display: inline-flex; vertical-align: -4px; margin-left: 6px; color: var(--accent); padding: 2px; }
  .home-v2 .map-pin svg { width: 18px; height: 18px; }
  .home-v2 .map-pin:hover { color: var(--accent-muted); }
  @media (max-width: 900px) {
    .home-v2 .band-home { padding-block: 56px; }
    .home-v2 .band-home-intro { grid-template-columns: 1fr; margin-bottom: 32px; }
  }
  @media (max-width: 700px) {
    .home-v2 .band-gallery { grid-template-columns: 1fr 1fr; gap: 12px; }
    .home-v2 .band-gallery > :nth-child(2) { grid-column: 1 / -1; grid-row: 1; }
  }
  @media (max-width: 1000px) {
    .home-v2 .contact-ledger { grid-template-columns: 1fr 1fr; }
    .home-v2 .contact-cell:nth-child(3) { padding-left: 0; border-left: 0; }
  }
  @media (max-width: 600px) {
    .home-v2 .contact-ledger { grid-template-columns: 1fr; }
    .home-v2 .contact-cell, .home-v2 .contact-cell + .contact-cell { padding: 24px 0 8px; border-left: 0; border-top: 1px solid var(--rule); }
    .home-v2 .contact-cell:first-child { border-top: 0; }
  }
</style>
@php
  $mapBase = 'https://mapy.cz/zakladni?q=';
  $mapPinSvg = '<svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s6.4-5.3 6.4-10.4a6.4 6.4 0 1 0-12.8 0C5.6 15.7 12 21 12 21z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="10.4" r="2.3" stroke="currentColor" stroke-width="1.7"/></svg>';
@endphp
<section id="kontakt" class="band band-home">
  <div class="frame">
    <div class="band-home-intro">
      <div>
        <p class="section-eyebrow" data-reveal>Kontakt &amp; Tréninky</p>
        <h2 data-reveal>Přijďte na tatami</h2>
      </div>
      <div data-reveal>
        <p class="band-home-lead">
          Trénujeme na Praze 8 a v obci Vodochody. Vítáme začátečníky i pokročilé, děti i dospělé. Stačí přijít a podívat se — bez závazků.
        </p>
        <p class="band-support">Přijďte si první trénink vyzkoušet zdarma — stačí dorazit.</p>
      </div>
    </div>
    <div class="band-gallery">
      <x-ui.picture name="pozvanka-zinenky" :widths="[600, 1000]" sizes="(max-width: 700px) 50vw, 20vw"
                    :width="1000" :height="1333" alt="Děti v kimonech nesou žíněnku" />
      <x-ui.picture name="pozvanka-newaza" :widths="[800, 1400, 2000]" sizes="(max-width: 700px) 100vw, 60vw"
                    :width="2000" :height="902" alt="Děti v kimonech při boji na zemi na modré žíněnce" />
      <x-ui.picture name="pozvanka-oltar" :widths="[600, 1000]" sizes="(max-width: 700px) 50vw, 20vw"
                    :width="1000" :height="1333" alt="Dívka v kimonu klečí u obrázku v tělocvičně" />
    </div>
  </div>
</section>
<section class="section frame" aria-label="Kontakt">
  <div class="contact-ledger">
    <div class="contact-cell" data-reveal>
      <div class="contact-cell-title">Spolek</div>
      <div class="contact-cell-name">ŠKOLA BOJOVÝCH UMĚNÍ – RUBIDÓ, z.s.</div>
      <p>
        <strong>IČ:</strong> 24925454<br>
        Svažitá 52<br>
        Kladno, 273 09<br><br>
        <strong>Oddíl:</strong> JC Raion-Ryu<br>
        <strong>Web:</strong> judopraha.eu<br>
        <strong>Č. účtu:</strong> 2703495387/2010
      </p>
    </div>
    <div class="contact-cell" data-reveal>
      <div class="contact-cell-title">Živnost</div>
      <div class="contact-cell-name">Filip Rubínek</div>
      <p>
        <strong>IČ:</strong> 76621723<br>
        <strong>Tel:</strong> <a href="tel:+420777166156" class="contact-link">777 166 156</a><br>
        Svažitá 52<br>
        Kladno, 273 09<br><br>
        Škola bojových umění Rubidó<br>
        Oddíl JC Raion-Ryu
      </p>
    </div>
    <div class="contact-cell" data-reveal>
      <div class="contact-cell-title">Praha 8</div>
      <div class="contact-cell-name">Pobočka Praha 8</div>
      <p>
        <strong>Judo:</strong> Za Invalidovnou 579/3<a class="map-pin" target="_blank" rel="noopener" aria-label="Zobrazit Judo Praha 8 na mapě" href="{{ $mapBase . urlencode('Za Invalidovnou 579/3, Praha 8') }}">{!! $mapPinSvg !!}</a><br>
        <strong>Taijutsu:</strong> Dojo Kundratka 19,<br>
        areál MP hl. m. Prahy<a class="map-pin" target="_blank" rel="noopener" aria-label="Zobrazit Taijutsu Praha 8 na mapě" href="{{ $mapBase . urlencode('Kundratka 19, Praha 8') }}">{!! $mapPinSvg !!}</a><br><br>
        <strong>Web:</strong> <a href="https://sebeobranapraha.eu" target="_blank" rel="noopener" class="contact-link">sebeobranapraha.eu</a>
      </p>
    </div>
    <div class="contact-cell" data-reveal>
      <div class="contact-cell-title">Vodochody</div>
      <div class="contact-cell-name">Pobočka Vodochody</div>
      <p>
        Průběžná 50<br>
        Vodochody, 250 69<a class="map-pin" target="_blank" rel="noopener" aria-label="Zobrazit pobočku Vodochody na mapě" href="{{ $mapBase . urlencode('Průběžná 50, Vodochody') }}">{!! $mapPinSvg !!}</a><br><br>
        Pravidelné tréninky<br>
        pro všechny věkové kategorie.
      </p>
    </div>
  </div>
</section>

<!-- ─── ROZVRH (kalendář; formulář je v dialogu layoutu) ───────────────── -->
<livewire:training-calendar :inline-form="false" />

<!-- ─── FAQ ────────────────────────────────────────────────────────────── -->
<section id="faq" class="section frame">
  <x-ui.faq link-prefix="/v2" />
</section>

<!-- ─── PARTNEŘI ───────────────────────────────────────────────────────── -->
<!-- Hairline mřížka log; jen loga s alt texty jako na živé stránce (žádné doplněné popisky). -->
<style>
  .home-v2 .partners-section { background: var(--bg-alt); }
  .home-v2 .partners-ledger { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); margin-top: 32px; border-top: 1px solid var(--rule); border-left: 1px solid var(--rule); }
  .home-v2 .partner-cell {
    position: relative; display: grid; place-items: center; min-height: 140px;
    padding: 1.5rem; text-decoration: none;
    border-right: 1px solid var(--rule); border-bottom: 1px solid var(--rule);
  }
  .home-v2 .partner-cell:focus-visible { outline-offset: -2px; }
  .home-v2 .partner-cell::before {
    content: ''; position: absolute; top: -1px; left: 0; right: 0; height: 2px;
    background: var(--accent); transform: scaleX(0); transform-origin: left;
    transition: transform 240ms var(--ease-out);
  }
  .home-v2 .partner-cell:focus-visible::before { transform: scaleX(1); }
  .home-v2 .partner-plate { display: grid; place-items: center; width: min(100%, 13.75rem); height: 5rem; padding: .5rem 1rem; background: #fff; border: 1px solid var(--rule); }
  .home-v2 .partner-plate img { max-width: 82%; max-height: 3.75rem; width: auto; height: auto; object-fit: contain; }
  @media (hover: hover) and (pointer: fine) { .home-v2 .partner-cell:hover::before { transform: scaleX(1); } }
  @media (max-width: 900px) { .home-v2 .partners-ledger { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 600px) {
    .home-v2 .partner-cell { min-height: 100px; padding: 1rem; }
    .home-v2 .partner-plate { height: 3.75rem; }
    .home-v2 .partner-plate img { max-height: 2.75rem; }
  }
</style>
@php
  // Pořadí, odkazy, alt texty i aria-label jako na živé úvodní stránce.
  $partners = [
      ['https://www.praha8.cz/', 'mcp8.jpg', 440, 293, 'Městská část Praha 8', 'Městská část Praha 8'],
      ['https://www.vodochody.cz/', 'vodochody.svg', 199, 211, 'Obec Vodochody', 'Obec Vodochody'],
      ['https://kdkjudo.org/', 'kodan.webp', 4617, 1290, 'KDK Judo', 'KDK Judo'],
      ['https://klidpopraci.cz/', 'klid.jpeg', 630, 581, 'Klid po práci', 'Klid po práci'],
      ['https://www.ronin-dojo.cz/', 'ronin-dojo.jpeg', 1546, 1600, 'Ronin Dojo', 'Ronin Dojo'],
      ['https://www.benca-jujitsu.com/', 'benca.jpeg', 1772, 1772, 'Benca Ju Jitsu', 'Benca Ju Jitsu'],
      ['https://peanut.cz', 'peanut-cz-partner.jpg', 1200, 1200, 'Peanut', 'Peanut'],
  ];
@endphp
<section class="section partners-section">
  <div class="frame">
    <h2 class="section-title" data-reveal>Partneři</h2>
    <div class="partners-ledger">
      @foreach ($partners as [$url, $logo, $w, $h, $label, $alt])
        <a href="{{ $url }}" target="_blank" rel="noopener" class="partner-cell" aria-label="{{ $label }}">
          <span class="partner-plate"><img src="{{ asset('images/partners/'.$logo) }}" width="{{ $w }}" height="{{ $h }}" alt="{{ $alt }}" loading="lazy" decoding="async"></span>
        </a>
      @endforeach
    </div>
  </div>
</section>

</div>
