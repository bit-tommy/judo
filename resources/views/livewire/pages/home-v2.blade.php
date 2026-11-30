<?php
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Volt\Component;

/*
 * Náhled nového designu úvodní stránky (/v2) ke schválení klientem.
 * Layout cinematic převzatý ze sesterského webu kurzysebeobrany.cz, obsah = texty
 * stávající úvodní stránky (pages/home-page). noindex + mimo sitemap; ostatní stránky
 * webu zůstávají na layoutu `landing`, proto sem nepatří žádný wire:navigate.
 */
new #[Layout('components.layouts.cinematic', ['noindex' => true, 'metaDescription' => 'Tradiční Kódókan Judo a Hiko-ryu Taijutsu v Praze 8 a ve Vodochodech. Tréninky pro děti, mládež i dospělé pod vedením japonských mistrů. Přijďte na tatami – bez závazků.'])]
#[Title('Judo Club Raion-ryu | Kódókan Judo Praha 8 & Vodochody')]
class extends Component {}; ?>

<div class="home-v2">

<!-- ─── HERO ───────────────────────────────────────────────────────────── -->
<!-- Slideshow jako pozadí vpravo, text na krémovém scrimu vlevo. -->
<section class="hero">
@php
// Pořadí snímků je pevné: první snímek je přednačten jako LCP obrázek v <head>
// (layouts/cinematic) — při jeho výměně uprav i tamní preload.
// 'fit' => 'contain': snímek na výšku nebo s lidmi až u okraje se ukáže celý,
// volné okraje vyplní jeho rozmazaná kopie (ořez by usekl hlavy).
// hero5 (plakát s japonským písmem) záměrně chybí — na webu nesmí být japonské znaky.
$slides = [
    [
        'name'     => 'hero-rozcvicka',
        'widths'   => [800, 1200, 1600, 2000],
        'width'    => 2000,
        'height'   => 1500,
        'alt'      => 'Děti při rozcvičce na žlutozelených žíněnkách v tělocvičně',
        'caption'  => 'Rozcvička před tréninkem dětí.',
        'position' => '50% 60%',
    ],
    [
        'name'     => 'hero-trener',
        'widths'   => [800, 1200, 1600],
        'width'    => 1600,
        'height'   => 1062,
        'alt'      => 'Trenér v kimonu se směje s chlapcem na tréninku',
        'caption'  => 'Na tréninku dětí.',
        'fit'      => 'contain',
    ],
    [
        'name'     => 'hero-tatami',
        'widths'   => [800, 1200, 1600, 2000],
        'width'    => 2000,
        'height'   => 1500,
        'alt'      => 'Tělocvična plná dětí v kimonech na žíněnkách',
        'caption'  => 'Plné tatami.',
        'position' => '50% 65%',
    ],
    [
        'name'     => 'hero-radost',
        'widths'   => [800, 1200, 1600],
        'width'    => 1600,
        'height'   => 1062,
        'alt'      => 'Usměvavý chlapec v kimonu si plácá s trenérem',
        'caption'  => 'Pochvala na tréninku.',
        'fit'      => 'contain',
    ],
    [
        'name'     => 'hero-skok',
        'widths'   => [800, 1200],
        'width'    => 1200,
        'height'   => 1600,
        'alt'      => 'Chlapec v kimonu skáče přes překážku na doskočiště, ostatní děti čekají u stěny',
        'caption'  => 'Skok přes překážku na doskočiště.',
        'fit'      => 'contain',
    ],
    [
        'name'     => 'hero-skupina',
        'widths'   => [800, 1200, 1600, 2000],
        'width'    => 2000,
        'height'   => 1500,
        'alt'      => 'Společná fotka trenéra s dětmi v kimonech',
        'caption'  => 'Společná fotka s trenérem.',
        'fit'      => 'contain',
    ],
];
@endphp
  <div class="hero-bg slideshow" data-caption-target="#hero-plaque" role="group" aria-label="Fotografie z tréninku">
    @foreach ($slides as $i => $slide)
      @php
        $contain = ($slide['fit'] ?? 'cover') === 'contain';
        $fill = $contain ? "url('".asset("images/v2/{$slide['name']}-".min($slide['widths']).'.jpg')."')" : null;
        $slideClass = \Illuminate\Support\Arr::toCssClasses(['slide', 'is-active' => $i === 0, 'is-contain' => $contain]);
      @endphp
      <x-ui.picture
        :class="$slideClass"
        :style="$fill ? '--slide-fill: '.$fill.';' : null"
        data-caption="{{ $slide['caption'] }}"
        :name="$slide['name']" :widths="$slide['widths']" sizes="(max-width: 900px) 100vw, 60vw"
        :width="$slide['width']" :height="$slide['height']" :alt="$slide['alt']"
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
      <div class="hero-school">
        <img src="{{ asset('images/logo-praha.jpeg') }}" alt="" width="32" height="32">
        <span><span class="hero-school-name">Škola bojových umění – Rubidó</span>, z.s.</span>
      </div>
      <div class="hero-kicker">Kódókan Judo · Praha 8 a Vodochody</div>
      <h1>Bojové umění.<br>Tradice. Judo.</h1>
      <p class="hero-body">
        Kódókan Judo není jen sport — je to cesta, bojové umění s možností soutěže. V naší škole navazujeme
        na tradiční formu výuky po vzoru zakladatele prof. Jigora Kana. Cvičíme pod vedením japonských mistrů,
        se kterými se setkáváme osobně.
      </p>
      <div class="hero-actions">
        <button type="button" class="btn-primary" data-inquiry>Začněte trénovat</button>
        <a class="btn-ghost" href="#judo">Poznat Judo <span aria-hidden="true">↓</span></a>
      </div>
      <p class="hero-micronote">První trénink zdarma · bez závazků. Děti od 5 let, mládež i dospělí.</p>
      <div class="hero-badge">
        <span class="hero-badge-seal" aria-hidden="true">2010</span>
        <span class="hero-badge-text">
          <span>Oddíl JC Raion-Ryu od září 2010</span>
          <span>pobočky Praha 8 a Vodochody</span>
        </span>
      </div>
    </div>
  </div>
  </div>
  <div class="hero-plaque-frame frame"><p class="hero-plaque" id="hero-plaque">{{ $slides[0]['caption'] }}</p></div>
</section>

<!-- ─── JEMNOST OVLÁDÁ SÍLU (maxima + tři principy) ───────────────────── -->
<style>
  .home-v2 .principles { margin-top: 40px; border-top: 1px solid var(--rule); }
  .home-v2 .principle { padding: 20px 0; border-bottom: 1px solid var(--rule); }
  .home-v2 .principle dt { font-family: var(--sans); font-size: 13px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--accent-muted); margin-bottom: 6px; }
  .home-v2 .principle dd strong { display: block; font-family: var(--display); font-size: 24px; font-weight: 800; text-transform: uppercase; line-height: 1.1; color: var(--ink); margin-bottom: 4px; }
  .home-v2 .principle dd span { display: block; font-size: 15px; line-height: 1.65; color: var(--ink-mid); }
</style>
<section class="section frame">
  <div class="maxim-grid">
    <h2 data-reveal>Jemnost<br>ovládá sílu.</h2>
    <div>
      <p class="maxim-body" data-reveal>
        Kódókan Judo je tradiční japonské bojové umění, které založil profesor Jigoró Kanó v roce 1882.
        Judo překládáme jako „jemná cesta“. Od roku 1964 se stalo Judo také olympijským sportem.
      </p>
      <p class="maxim-note" data-reveal>Vítáme začátečníky i pokročilé, děti i dospělé.</p>

      <dl class="principles" data-reveal>
        <div class="principle">
          <dt>Ju yoku go o seisu</dt>
          <dd><strong>Jemnost ovládá sílu</strong><span>Základní princip Juda — technika a obratnost vítězí nad hrubou silou.</span></dd>
        </div>
        <div class="principle">
          <dt>Jita kyoei</dt>
          <dd><strong>Vzájemný prospěch a prosperita</strong><span>Judo se cvičí ve dvojici — spolupráce je podmínkou růstu obou.</span></dd>
        </div>
        <div class="principle">
          <dt>Seiryoku zen yo</dt>
          <dd><strong>Minimální úsilí, maximální účinnost</strong><span>Každý pohyb má svůj smysl. Nic navíc, nic zbytečně.</span></dd>
        </div>
      </dl>
    </div>
  </div>
</section>

<!-- ─── RODOKMEN: HISTORIE JUDA A ODDÍLU ───────────────────────────────── -->
<!-- Časová osa historie (ne nepřerušená linie mistr → žák): Kano → Smotlacha → Lorenz → mistři → oddíl. -->
<section id="judo" class="section rodokmen-section">
  <div class="frame">
    <div class="rodokmen-head">
      <h2 class="section-title" data-reveal>Od chrámu Eishoji<br>na naše tatami</h2>
      <p class="rodokmen-sub" data-reveal>Historie juda a našeho oddílu.</p>
    </div>

    <div class="rodokmen-wrap">
      <div class="rodokmen-line"><div class="rodokmen-line-fill"></div></div>

      <ol class="rodokmen">
        <li class="rodokmen-stop has-media">
          <span class="rodokmen-dot" aria-hidden="true"></span>
          <div class="rodokmen-body">
            <div class="rodokmen-meta">1882 · Tokio</div>
            <h3>Jigoro Kano zakládá Kódókan</h3>
            <p class="rodokmen-text about-body">
              Kódókan Judo vzniklo v roce 1882, kdy profesor Jigoro Kano — sám zprvu terč šikany — otevřel školu
              v tokijském chrámu s devíti žáky. Vycházel z tradičního ju-jutsu a vytvořil umění dostupné každému:
              bezpečné, účinné, hluboce filozofické.
            </p>
          </div>
          <figure class="rodokmen-photo is-portrait">
            <x-ui.picture name="kano" :widths="[262]" sizes="280px" :width="262" :height="524"
                          alt="Portrét Jigora Kana" img-style="object-position: 50% 20%;" />
            <figcaption class="rodokmen-caption">Jigoro Kano, zakladatel juda.</figcaption>
          </figure>
        </li>

        <li class="rodokmen-stop">
          <span class="rodokmen-dot" aria-hidden="true"></span>
          <div class="rodokmen-meta">1907–1910</div>
          <h3>Judo přichází do Čech</h3>
          <p class="rodokmen-text about-body">
            Do Československa přivezl Judo prof. František Smotlacha již v letech 1907–1910.
            Jigoro Kano naše území osobně navštívil v letech 1933 a 1936.
          </p>
        </li>

        <li class="rodokmen-stop has-media">
          <span class="rodokmen-dot" aria-hidden="true"></span>
          <div class="rodokmen-body">
            <div class="rodokmen-meta">1925–2010</div>
            <h3>Vladimír Lorenz, 8. dan</h3>
            <p class="rodokmen-text about-body">
              Klíčová postava bojových umění v ČR. Za druhé světové války člen protifašistického odboje.
              Osobní sekretář a žák japonského mistra Dr. Yunyu Kitayami, který mu zprostředkoval setkání
              s legendou — Kyuze Mifune (10. dan). Zakladatel Aikido v Česku a oddílu Judo v Hradci Králové.
            </p>
            <blockquote class="rodokmen-quote">
              „Měl jsem možnost mistra Vladimíra Lorenze zažít osobně v letech 2004–2010. Nikdy nezapomenu
              na jeho odkaz. Děkuji!“
              <footer>— Filip Rubínek, sensei · 6. dan</footer>
            </blockquote>
          </div>
          <figure class="rodokmen-photo is-portrait">
            <x-ui.picture name="lorenz" :widths="[500, 900]" sizes="280px" :width="900" :height="1352"
                          alt="Vladimír Lorenz v kimonu s červenobílým pásem" img-style="object-position: 50% 30%;" />
            <figcaption class="rodokmen-caption">Vladimír Lorenz (1925–2010), legenda českého juda.</figcaption>
          </figure>
        </li>

        <li class="rodokmen-stop has-media">
          <span class="rodokmen-dot" aria-hidden="true"></span>
          <div class="rodokmen-body">
            <div class="rodokmen-meta">Od roku 2004</div>
            <h3>Japonští mistři u nás</h3>
            <p class="rodokmen-text about-body">
              Od roku 2004 k nám pravidelně jezdí japonští mistři. Každý seminář je nezapomenutelnou zkušeností.
            </p>
            <p class="rodokmen-annotation"><a href="#mistri">Mistři, kteří u nás učili <span aria-hidden="true">↓</span></a></p>
          </div>
          <figure class="rodokmen-photo is-portrait">
            <x-ui.picture name="okada" :widths="[500, 800]" sizes="280px" :width="800" :height="1390"
                          alt="Toshikazu Okada Sensei ukazuje techniku na žákovi" img-style="object-position: 50% 30%;" />
            <figcaption class="rodokmen-caption">Toshikazu Okada Sensei, 7. dan — přímý žák Tsunatany Ody senseie.</figcaption>
          </figure>
        </li>

        <li class="rodokmen-stop">
          <span class="rodokmen-dot" aria-hidden="true"></span>
          <div class="rodokmen-meta">Září 2010</div>
          <h3>Vzniká JC Raion-Ryu</h3>
          <p class="rodokmen-text about-body">
            Náš oddíl vznikl v září 2010 pod vedením senseie Filipa Rubínka, který osobně studoval pod japonskými
            mistry včetně velmistra Koshira Tanaky (10. dan), u nějž dosáhl titulu <em>Renshi</em> a hodnosti 6. dan.
          </p>
          <p class="rodokmen-annotation"><a href="{{ route('v2.instructors') }}">Naši trenéři</a></p>
        </li>

        <li class="rodokmen-stop has-media">
          <span class="rodokmen-dot" aria-hidden="true"></span>
          <div class="rodokmen-body">
            <div class="rodokmen-meta">2016 a 2019 · Tokio</div>
            <h3>Trénink přímo v Kódókanu</h3>
            <p class="rodokmen-text about-body">
              V letech 2016 a 2019 absolvovali někteří instruktoři klubu studijní pobyty v Japonsku. Tréninky
              probíhaly přímo ve škole Kódókan v Tokiu i v dalších tradičních školách v okolí. Zkušenosti
              z tréninků přenášíme do výuky v našem klubu.
            </p>
          </div>
          <figure class="rodokmen-photo is-portrait">
            <x-ui.picture name="japonsko-2016" :widths="[600, 1000]" sizes="280px" :width="1000" :height="1073"
                          alt="Instruktor klubu s japonským trenérem při pobytu v Japonsku" />
            <figcaption class="rodokmen-caption">Japonsko 2016.</figcaption>
          </figure>
        </li>

        <li class="rodokmen-stop is-invite">
          <span class="rodokmen-dot" aria-hidden="true"></span>
          <div class="rodokmen-meta">Dnes</div>
          <h3>Vy</h3>
          <p class="rodokmen-text">
            Praha 8 a Vodochody, děti od 5 let, mládež i dospělí. Stačí přijít a podívat se — bez závazků.
            <a href="#inquiry" data-inquiry>Na tatami je místo i pro vás</a>.
          </p>
        </li>
      </ol>
    </div>
  </div>
</section>
<style>
  .home-v2 .rodokmen-annotation a { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; font-weight: 600; }
  .home-v2 .rodokmen-quote { margin-top: 18px; padding-left: 16px; border-left: 2px solid var(--accent); font-size: 15px; line-height: 1.7; color: var(--ink); max-width: 56ch; }
  .home-v2 .rodokmen-quote footer { margin-top: 6px; font-size: 12px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--ink-mid); }
</style>

<!-- ─── TRÉNINK DNES ───────────────────────────────────────────────────── -->
<style>
  .home-v2 .practice-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
  .home-v2 .practice-link { display: inline-block; margin-top: 10px; font-size: 13px; font-weight: 600; letter-spacing: .03em; text-transform: uppercase; color: var(--accent-muted); text-decoration: none; padding-block: 6px; }
  .home-v2 .practice-link:hover { text-decoration: underline; text-underline-offset: 3px; }
  @media (max-width: 960px) { .home-v2 .practice-grid { grid-template-columns: 1fr 1fr; } }
  @media (max-width: 700px) { .home-v2 .practice-grid { grid-template-columns: 1fr; } }
</style>
<section id="treninky" class="section frame">
  <h2 class="section-title" data-reveal>Trénink dnes.</h2>
  <p class="practice-sub about-body" data-reveal>
    Trénujeme na Praze 8 a v obci Vodochody. Vítáme začátečníky i pokročilé, děti i dospělé.
    Stačí přijít a podívat se — bez závazků.
  </p>

  <div class="practice-grid">
    <article class="practice-card">
      <div class="practice-card-frame">
        <x-ui.picture name="trenink-deti" :widths="[600, 1000]" sizes="(max-width: 700px) 100vw, (max-width: 960px) 50vw, 400px"
                      :width="1000" :height="1333" alt="Dvě dívky v kimonech při nácviku na žíněnce" />
      </div>
      <h3>Judo pro děti</h3>
      <p class="about-body">Od 5 let. Tréninky jsou přizpůsobeny věku, vedeny hravou formou a zaměřeny na postupné budování techniky.</p>
      <a class="practice-link" href="{{ route('v2.children') }}">Tréninky dětí <span aria-hidden="true">→</span></a>
    </article>

    <article class="practice-card">
      <div class="practice-card-frame">
        <x-ui.picture name="trenink-dospeli" :widths="[800, 1200]" sizes="(max-width: 700px) 100vw, (max-width: 960px) 50vw, 400px"
                      :width="1200" :height="799" alt="Japonský mistr na semináři ukazuje obranu proti noži" img-style="object-position: 55% 50%;" />
      </div>
      <h3>Mládež a dospělí</h3>
      <p class="about-body">Tradiční Kódókan Judo s možností soutěže — techniky v postoji i na zemi, kata i sebeobrana Goshin Jutsu.</p>
      <a class="practice-link" href="{{ route('v2.pricing') }}">Ceník <span aria-hidden="true">→</span></a>
    </article>

    <article class="practice-card">
      <div class="practice-card-frame">
        <x-ui.picture name="trenink-taijutsu" :widths="[800, 1200]" sizes="(max-width: 700px) 100vw, (max-width: 960px) 50vw, 400px"
                      :width="1200" :height="900" alt="Seminář Taijutsu v tělocvičně, policisté sedí podél stěny" img-style="object-position: 30% 50%;" />
      </div>
      <h3>Hiko-ryu Taijutsu</h3>
      <p class="about-body">Samurajský styl velmistra Koshiro Tanaky. Trénujeme v Dojo Kundratka 19, v areálu MP hl. m. Prahy.</p>
      <a class="practice-link" href="https://www.sebeobranapraha.eu" target="_blank" rel="noopener">sebeobranapraha.eu <span aria-hidden="true">↗</span><span class="visually-hidden"> (otevře se v novém okně)</span></a>
    </article>
  </div>

  <p class="practice-closing" data-reveal>
    Judo trénujeme Za Invalidovnou 579/3 na Praze 8 a v Průběžné 50 ve Vodochodech. Konkrétní dny a časy
    najdete v <a href="#rozvrh" class="contact-link">rozvrhu</a> níže.
  </p>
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
          <span class="tech-num" aria-hidden="true">{{ sprintf('%02d', $i + 1) }}</span>
          <h3>{{ $name }}</h3>
          <span class="tech-sub">{{ $sub }}</span>
          <p class="tech-body">{{ $body }}</p>
        </article>
      @endforeach
    </div>
  </div>
</section>

<!-- ─── JAPONŠTÍ MISTŘI ────────────────────────────────────────────────── -->
<style>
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
<section id="mistri" class="section frame">
  <h2 class="section-title" data-reveal>Přímá linie<br>z Kódókanu</h2>
  <p class="masters-intro" data-reveal>
    Jejich přítomnost formuje náš přístup k judu — vedeme jej tradičním směrem, nikoli ryze sportovním.
  </p>
  @php
    $masters = [
        ['7. dan Judo', 'Toshikazu Okada Sensei', 'Kata · Ne-waza', 'Přímý žák Tsunatany Ody senseie — mistra, který spolupracoval přímo s Jigorem Kanem při zakládání Kódókanu. Sensei Okada byl expertem metodické skupiny Kódókanu pro výuku Kata. Navštívil nás opakovaně, dokud nezemřel 20. 12. 2014 ve věku 80 let. Vzpomínáme.'],
        ['8. dan Judo', 'Oshio Kaida Sensei', 'Kuzushi · Tai-sabaki', 'Vychoval mnoho špičkových japonských judistů. Bývalý instruktor Tokijské metropolitní policie. Specializuje se na formy Kuzushi a Tai-sabaki — vychýlení a obraty těla. V penzi stále aktivně cvičí a vede vlastní školu v Japonsku.'],
        ['5. dan Judo · 4. dan Ju-jutsu', 'Yasuaki Kaji Sensei', 'Sebeobrana · Combat Wrestling', 'Aktivní závodník s tituly v Judo i Combat Wrestlingu. Velitel ochranky japonské vlády, osobní strážce japonského premiéra. Vyučoval speciální složky armády a policie. V Japonsku přijímá žáky pouze na pozvání.'],
        ['10. dan Hiko-ryu Taijutsu', 'Velmistr Koshiro Tanaka', 'Samurajský styl · Bojové umění', 'Výjimečný učitel a bojovník. Původně samurajský styl FUJI-ryu rozšířil o více než 1 000 technik a vytvořil vlastní styl Hiko-ryu Taijutsu a Kodachi. Vyučoval SWAT, MARINES, speciální jednotky v Evropě i Asii. Byl ochráncem Jeho Svatosti Dalajlámy. Je potomkem samurajské rodiny.'],
        ['8. dan Judo', 'Hirotaka Okada Sensei', 'Mistrovství světa 1987 & 1991 · Olympijský bronz 1992', 'Mistr světa a olympijský medailista. Pod záštitou ČSJu vedl v Praze v roce 2013 seminář metodiky nácviku technik pro mládež 8–12 let, zaměřený na jejich bezpečné provádění. Dlouholetý trenér japonské reprezentace.'],
    ];
  @endphp
  <div class="masters-ledger">
    @foreach ($masters as [$dan, $name, $specialty, $body])
      <article class="master-cell" data-reveal>
        <div class="master-dan">{{ $dan }}</div>
        <h3 class="master-name">{{ $name }}</h3>
        <div class="master-specialty">{{ $specialty }}</div>
        <p class="master-body">{{ $body }}</p>
      </article>
    @endforeach
    <a class="master-cell master-more" href="{{ route('v2.masters-stay') }}">
      <span class="master-dan">Galerie &amp; profily</span>
      <span class="master-name">Pobyt japonských mistrů u nás</span>
      <span class="master-more-arrow" aria-hidden="true">→</span>
    </a>
  </div>
</section>

<!-- ─── ROZVRH (kalendář; formulář je v dialogu layoutu) ───────────────── -->
<livewire:training-calendar :inline-form="false" />

<!-- ─── PŘIJĎTE NA TATAMI (červený pás) ────────────────────────────────── -->
<!-- Tři fotky v celku (bez ořezu) v jedné řadě: sloupce mají poměr podle poměru stran snímků,
     takže vyjdou stejně vysoké. Černobíle, ať na červené nekřičí barvy haly. -->
<style>
  .home-v2 .band-home { padding-block: 88px; }
  .home-v2 .band-home-intro { display: grid; grid-template-columns: 1.1fr .9fr; gap: 24px 48px; align-items: end; margin-bottom: 48px; }
  .home-v2 .band-home-intro h2 { margin-bottom: 0; }
  .home-v2 .band-gallery { display: grid; grid-template-columns: .75fr 2.217fr .75fr; gap: 16px; }
  .home-v2 .band-gallery img { display: block; width: 100%; height: auto; filter: grayscale(1); }
  @media (max-width: 900px) {
    .home-v2 .band-home { padding-block: 56px; }
    .home-v2 .band-home-intro { grid-template-columns: 1fr; margin-bottom: 32px; }
  }
  @media (max-width: 700px) {
    .home-v2 .band-gallery { grid-template-columns: 1fr 1fr; gap: 12px; }
    .home-v2 .band-gallery > :nth-child(2) { grid-column: 1 / -1; grid-row: 1; }
  }
</style>
<section class="band band-home">
  <div class="frame">
    <div class="band-home-intro">
      <h2 data-reveal>Přijďte<br>na tatami.</h2>
      <div>
        <div class="band-actions" data-reveal>
          <button type="button" class="btn-white" data-inquiry>Napsat nám</button>
          <p class="band-support">Přijďte si první trénink vyzkoušet zdarma — stačí dorazit.</p>
        </div>
        <p class="band-phone" data-reveal>Nebo rovnou volejte: <a href="tel:+420777166156">+420&nbsp;777&nbsp;166&nbsp;156</a></p>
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

<!-- ─── KONTAKT ────────────────────────────────────────────────────────── -->
<style>
  .home-v2 .contact-sub { font-size: 17px; line-height: 1.7; color: var(--ink-mid); margin-top: 16px; }
  .home-v2 .contact-ledger { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); margin-top: 48px; border-top: 1px solid var(--ink); }
  .home-v2 .contact-cell { padding: 28px 28px 8px 0; }
  .home-v2 .contact-cell + .contact-cell { padding-left: 28px; border-left: 1px solid var(--rule); }
  .home-v2 .contact-cell-title { font-size: 13px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--accent-muted); margin-bottom: 10px; }
  .home-v2 .contact-cell-name { font-family: var(--display); font-size: 22px; font-weight: 800; text-transform: uppercase; line-height: 1.1; margin-bottom: 12px; }
  .home-v2 .contact-cell p { font-size: 15px; line-height: 1.75; color: var(--ink-mid); }
  .home-v2 .contact-cell p strong { color: var(--ink); font-weight: 600; }
  .home-v2 .map-pin { display: inline-flex; vertical-align: -4px; margin-left: 6px; color: var(--accent); padding: 2px; }
  .home-v2 .map-pin svg { width: 18px; height: 18px; }
  .home-v2 .map-pin:hover { color: var(--accent-muted); }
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
<section id="kontakt" class="section frame">
  <h2 class="section-title" data-reveal>Kontakt</h2>
  <p class="contact-sub" data-reveal>Trénujeme na Praze 8 a v obci Vodochody. Přijďte si první trénink vyzkoušet zdarma — stačí dorazit.</p>
  <div class="contact-ledger">
    <div class="contact-cell" data-reveal>
      <div class="contact-cell-title">Spolek</div>
      <div class="contact-cell-name">Škola bojových umění – Rubidó, z.s.</div>
      <p>
        <strong>IČ:</strong> 24925454<br>
        Svažitá 52, 273 09 Kladno<br>
        <strong>Oddíl:</strong> JC Raion-Ryu<br>
        <strong>Č. účtu:</strong> 2703495387/2010
      </p>
    </div>
    <div class="contact-cell" data-reveal>
      <div class="contact-cell-title">Živnost</div>
      <div class="contact-cell-name">Filip Rubínek</div>
      <p>
        <strong>IČ:</strong> 76621723<br>
        <strong>Tel:</strong> <a href="tel:+420777166156" class="contact-link">777&nbsp;166&nbsp;156</a><br>
        Svažitá 52, 273 09 Kladno
      </p>
    </div>
    <div class="contact-cell" data-reveal>
      <div class="contact-cell-title">Praha 8</div>
      <div class="contact-cell-name">Pobočka Praha 8</div>
      <p>
        <strong>Judo:</strong> Za Invalidovnou 579/3<a class="map-pin" target="_blank" rel="noopener" aria-label="Zobrazit Judo Praha 8 na mapě" href="{{ $mapBase . urlencode('Za Invalidovnou 579/3, Praha 8') }}">{!! $mapPinSvg !!}</a><br>
        <strong>Taijutsu:</strong> Dojo Kundratka 19, areál MP hl. m. Prahy<a class="map-pin" target="_blank" rel="noopener" aria-label="Zobrazit Taijutsu Praha 8 na mapě" href="{{ $mapBase . urlencode('Kundratka 19, Praha 8') }}">{!! $mapPinSvg !!}</a>
      </p>
    </div>
    <div class="contact-cell" data-reveal>
      <div class="contact-cell-title">Vodochody</div>
      <div class="contact-cell-name">Pobočka Vodochody</div>
      <p>
        Průběžná 50, 250 69 Vodochody<a class="map-pin" target="_blank" rel="noopener" aria-label="Zobrazit pobočku Vodochody na mapě" href="{{ $mapBase . urlencode('Průběžná 50, Vodochody') }}">{!! $mapPinSvg !!}</a><br>
        Pravidelné tréninky pro všechny věkové kategorie.
      </p>
    </div>
  </div>
</section>

<!-- ─── FAQ ────────────────────────────────────────────────────────────── -->
<section id="faq" class="section frame">
  <x-ui.faq link-prefix="/v2" />
</section>

<!-- ─── PARTNEŘI ───────────────────────────────────────────────────────── -->
<!-- Hairline mřížka (okraje buněk, ne mezera na podkladu — 7 partnerů nevyplní poslední řadu),
     každá buňka je celý odkaz s bílou plaketou loga (loga mají vlastní bílé pozadí). -->
<style>
  .home-v2 .partners-section { background: var(--bg-alt); }
  .home-v2 .partners-head { display: flex; flex-wrap: wrap; align-items: flex-end; justify-content: space-between; gap: 1rem 3rem; margin-bottom: 2.5rem; }
  .home-v2 .partners-lead { font-size: 1rem; line-height: 1.6; color: var(--ink-mid); max-width: 44ch; }
  .home-v2 .partners-ledger { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); border-top: 1px solid var(--rule); border-left: 1px solid var(--rule); }
  .home-v2 .partner-cell {
    position: relative; display: flex; flex-direction: column; gap: .375rem;
    padding: 1.75rem 1.75rem 2rem; color: var(--ink); text-decoration: none;
    border-right: 1px solid var(--rule); border-bottom: 1px solid var(--rule);
  }
  .home-v2 .partner-cell:focus-visible { outline-offset: -2px; }
  .home-v2 .partner-cell::before {
    content: ''; position: absolute; top: -1px; left: 0; right: 0; height: 2px;
    background: var(--accent); transform: scaleX(0); transform-origin: left;
    transition: transform 240ms var(--ease-out);
  }
  .home-v2 .partner-cell:focus-visible::before { transform: scaleX(1); }
  .home-v2 .partner-plate { display: grid; place-items: center; width: min(100%, 13.75rem); height: 5rem; margin-bottom: 1rem; padding: .5rem 1rem; background: #fff; border: 1px solid var(--rule); }
  .home-v2 .partner-plate img { max-width: 82%; max-height: 3.75rem; width: auto; height: auto; object-fit: contain; }
  .home-v2 .partner-name { font-family: var(--display); font-weight: 800; font-size: clamp(1.125rem, 1.6vw, 1.375rem); line-height: 1.15; color: var(--ink); transition: color 200ms var(--ease-out); }
  .home-v2 .partner-role { font-size: .875rem; line-height: 1.5; color: var(--ink-mid); }
  @media (hover: hover) and (pointer: fine) {
    .home-v2 .partner-cell:hover::before { transform: scaleX(1); }
    .home-v2 .partner-cell:hover .partner-name { color: var(--accent-muted); }
  }
  @media (max-width: 900px) { .home-v2 .partners-ledger { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 600px) {
    .home-v2 .partners-head { margin-bottom: 1.75rem; }
    .home-v2 .partner-cell { padding: 1.25rem 1rem 1.5rem; }
    .home-v2 .partner-plate { height: 3.75rem; margin-bottom: .75rem; }
    .home-v2 .partner-plate img { max-height: 2.75rem; }
    .home-v2 .partner-role { font-size: .8125rem; }
  }
</style>
@php
  $partners = [
      ['https://www.praha8.cz/', 'mcp8.jpg', 440, 293, 'Praha 8', 'Městská část'],
      ['https://www.vodochody.cz/', 'vodochody.svg', 199, 211, 'Vodochody', 'Obec'],
      ['https://kdkjudo.org/', 'kodan.webp', 4617, 1290, 'Kódókan', 'Kódókan Judo, Tokio'],
      ['https://www.ronin-dojo.cz/', 'ronin-dojo.jpeg', 1546, 1600, 'Ronin Dojo', 'Spřátelené dojo'],
      ['https://www.benca-jujitsu.com/', 'benca.jpeg', 1772, 1772, 'Benca Ju Jitsu', 'Partner'],
      ['https://klidpopraci.cz/', 'klid.jpeg', 630, 581, 'Klid po práci', 'Partner'],
      ['https://peanut.cz', 'peanut-cz-partner.jpg', 1200, 1200, 'Peanut', 'Partner'],
  ];
@endphp
<section class="section partners-section">
  <div class="frame">
    <div class="partners-head">
      <h2 class="section-title" data-reveal>Partneři</h2>
      <p class="partners-lead" data-reveal>Spolupracujeme s městskou částí Praha 8, obcí Vodochody i spřátelenými kluby a dojo.</p>
    </div>
    <div class="partners-ledger">
      @foreach ($partners as [$url, $logo, $w, $h, $name, $role])
        <a href="{{ $url }}" target="_blank" rel="noopener" class="partner-cell">
          <span class="partner-plate"><img src="{{ asset('images/partners/'.$logo) }}" width="{{ $w }}" height="{{ $h }}" alt="" loading="lazy" decoding="async"></span>
          <span class="partner-name">{{ $name }}</span>
          <span class="partner-role">{{ $role }}<span class="visually-hidden"> (otevře se v novém okně)</span></span>
        </a>
      @endforeach
    </div>
  </div>
</section>

</div>
