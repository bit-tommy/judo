{{--
    Nový design „cinematic" (převzatý ze sesterského webu kurzysebeobrany.cz):
    Big Shoulders Display + Public Sans, krémová + červená, hero se slideshow a plaketou,
    rodokmen, červený pás s pozvánkou, formulář v <dialog>.

    Zatím ho používá jen náhled /v2 (home.v2 + routy v2.*, stránky pages/home-v2
    a pages/v2/*), který si klient prohlíží na ostrém webu — živé stránky jsou dál
    na layoutu `landing`. Proto:
      • odkazy v náhledu vedou na /v2 stránky a žádný nesmí mít wire:navigate — SPA
        výměna stránky by v <head> nechala styly obou layoutů (Livewire staré <style>
        neodebírá); skript před @livewireScripts proto wire:navigate ze serverem
        vykreslených odkazů odebere, mezi /v2 stránkami se chodí normálním načtením,
      • noindex vynucuje x-seo níže podle routy (home.v2, v2.*),
      • „Původní web" v patičce vede na stejnou stránku ve starém designu,
      • kotvy, preload hero fotky a mapa routy jsou navázané na home.v2 / v2.* — při
        přepnutí nového designu na ostré adresy je přepni.
--}}
<!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $title ?? 'Judo Club Raion-ryu | Kódókan Judo Praha 8 & Vodochody' }}</title>

{{-- Náhled /v2 je vždy noindex podle routy — nespoléhá na to, že ho každá stránka nastaví. --}}
<x-seo :title="$title ?? null" :description="$metaDescription ?? null" :noindex="($noindex ?? false) || request()->routeIs('home.v2', 'v2.*')" />

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Big+Shoulders+Display:wght@700;800;900&family=Public+Sans:wght@400;500;600&display=swap" rel="stylesheet">

{{-- Hero úvodní stránky je její LCP prvek – přednačteme WebP sadu, ať prohlížeč nečeká na parsování CSS.
     Musí sedět s prvním snímkem slideshow v pages/home-v2. --}}
@if (request()->routeIs('home.v2'))
<link rel="preload" as="image" fetchpriority="high" type="image/webp"
      imagesrcset="{{ asset('images/v2/hero-rozcvicka-800.webp') }} 800w, {{ asset('images/v2/hero-rozcvicka-1200.webp') }} 1200w, {{ asset('images/v2/hero-rozcvicka-1600.webp') }} 1600w, {{ asset('images/v2/hero-rozcvicka-2000.webp') }} 2000w"
      imagesizes="(max-width: 900px) 100vw, 60vw">
@endif

<style>
  :root {
    --bg: #F7F4EF;
    --bg-alt: #EFE9DD;
    --ink: #17140F;
    --ink-mid: #4A443C;
    --ink-black: #100D0A;
    --accent: #B3221A;
    --accent-muted: #7C171D;
    --rule: rgba(23,20,15,.14);
    --display: 'Big Shoulders Display', 'Arial Narrow', sans-serif;
    --sans: 'Public Sans', system-ui, -apple-system, sans-serif;
    /* Aliasy pro sdílené komponenty portované ze staré landing.blade.php (kalendář,
       certifikáty, glosář) — ať se nevykreslí nestylované, i když používají staré
       názvy proměnných. */
    --ink-light: rgba(23,20,15,.5);
    --bg-dark: var(--ink-black);
    --serif: var(--display);
    --gold: #9A7B3E;
    --red: var(--accent); /* landing tokeny sdílených komponent */
    --header-h: 84px;
    --ease-out: cubic-bezier(.23, 1, .32, 1);      /* UI: dialog, menu, FAQ, hlavička, tlačítka */
    --ease-out-expo: cubic-bezier(.16, 1, .3, 1);  /* dlouhé reveal animace: hero, rodokmen, linka */
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  html { scroll-behavior: smooth; scroll-padding-top: calc(var(--header-h) + 16px); }
  /* Plynulé rolování kolečkem (Lenis, skript dole) dá <html> třídu .lenis jen s myší a bez reduced motion,
     jinak platí nativní smooth výše — s Lenisem by kolidoval. Iframe (mapa) by během dojezdu spolkl kolečko.
     Záměrně bez overflow na <html> pro zastavený Lenis (z lenis.css): body (overflow-x: hidden) by se
     stalo scroll containerem a přestaly by fungovat view() animace (ornament maximy, rodokmen). */
  html.lenis { scroll-behavior: auto; }
  .lenis.lenis-smooth iframe { pointer-events: none; }

  body {
    font-family: var(--sans);
    background: var(--bg);
    color: var(--ink);
    font-size: 16px;
    line-height: 1.65;
    overflow-x: hidden;
  }

  main { display: block; }

  img { display: block; max-width: 100%; height: auto; }

  a { color: inherit; }

  button, input, select, textarea { font: inherit; color: inherit; }

  ol, ul { list-style: none; }

  :focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }

  .visually-hidden {
    position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
    overflow: hidden; clip-path: inset(50%); white-space: nowrap; border: 0;
  }

  .skip-link {
    position: absolute; top: -100px; left: 16px; z-index: 1000;
    background: var(--ink); color: var(--bg); padding: 12px 20px;
    font-size: 14px; font-weight: 600; text-decoration: none;
  }
  .skip-link:focus-visible { top: 16px; }

  /* ─── LAYOUT HELPERS ─────────────────────────────────────────────────── */
  .frame { width: min(1240px, calc(100% - 48px)); margin-inline: auto; }
  .section { padding-block: 96px; }
  @media (max-width: 900px) { .section { padding-block: 64px; } }

  .section-eyebrow {
    font-family: var(--sans); font-size: 13px; font-weight: 600;
    letter-spacing: .07em; text-transform: uppercase; color: var(--ink-mid);
    margin-bottom: 16px;
  }
  .section-title {
    font-family: var(--display); font-weight: 800; text-transform: uppercase;
    line-height: 1.04; letter-spacing: -.005em; color: var(--ink);
    font-size: clamp(30px, 4vw, 52px);
  }

  h1, h2, h3 { font-family: var(--display); text-transform: uppercase; color: var(--ink); }
  p { max-width: 62ch; }

  /* ─── BUTTONS ────────────────────────────────────────────────────────── */
  .btn-primary, .btn-ghost, .btn-white {
    display: inline-flex; align-items: center; justify-content: center; gap: 10px;
    font-family: var(--sans); font-weight: 600; font-size: 15px; letter-spacing: .04em;
    text-transform: uppercase; text-decoration: none; cursor: pointer;
    padding: 16px 30px; border-radius: 2px; border: 2px solid transparent;
    transition: background .12s ease-out, border-color .12s ease-out, color .12s ease-out, transform .16s var(--ease-out);
    line-height: 1;
  }
  .btn-primary { background: var(--accent); border-color: var(--accent); color: #fff; }
  .btn-primary:hover { background: var(--accent-muted); border-color: var(--accent-muted); }
  .btn-ghost { background: transparent; border-color: var(--ink); color: var(--ink); }
  .btn-ghost:hover { background: var(--ink); border-color: var(--ink); color: var(--bg); }
  .btn-white { background: #fff; border-color: #fff; color: var(--ink); }
  .btn-white:hover { background: var(--bg-alt); border-color: var(--bg-alt); }
  .btn-primary:active, .btn-ghost:active, .btn-white:active { transform: scale(.97); }
  .btn-sm { padding: 11px 20px; font-size: 13px; }
  @media (max-width: 600px) { .btn-primary, .btn-ghost, .btn-white { padding: 14px 22px; font-size: 14px; } }

  /* ─── HEADER / NAV ───────────────────────────────────────────────────── */
  .site-header {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    height: var(--header-h);
    background: transparent; border-bottom: 1px solid transparent;
    transition: background .2s var(--ease-out), backdrop-filter .2s var(--ease-out), border-color .2s var(--ease-out);
  }
  .site-header.is-scrolled {
    background: rgba(247,244,239,.92);
    backdrop-filter: blur(12px);
    border-bottom-color: var(--rule);
  }
  .site-header-inner {
    height: 100%; display: flex; align-items: center; gap: 28px;
    width: min(1240px, calc(100% - 48px)); margin-inline: auto;
  }
  .brand { display: inline-flex; align-items: center; gap: 12px; text-decoration: none; flex: none; }
  .brand img { width: 44px; height: 44px; border-radius: 50%; flex: none; background: #fff; }
  .brand-text { font-family: var(--display); line-height: 1.05; }
  .brand-text strong { display: block; font-size: 18px; font-weight: 800; letter-spacing: -.01em; text-transform: uppercase; }
  .brand-text small { display: block; font-family: var(--sans); font-size: 11px; font-weight: 500; letter-spacing: .02em; color: var(--ink-mid); text-transform: none; }
  .site-nav { display: flex; align-items: center; gap: 26px; margin-left: 12px; }
  .site-nav a {
    font-family: var(--sans); font-size: 13px; font-weight: 600; letter-spacing: .04em;
    text-transform: uppercase; text-decoration: none; color: var(--ink-mid); white-space: nowrap;
    transition: color .12s ease-out; padding-block: 6px;
  }
  .site-nav a:hover { color: var(--accent-muted); }
  .site-nav a[aria-current], .mobile-menu a[aria-current] { color: var(--ink); }
  .site-nav a[aria-current] { position: relative; }
  .site-nav a[aria-current]::after { content: ''; position: absolute; left: 0; right: 0; bottom: 0; height: 2px; background: var(--accent); }
  .site-header-right { display: flex; align-items: center; gap: 22px; margin-left: auto; }
  .site-phone { font-size: 13px; font-weight: 600; text-decoration: none; color: var(--ink-mid); display: inline-flex; align-items: center; padding-block: 6px; }
  .site-phone:hover { color: var(--accent-muted); }
  .menu-toggle {
    display: none; margin-left: auto; background: none; border: none; cursor: pointer;
    font-family: var(--sans); font-size: 24px; line-height: 1; color: var(--ink); padding: 8px 4px;
  }

  /* ─── MOBILE MENU (nav hidden panel, ne dialog) ─────────────────────── */
  .mobile-menu {
    position: fixed; inset: 0; z-index: 200; background: var(--bg);
    overflow-y: auto; display: block; opacity: 1; translate: 0 0;
    transition: opacity 200ms var(--ease-out), translate 200ms var(--ease-out), display 200ms;
    transition-behavior: allow-discrete;
  }
  /* Vstup/výstup panelu přes @starting-style + allow-discrete; bez podpory se panel jen přepne.
     Položky nabíhají keyframem (restartuje se při každém zobrazení), aby nekolidoval s transition tlačítek. */
  @starting-style { .mobile-menu { opacity: 0; translate: 0 -8px; } }
  .mobile-menu[hidden] { display: none; opacity: 0; translate: 0 -8px; }
  @media (prefers-reduced-motion: no-preference) {
    .mobile-menu-inner > * { animation: menu-item-in 240ms var(--ease-out) both; }
    .mobile-menu-inner > :nth-child(2) { animation-delay: 30ms; }
    .mobile-menu-inner > :nth-child(3) { animation-delay: 60ms; }
    .mobile-menu-inner > :nth-child(4) { animation-delay: 90ms; }
    .mobile-menu-inner > :nth-child(5) { animation-delay: 120ms; }
    .mobile-menu-inner > :nth-child(n+6) { animation-delay: 150ms; }
    @keyframes menu-item-in { from { opacity: 0; translate: 0 -6px; } }
  }
  .mobile-menu-inner { display: flex; flex-direction: column; padding: 88px 32px 40px; min-height: 100%; gap: 4px; }
  .mobile-menu-close {
    position: absolute; top: 20px; right: 20px; width: 44px; height: 44px;
    background: none; border: none; font-size: 30px; line-height: 1; cursor: pointer; color: var(--ink);
  }
  .mobile-menu a:not(.btn-primary):not(.btn-ghost) {
    font-family: var(--display); font-weight: 800; font-size: 22px; text-transform: uppercase;
    text-decoration: none; color: var(--ink); padding: 10px 0; border-bottom: 1px solid var(--rule);
  }
  .mobile-menu-group { font-size: 12px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--ink-mid); margin: 20px 0 0; }
  .mobile-menu-group:first-of-type { margin-top: 0; }
  .mobile-menu-phone { font-family: var(--sans) !important; font-weight: 600 !important; font-size: 16px !important; text-transform: none !important; }
  .mobile-menu-cta { margin-top: 28px; width: 100%; }
  .mobile-menu-cta-alt { margin-top: 10px; width: 100%; }

  /* ─── HERO ───────────────────────────────────────────────────────────── */
  /* Slideshow jako pozadí vpravo (60 %), text na krémovém scrimu vlevo —
     mobil: fotopás 320 px pod hlavičkou s popiskem, text až pod ním na krémové. */
  .hero {
    position: relative; isolation: isolate; overflow: hidden;
    display: grid; grid-template-rows: 1fr auto;
    min-height: clamp(600px, 92svh, 880px);
    padding-top: var(--header-h);
  }
  .hero > .frame { align-self: center; }
  .hero-text { max-width: 640px; padding-block: 48px; }
  /* Hlavička školy (logo + název spolku) nad kickerem — zmenšená obdoba .brand v menu. */
  .hero-school { display: flex; align-items: center; gap: 10px; margin-bottom: 28px; font-family: var(--display); font-size: 14px; font-weight: 800; letter-spacing: .02em; line-height: 1.2; color: var(--ink); }
  .hero-school img { width: 32px; height: 32px; border-radius: 50%; flex: none; }
  .hero-school-name { text-transform: uppercase; }
  .hero-kicker { font-family: var(--sans); font-size: 13px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: var(--ink-mid); margin-bottom: 20px; }
  .hero h1 { font-weight: 900; letter-spacing: -.01em; line-height: .98; font-size: clamp(42px, 6.5vw, 84px); margin-bottom: 24px; }
  .hero-body { font-size: 17px; line-height: 1.7; color: var(--ink-mid); max-width: 540px; margin-bottom: 32px; }
  .hero-actions { display: flex; flex-wrap: wrap; gap: 14px; margin-bottom: 22px; }
  .hero-micronote { font-size: 13px; color: var(--ink-mid); }
  /* Pečeť: plný červený čtverec s rokem založení pobočky, vedle dva řádky textu (bez rámečku). */
  .hero-badge { display: flex; align-items: center; gap: 14px; margin-top: 28px; }
  .hero-badge-seal {
    flex: none; display: grid; place-items: center; min-width: 3.25rem; height: 3.25rem; padding-inline: .5rem;
    background: var(--accent); color: var(--bg);
    font-family: var(--display); font-weight: 800; font-size: 1.75rem; line-height: 1; letter-spacing: .02em;
  }
  .hero-badge-text { display: flex; flex-direction: column; font-size: 13px; line-height: 1.4; color: var(--ink-mid); }
  .hero-badge-text > :first-child { font-weight: 600; color: var(--ink); }
  /* Pozadí: slideshow vpravo (60 % šířky), vlevo se rozpouští do krémové pod textem. Začíná až pod pevnou
     hlavičkou — pod ní a pod přechodem nahoře mizely lidem na fotkách hlavy. */
  .hero .hero-bg { position: absolute; top: var(--header-h); bottom: 0; right: 0; left: 40%; z-index: -1; background: var(--bg-alt); }
  .hero-bg > picture { position: absolute; inset: 0; } /* jediná fotka (podstránky) místo slideshow */
  /* Výřez fotky může snímek slideshow posunout přes --hero-pos (a na mobilu --hero-pos-mobile). */
  .hero-bg img { width: 100%; height: 100%; object-fit: cover; object-position: var(--hero-pos, 50% 30%); }
  /* Přechod jen tak široký, kolik text do fotky skutečně zasahuje (5–65 px na 1024–1920 px); dřív 340 px
     vybělily až polovinu fotky. */
  .hero-bg::after {
    content: ''; position: absolute; inset: 0; z-index: 1; pointer-events: none;
    background: linear-gradient(90deg, var(--bg) 0, rgba(247,244,239,.8) 56px, rgba(247,244,239,.35) 96px, rgba(247,244,239,0) 136px);
  }
  .hero .slideshow-dots { right: 24px; bottom: 62px; }
  /* Užší desktop: fotka začíná později, ať sloupec textu nezasahuje do přechodu. */
  @media (max-width: 1200px) {
    .hero .hero-bg { left: 46%; }
    .hero-body { max-width: 500px; }
  }
  @media (max-width: 900px) {
    /* Mobil: fotopás 320 px pod hlavičkou, popisek fotky hned pod ním (order), text až na krémové. */
    .hero { min-height: 0; padding-top: calc(var(--header-h) + 320px); grid-template-rows: auto auto; }
    .hero-text { padding-block: 0 24px; }
    .hero .hero-bg { left: 0; bottom: auto; height: calc(320px + 24px); }
    .hero-bg img { object-position: var(--hero-pos-mobile, var(--hero-pos, 50% 35%)); }
    .hero-bg::after {
      background: linear-gradient(180deg, rgba(247,244,239,0) calc(100% - 48px), var(--bg) 100%);
    }
    .hero .slideshow-dots { top: 12px; bottom: auto; right: 16px; }
  }

  /* ─── POPISEK FOTOGRAFIE ─────────────────────────────────────────────
     Filmový spodní pruh na švu scrimu a fotky: tmavý pás, krémový text,
     červený štítek s číslem snímku (krémové číslice kvůli kontrastu).
     Sdílí ho hero na úvodu i .page-photo-wrap na podstránkách. Číslo snímku
     doplňuje slideshow do data-slide / data-total — podstránky mají jedinou
     fotku, atributy nedostanou a štítek se u nich nevykreslí. */
  .hero-plaque-frame { position: absolute; z-index: 1; left: 0; right: 0; bottom: 0; pointer-events: none; }
  .hero-plaque {
    position: relative; display: block; max-width: none; pointer-events: auto;
    padding: 12px 20px; background: var(--ink-black); color: var(--bg);
    font-size: 13px; line-height: 1.45; font-weight: 500;
    transition: opacity 500ms var(--ease-out-expo), translate 500ms var(--ease-out-expo);
  }
  /* Při změně snímku popisek rychle zmizí a vrátí se (nástup výše) až po dokončení přechodu fotky. */
  .hero-plaque.is-swapping {
    opacity: 0; translate: 0 8px;
    transition-duration: 180ms; transition-timing-function: var(--ease-out);
  }
  .hero-plaque[data-total] { padding-left: 72px; }
  .hero-plaque[data-total]::before {
    content: attr(data-slide) '/' attr(data-total);
    position: absolute; left: 0; top: 0; bottom: 0; width: 56px;
    display: flex; align-items: center; justify-content: center;
    background: var(--accent); color: var(--bg);
    font-family: var(--display); font-weight: 800; font-size: 19px; letter-spacing: .03em;
  }
  .hero-plaque-detail { margin-left: .3em; color: rgba(247,244,239,.72); }
  .hero-plaque-detail:empty { display: none; }
  /* Hero: pruh začíná na hraně fotky (ne framu) a běží k pravému okraji. */
  .hero .hero-plaque-frame { left: 40%; width: auto; margin: 0; }
  @media (max-width: 1200px) {
    .hero .hero-plaque-frame { left: 46%; }
  }
  /* Desktop: pruh zrcadlově a jen tak široký jako text — štítek vpravo, levý konec se rozpouští do fotky. */
  @media (min-width: 901px) {
    .hero .hero-plaque {
      width: fit-content; max-width: 100%; margin-left: auto;
      padding-left: 96px; text-align: right;
      background: linear-gradient(90deg, transparent 0, rgba(16,13,10,.6) 40px, var(--ink-black) 88px);
    }
    .hero .hero-plaque[data-total] { padding-right: 72px; }
    .hero .hero-plaque[data-total]::before { left: auto; right: 0; }
  }
  @media (max-width: 900px) {
    /* Mobil: pruh sedí v toku hned pod fotopásem a o 16 px do něj zasahuje. */
    .hero .hero-plaque-frame {
      position: relative; order: -1; left: auto; right: auto; bottom: auto;
      width: min(1240px, calc(100% - 48px)); margin: -16px auto 0; padding-bottom: 20px;
    }
  }

  /* Hero-load stagger — jen bez redukovaného pohybu a jen se zapnutým JS (scripting: enabled; bez JS
     nebo ve starším prohlížeči zůstane text vidět). Pojistka stylem uvnitř noscript nejde: wire:navigate
     parsuje stránku DOMParserem bez skriptování a styl by pak platil napořád.
     Keyframe (page-head-in), ne transition: animace startuje při každém vložení do DOM, takže se přehraje
     i po wire:navigate a návratu zpět ze snímku stránky. Pozastavená drží skrytý stav, dokud JS
     po načtení hero fotky nepřidá body.is-ready. */
  @media (prefers-reduced-motion: no-preference) and (scripting: enabled) {
    .hero-stagger > * { animation: page-head-in 700ms var(--ease-out-expo) both paused; }
    .hero-stagger > :nth-child(2) { animation-delay: 60ms; }
    .hero-stagger > :nth-child(3) { animation-delay: 120ms; }
    .hero-stagger > :nth-child(n+4) { animation-delay: 180ms; }
    body.is-ready .hero-stagger > * { animation-play-state: running; }
  }

  /* Jednorázové odhalení textových bloků [data-reveal] při scrollu. Skrývá jen JS, a to výhradně
     prvky celé pod spodním okrajem okna (data-reveal="pending") — bez JS, s redukovaným pohybem
     i v tisku zůstává vše vidět. Přechod až na "shown", ať se nic neanimuje při skrytí. */
  @media screen and (prefers-reduced-motion: no-preference) {
    [data-reveal="pending"] { opacity: 0; translate: 0 12px; }
    [data-reveal="shown"] { transition: opacity 500ms var(--ease-out-expo), translate 500ms var(--ease-out-expo); }
  }

  /* ─── SLIDESHOW (hero + budoucí podstránky uvnitř .page-photo-frame) ── */
  /* Nový snímek se odkryje stíračkou zleva doprava přes starý, který pod ním zůstane plně vidět
     (is-leaving) — žádné prolnutí dvou poloprůhledných fotek přes pozadí. První snímek po načtení
     se neanimuje (LCP). Konec přechodu hlídá JS podle animation-duration. */
  .slideshow { position: relative; }
  .slideshow .slide { position: absolute; inset: 0; opacity: 0; }
  .slideshow .slide.is-active,
  .slideshow .slide.is-leaving { opacity: 1; }
  .slideshow .slide.is-entering { z-index: 1; animation: slide-wipe 1200ms var(--ease-out-expo) both; }
  .slideshow .slide.is-entering img { animation: slide-drift 1200ms var(--ease-out-expo) both; }
  @keyframes slide-wipe { from { clip-path: inset(0 100% 0 0); } to { clip-path: inset(0 0 0 0); } }
  @keyframes slide-drift { from { scale: 1.03; } }
  .slideshow .slide img { width: 100%; height: 100%; object-fit: cover; }
  /* Snímek na výšku v širokém rámu: fotka celá (contain), boky vyplní rozmazaná kopie téže fotky
     (--slide-fill). Ořez na šířku by ukázal jen horní polovinu scény. */
  .slideshow .slide.is-contain { overflow: hidden; background: var(--ink-black); }
  .slideshow .slide.is-contain::before {
    content: ''; position: absolute; inset: -48px;
    background: var(--slide-fill) center / cover no-repeat; filter: blur(28px) brightness(.7);
  }
  .slideshow .slide.is-contain img { position: relative; object-fit: contain; }
  .slideshow-dots { position: absolute; right: 20px; bottom: 18px; z-index: 2; display: flex; gap: 8px; pointer-events: none; }
  .slideshow-dot { width: 7px; height: 7px; border-radius: 50%; background: rgba(255,255,255,.45); transition: background 400ms var(--ease-out), scale 400ms var(--ease-out); }
  .slideshow-dot.is-active { background: var(--accent); scale: 1.25; }
  @media (max-width: 900px) {
    .slideshow-dots { right: 14px; bottom: 12px; }
  }

  /* ─── MAXIM ──────────────────────────────────────────────────────────── */
  .maxim-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: start; }
  .maxim-grid h2 { font-weight: 900; font-size: clamp(30px, 6vw, 68px); line-height: .96; }
  .maxim-body { font-size: 17px; line-height: 1.75; color: var(--ink-mid); max-width: 52ch; margin-bottom: 24px; }
  .maxim-note { font-size: 14px; font-weight: 600; color: var(--ink); }
  @media (max-width: 900px) { .maxim-grid { grid-template-columns: 1fr; gap: 24px; } }

  /* ─── RODOKMEN ───────────────────────────────────────────────────────── */
  .rodokmen-section { background: var(--bg-alt); }
  .rodokmen-head { max-width: 720px; margin-bottom: 64px; }
  .rodokmen-head .section-title { margin-bottom: 12px; }
  .rodokmen-sub { font-size: 17px; color: var(--ink-mid); }
  .rodokmen-wrap { position: relative; padding-left: 40px; max-width: 780px; }

  /* ≥1024px: zastávky s fotkou (.has-media) dostanou dva sloupce — text vlevo, fotka vpravo —
     místo jednoho úzkého sloupce. Meta/h3/text/poznámka jsou v .rodokmen-body a explicitně
     v 1. sloupci, ať je grid auto-placement neprolne s fotkou ve 2. sloupci. */
  @media (min-width: 1024px) {
    .rodokmen-wrap { max-width: none; }
    .rodokmen-stop.has-media {
      display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
      column-gap: 56px; align-items: start;
    }
    .rodokmen-stop.has-media > .rodokmen-body { grid-column: 1; grid-row: 1; }
    .rodokmen-stop.has-media > .rodokmen-photo,
    .rodokmen-stop.has-media > .rodokmen-doc { grid-column: 2; grid-row: 1; margin-top: 0; }
  }
  /* Portrét na výšku (Kano, Lorenz, Okada): bez ořezu na 4:3, užší rám. */
  .rodokmen-photo.is-portrait { max-width: 280px; }
  .rodokmen-photo.is-portrait img { aspect-ratio: 4/5; }
  .rodokmen-line {
    position: absolute; top: 6px; bottom: 6px; left: 7px; width: 2px; background: var(--rule);
  }
  .rodokmen-line-fill {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: var(--accent); transform-origin: top; transform: scaleY(1);
  }
  .rodokmen { position: relative; display: flex; flex-direction: column; gap: 56px; }
  .rodokmen-stop { position: relative; }
  .rodokmen-dot {
    position: absolute; top: 4px; left: -40px; width: 16px; height: 16px; border-radius: 50%;
    background: var(--accent); border: 2px solid var(--accent);
  }
  .rodokmen-stop.is-invite .rodokmen-dot { background: var(--bg-alt); }
  .rodokmen-meta { font-family: var(--sans); font-size: 13px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; color: var(--accent-muted); margin-bottom: 6px; }
  .rodokmen-stop h3 { font-size: clamp(20px, 2vw, 26px); font-weight: 800; text-transform: none; letter-spacing: 0; margin-bottom: 10px; }
  .rodokmen-text { font-size: 16px; line-height: 1.7; color: var(--ink-mid); max-width: 56ch; }
  .rodokmen-text a { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; }
  .rodokmen-annotation { font-size: 13px; color: var(--ink-mid); margin-top: 10px; }
  .rodokmen-photo { margin-top: 20px; max-width: 420px; }
  .rodokmen-photo img { width: 100%; aspect-ratio: 4/3; object-fit: cover; border: 1px solid var(--rule); }
  .rodokmen-caption { font-size: 12px; color: var(--ink-mid); margin-top: 8px; text-wrap: balance; text-wrap: pretty; }
  .rodokmen-doc { margin-top: 20px; display: flex; gap: 20px; flex-wrap: wrap; align-items: flex-start; }
  .rodokmen-doc-photo { width: 100%; max-width: 340px; }
  .rodokmen-doc-photo img {
    width: 100%; aspect-ratio: 3/2; object-fit: contain; background: var(--bg-alt);
    border: 1px solid var(--ink); box-shadow: 0 1px 0 var(--rule);
  }
  @media (min-width: 640px) { .rodokmen-doc-photo { width: 220px; } }

  /* Motion (jen bez redukovaného pohybu). Čelo červené čáry drží linku v 60 % výšky okna;
     bod se odhalí (tečka + text), až ho tahle linka mine — JS přidá .rodokmen-armed a
     přepíná .is-reached podle polohy tečky vůči téže lince (oběma směry). První bod je vidět vždy.
     Bez JS se nic neskryje. */
  @media (prefers-reduced-motion: no-preference) {
    @supports ((animation-timeline: view()) and (animation-range: entry)) {
      .rodokmen-line-fill {
        transform: scaleY(0);
        animation: rodokmen-fill linear both;
        animation-timeline: view();
        /* Konec přes `exit`: platí, dokud je čára vyšší než okno (vždy — rodokmen má ~1500 px). */
        animation-range: cover 40vh exit 40vh;
      }
      @keyframes rodokmen-fill { from { transform: scaleY(0); } to { transform: scaleY(1); } }
    }
    /* Fallback pro prohlížeče bez scroll-driven animací – JS přidá .rodokmen-io */
    .rodokmen-io .rodokmen-line-fill { transform: scaleY(0); transition: transform 500ms var(--ease-out-expo); }
    .rodokmen-io.is-filled .rodokmen-line-fill { transform: scaleY(1); }

    .rodokmen-armed .rodokmen-dot { transition: background-color 300ms var(--ease-out), border-color 300ms var(--ease-out); }
    .rodokmen-armed .rodokmen-stop:not(:first-child):not(.is-reached) .rodokmen-dot { background: var(--bg-alt); border-color: var(--rule); }
    .rodokmen-armed .rodokmen-stop:not(:first-child) > :not(.rodokmen-dot) {
      opacity: 0; translate: 0 12px;
      transition: opacity 500ms var(--ease-out-expo), translate 500ms var(--ease-out-expo);
    }
    .rodokmen-armed .rodokmen-stop > :nth-child(3) { transition-delay: 80ms; }
    .rodokmen-armed .rodokmen-stop > :nth-child(n+4) { transition-delay: 160ms; }
    .rodokmen-armed .rodokmen-stop.is-reached > :not(.rodokmen-dot) { opacity: 1; translate: 0 0; }
  }

  @media (max-width: 640px) {
    .rodokmen-wrap { padding-left: 28px; }
    .rodokmen-line { left: 5px; }
    .rodokmen-dot { left: -28px; width: 14px; height: 14px; }
  }

  /* ─── TRÉNINK DNES / PRACTICE CARDS ──────────────────────────────────── */
  .practice-sub { font-size: 17px; color: var(--ink-mid); max-width: 64ch; margin-bottom: 48px; }
  .practice-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 40px; }
  .practice-card { position: relative; }
  .practice-card-frame { position: relative; aspect-ratio: 4/5; overflow: hidden; }
  /* Svitek: krémový kryt s tenkou inkoustovou tyčí na horní hraně sjíždí dolů a odvíjí fotku.
     Bez `content` se pseudo-element nevykreslí — generuje ho až motion blok níže, takže
     pod reduce i bez JS (fallback) zůstává fotka celá. */
  .practice-card-frame::after {
    position: absolute; inset: 0; pointer-events: none;
    background: var(--bg); border-top: 3px solid var(--ink-black);
  }
  @media (prefers-reduced-motion: no-preference) {
    @supports ((animation-timeline: view()) and (animation-range: entry)) {
      /* Pojmenovaná timeline na kartě: rámeček s overflow: hidden je sám scroll container,
         takže view() přímo na ::after by se navázal na něj, ne na stránku. */
      .practice-card { view-timeline: --practice-unroll block; }
      .practice-card-frame::after {
        content: '';
        animation: practice-unroll linear both;
        animation-timeline: --practice-unroll;
        animation-range: entry 30% entry 100%;
      }
      @keyframes practice-unroll { from { transform: translateY(0); } to { transform: translateY(100%); } }
    }
    /* Fallback pro prohlížeče bez scroll-driven animací – JS přidá .practice-io */
    .practice-io .practice-card-frame::after { content: ''; transition: transform 600ms var(--ease-out-expo); }
    .practice-io .practice-card.is-visible .practice-card-frame::after { transform: translateY(100%); }
  }
  .practice-card-frame img { width: 100%; height: 100%; object-fit: cover; transition: border-color .12s ease-out; border: 1px solid transparent; }
  @media (hover: hover) and (pointer: fine) { .practice-card:hover .practice-card-frame img { border-color: var(--accent); } }
  .practice-card h3 { font-size: clamp(22px, 2.6vw, 30px); font-weight: 900; margin-top: 16px; margin-bottom: 8px; }
  .practice-card p { font-size: 15px; color: var(--ink-mid); }
  .practice-closing { font-size: 15px; color: var(--ink-mid); max-width: 72ch; border-top: 1px solid var(--rule); padding-top: 24px; }
  @media (max-width: 700px) { .practice-grid { grid-template-columns: 1fr; } }

  /* ─── ROZVRH (livewire/training-calendar) ───────────────────────────── */
  /* Komponenta kalendáře vykresluje vlastní sekci #rozvrh.schedule bez .section/.frame,
     takže odsazení a šířku obsahu (jako .frame) dostane tady. */
  #rozvrh.schedule { padding-block: 96px; padding-inline: max(24px, calc((100% - 1240px) / 2)); }
  #rozvrh .section-title { margin-bottom: 16px; }
  @media (max-width: 900px) { #rozvrh.schedule { padding-block: 64px; } }

  /* ─── SUBPAGE: PAGE-HEAD ─────────────────────────────────────────────── */
  /* Vzor záhlaví podstránky: display H1 + jedna lead věta, volitelně
     full-bleed fotka pod textem se stejnou plaketou jako hero na homepage. */
  .page-head { padding-top: calc(var(--header-h) + 56px); padding-bottom: 56px; }
  .page-head h1 {
    font-weight: 900; letter-spacing: -.005em; line-height: .98;
    font-size: clamp(34px, 5.4vw, 64px); margin-bottom: 20px;
  }
  .page-lead { font-size: 18px; line-height: 1.7; color: var(--ink-mid); max-width: 62ch; }
  /* Nástup záhlaví podstránky po načtení — stejný keyframe jako hero-stagger, ale bez čekání na JS
     (fill both). Fotka .page-photo-wrap stojí mimo .frame, takže LCP obrázek se neanimuje. */
  @media screen and (prefers-reduced-motion: no-preference) {
    .page-head > .frame > * { animation: page-head-in 700ms var(--ease-out-expo) both; }
    .page-head > .frame > :nth-child(2) { animation-delay: 60ms; }
    .page-head > .frame > :nth-child(n+3) { animation-delay: 120ms; }
    @keyframes page-head-in { from { opacity: 0; translate: 0 12px; } }
  }
  @media (max-width: 900px) {
    .page-head { padding-top: calc(var(--header-h) + 32px); padding-bottom: 32px; }
    .page-head h1 { font-size: clamp(30px, 8vw, 40px); }
    .page-lead { font-size: 16px; }
  }
  .page-photo-wrap { position: relative; width: 100%; margin-top: 40px; }
  .page-photo-frame { aspect-ratio: 21/9; width: 100%; overflow: hidden; background: var(--bg-alt); }
  .page-photo-frame img { width: 100%; height: 100%; object-fit: cover; }
  @media (max-width: 900px) { .page-photo-frame { aspect-ratio: 4/5; } }
  /* Sdílí .hero-plaque-frame / .hero-plaque z hero sekce homepage. */

  /* ─── SUBPAGE: PROSE / PHOTO GRID / PANEL / TABLE ────────────────────── */
  .prose { max-width: 68ch; font-size: 16px; line-height: 1.75; color: var(--ink-mid); }
  .prose > * + * { margin-top: 18px; }
  .prose strong { color: var(--ink); font-weight: 700; }
  .prose a { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; }

  .photo-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
  .photo-grid.cols-2 { grid-template-columns: repeat(2, 1fr); }
  .photo-grid figure { margin: 0; }
  .photo-grid img { width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block; }
  .photo-grid figcaption { font-size: 12px; color: var(--ink-mid); margin-top: 8px; line-height: 1.5; }
  @media (max-width: 780px) { .photo-grid, .photo-grid.cols-2 { grid-template-columns: 1fr 1fr; } }
  @media (max-width: 520px) { .photo-grid, .photo-grid.cols-2 { grid-template-columns: 1fr; } }

  .panel { background: var(--bg-alt); border: 1px solid var(--rule); padding: 32px; }
  .panel h3 { font-size: 14px; font-family: var(--sans); font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--ink-mid); margin-bottom: 10px; }
  .panel p { font-size: 15px; line-height: 1.7; color: var(--ink-mid); max-width: none; }
  .panel a { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; }

  .table { width: 100%; border-collapse: collapse; }
  .table th, .table td { text-align: left; padding: 14px 12px 14px 0; border-bottom: 1px solid var(--rule); font-size: 15px; }
  .table thead th { font-size: 12px; text-transform: uppercase; letter-spacing: .06em; color: var(--ink-mid); font-weight: 600; border-bottom: 1px solid var(--ink); }

  /* ─── TRAINING CALENDAR (portováno z landing.blade.php, nové tokeny) ── */
  .schedule { background: var(--bg-alt); }
  .schedule-intro { font-size: 17px; color: var(--ink-mid); line-height: 1.8; max-width: 620px; }
  .schedule-layout { display: grid; grid-template-columns: 1.5fr 1fr; gap: 56px; margin-top: 48px; align-items: start; }
  .calendar { position: relative; }
  .calendar-head { position: relative; height: 32px; }
  .calendar-arrow {
    position: absolute; top: -2px; z-index: 3; width: 32px; height: 32px;
    display: flex; align-items: center; justify-content: center;
    background: transparent; border: 1px solid var(--rule); color: var(--ink-mid);
    font-size: 20px; line-height: 1; cursor: pointer; font-family: var(--sans);
    transition: border-color .15s ease-out, color .15s ease-out;
  }
  .calendar-arrow:hover { border-color: var(--accent-muted); color: var(--accent-muted); }
  .calendar-head .calendar-arrow:first-child { left: 0; }
  .calendar-head .calendar-arrow:last-child { right: 0; }
  .calendar-months { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; }
  .calendar-month-title { font-family: var(--sans); font-size: 14px; font-weight: 700; text-align: center; margin-bottom: 16px; color: var(--ink); text-transform: uppercase; letter-spacing: .03em; }
  .calendar-dow { display: grid; grid-template-columns: repeat(7, 1fr); font-size: 10px; letter-spacing: .06em; text-transform: uppercase; color: var(--ink-mid); text-align: center; margin-bottom: 8px; font-weight: 600; }
  .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 4px; }
  .calendar-cell {
    position: relative; aspect-ratio: 1/1; display: flex; align-items: center; justify-content: center;
    background: transparent; border: none; padding: 0; cursor: default; font-family: var(--sans); font-size: 13px; color: var(--ink);
  }
  .calendar-cell.is-out { color: var(--ink-light); opacity: .35; }
  .calendar-num { display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; transition: background .15s, color .15s, box-shadow .15s; }
  .calendar-cell.has-training, .calendar-cell.has-event { cursor: pointer; }
  .calendar-cell.has-training .calendar-num, .calendar-cell.has-event .calendar-num { font-weight: 700; }
  .calendar-cell.is-today .calendar-num { box-shadow: inset 0 0 0 1.5px var(--ink); }
  .calendar-cell.has-training:hover .calendar-num, .calendar-cell.has-event:hover .calendar-num,
  .calendar-cell.has-training:focus-visible .calendar-num, .calendar-cell.has-event:focus-visible .calendar-num { background: var(--accent); color: #fff; box-shadow: none; outline: none; }
  .calendar-cell.is-picked .calendar-num { background: var(--accent); color: #fff; box-shadow: none; }
  .calendar-dots { position: absolute; bottom: 2px; left: 50%; transform: translateX(-50%); display: flex; gap: 3px; align-items: center; }
  .calendar-dot { width: 4px; height: 4px; border-radius: 50%; background: var(--accent); }
  .calendar-dot.event { background: var(--gold); border-radius: 1px; transform: rotate(45deg); }
  .calendar-dot.cancelled { background: transparent; box-shadow: inset 0 0 0 1.2px var(--ink-light); }
  .calendar-cell.is-picked .calendar-dots, .calendar-cell.has-training:hover .calendar-dots, .calendar-cell.has-event:hover .calendar-dots { opacity: 0; }
  .calendar-legend { display: flex; gap: 20px; margin-top: 24px; font-size: 11px; color: var(--ink-mid); letter-spacing: .03em; flex-wrap: wrap; }
  .calendar-legend-item { display: inline-flex; align-items: center; gap: 8px; text-transform: uppercase; font-weight: 600; }
  .calendar-legend-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--accent); }
  .calendar-legend-dot.event { background: var(--gold); border-radius: 1px; transform: rotate(45deg); }
  .calendar-legend-today { width: 14px; height: 14px; border-radius: 50%; box-shadow: inset 0 0 0 1.5px var(--ink); }

  .schedule-detail { border-top: 2px solid var(--ink); padding-top: 24px; }
  .detail-eyebrow { font-size: 11px; letter-spacing: .12em; text-transform: uppercase; font-weight: 700; color: var(--ink-mid); margin-bottom: 18px; }
  .week-row { display: flex; gap: 16px; padding: 12px 0; border-bottom: 1px solid var(--rule); }
  .week-row:last-of-type { border-bottom: none; }
  .week-day { flex: 0 0 78px; font-family: var(--sans); font-weight: 700; font-size: 14px; color: var(--ink); }
  .week-items { display: flex; flex-direction: column; gap: 6px; }
  .week-item { font-size: 13px; color: var(--ink-mid); line-height: 1.5; }
  .week-item strong { color: var(--ink); font-weight: 700; }
  .detail-hint { margin-top: 18px; font-size: 12px; color: var(--ink-mid); font-style: italic; line-height: 1.6; }
  .detail-date { font-family: var(--sans); font-weight: 700; font-size: 18px; color: var(--ink); margin-bottom: 14px; text-transform: capitalize; }
  .detail-train { padding: 16px 0; border-bottom: 1px solid var(--rule); }
  .detail-train:last-child { border-bottom: none; }
  .detail-train-head { display: flex; justify-content: space-between; align-items: baseline; gap: 12px; }
  .detail-train-type { font-family: var(--sans); font-weight: 700; font-size: 15px; color: var(--ink); }
  .detail-train-time { font-size: 13px; color: var(--accent-muted); font-weight: 600; white-space: nowrap; }
  .detail-train-place { font-size: 11px; font-weight: 700; color: var(--ink-mid); margin-top: 6px; text-transform: uppercase; letter-spacing: .05em; }
  .detail-train-loc { font-size: 13px; color: var(--ink-mid); margin-top: 2px; }
  .detail-train.is-cancelled .detail-train-type, .detail-train.is-cancelled .detail-train-time { text-decoration: line-through; color: var(--ink-mid); }
  .detail-train.is-cancelled .detail-train-place, .detail-train.is-cancelled .detail-train-loc { color: var(--ink-mid); }
  .detail-flag { display: inline-block; font-size: 9px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; padding: 3px 8px; margin-left: 8px; vertical-align: middle; white-space: nowrap; }
  .detail-flag.cancelled { background: var(--accent); color: #fff; }
  .detail-flag.extra { background: var(--ink); color: #fff; }
  .detail-flag.event { background: var(--gold); color: var(--ink-black); margin-left: 12px; }
  .detail-event { padding: 16px 0; border-bottom: 1px solid var(--rule); }
  .detail-event:last-of-type { border-bottom: 1px solid var(--rule); }
  .detail-book {
    margin-top: 10px; background: transparent; border: none; color: var(--accent-muted);
    font-family: var(--sans); font-size: 12px; font-weight: 700; letter-spacing: .05em;
    text-transform: uppercase; cursor: pointer; padding-block: 7px; padding-inline: 0; transition: color .15s ease-out; display: inline-block; text-decoration: none;
  }
  .detail-book:hover { color: var(--accent-muted); text-decoration: underline; }
  @media (max-width: 780px) {
    .schedule-layout { grid-template-columns: 1fr; gap: 40px; }
    .calendar-months { grid-template-columns: 1fr; }
    .calendar-month:last-child { display: none; }
  }

  /* ─── ČERVENÝ PÁS (POZVÁNKA) ─────────────────────────────────────────── */
  .band { position: relative; background: var(--accent); color: #fff; overflow: hidden; isolation: isolate; }
  .band-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 48px; align-items: center; min-height: 480px; }
  .band h2 { color: #fff; font-weight: 900; font-size: clamp(32px, 5vw, 56px); line-height: 1; margin-bottom: 28px; }
  .band-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 20px; margin-bottom: 14px; }
  .band-support { font-size: 15px; max-width: 32ch; }
  .band-phone { font-size: 15px; }
  .band-phone a { color: #fff; text-decoration: underline; text-underline-offset: 3px; font-weight: 700; }
  .band :focus-visible { outline-color: #fff; }
  .band-photo { position: relative; aspect-ratio: 3/4; overflow: hidden; }
  /* Černobíle bez červeného přelivu (jako dvojice fotek v pásu na úvodu) — „obarvená“ fotka splývala
     s pásem a lidé na ní nebyli vidět. Výřez řídí inline object-position. */
  .band-photo img { width: 100%; height: 100%; object-fit: cover; filter: grayscale(1); }
  @media (max-width: 900px) {
    .band-grid { grid-template-columns: 1fr; min-height: 0; gap: 0; }
    .band-photo { position: absolute; inset: 0; opacity: .22; aspect-ratio: auto; z-index: 0; }
    .band-grid > div:first-child { position: relative; z-index: 1; padding-block: 56px; }
  }

  /* ─── FAQ ────────────────────────────────────────────────────────────── */
  .faq-list { margin-top: 40px; border-top: 1px solid var(--rule); max-width: 820px; }
  .faq-item { border-bottom: 1px solid var(--rule); }
  .faq-q {
    font-family: var(--sans); font-size: 16px; font-weight: 600; color: var(--ink);
    padding: 20px 0; cursor: pointer; list-style: none;
    display: flex; justify-content: space-between; align-items: center; gap: 16px;
  }
  .faq-q::-webkit-details-marker { display: none; }
  .faq-item summary::after { content: '+'; color: var(--accent); font-size: 22px; line-height: 1; flex: none; }
  .faq-item[open] summary::after { content: '\2212'; }
  .faq-a { font-size: 15px; color: var(--ink-mid); line-height: 1.75; padding: 0 0 22px; max-width: 68ch; }
  .faq-a a { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; }
  /* Rozbalení odpovědi přes nativní ::details-content: výška 0 → auto (interpolate-size zatím jen Chromium,
     jinde výška přeskočí a doběhne jen opacity). content-visibility musí být v přechodu, jinak obsah při zavření zmizí hned. */
  .faq-item { interpolate-size: allow-keywords; }
  .faq-item::details-content {
    block-size: 0; overflow: clip; opacity: 0;
    transition: block-size 200ms var(--ease-out), opacity 200ms var(--ease-out), content-visibility 200ms;
    transition-behavior: allow-discrete;
  }
  .faq-item[open]::details-content { block-size: auto; opacity: 1; }

  /* ─── FOOTER ─────────────────────────────────────────────────────────── */
  .site-footer { background: var(--ink-black); color: rgba(255,255,255,.7); }
  .footer-top { display: grid; grid-template-columns: 1.2fr 1fr; gap: 40px; padding-block: 72px 40px; }
  .footer-brand { display: flex; align-items: center; gap: 14px; }
  .footer-brand img { width: 52px; height: 52px; border-radius: 50%; flex: none; background: #fff; }
  .footer-logo { font-family: var(--display); font-size: 18px; font-weight: 800; text-transform: uppercase; line-height: 1.2; color: #fff; max-width: 34ch; }
  .footer-social { display: flex; gap: 8px; margin-top: 24px; }
  .footer-social a { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border: 1px solid rgba(255,255,255,.2); color: rgba(255,255,255,.75); transition: color .12s ease-out, border-color .12s ease-out; }
  .footer-social a:hover { color: #fff; border-color: rgba(255,255,255,.6); }
  .footer-social svg { width: 16px; height: 16px; }
  .footer-top > .footer-links { display: grid; grid-template-columns: repeat(2, max-content); gap: 4px 48px; align-content: start; justify-content: end; }
  .footer-bottom-links a { display: inline-block; padding: 6px 0; color: rgba(255,255,255,.7); text-decoration: underline; text-underline-offset: 3px; transition: color .12s ease-out; }
  .footer-bottom-links a:hover { color: #fff; }
  .footer-brand-text { font-family: var(--display); line-height: 1.1; }
  .footer-brand-text strong { display: block; font-size: 18px; font-weight: 800; text-transform: uppercase; color: #fff; }
  .footer-brand-text small { display: block; font-family: var(--sans); font-size: 12px; color: rgba(255,255,255,.5); }
  .footer-col-title { font-size: 12px; font-weight: 600; letter-spacing: .07em; text-transform: uppercase; color: rgba(255,255,255,.55); margin-bottom: 16px; }
  .footer-links { display: flex; flex-direction: column; gap: 10px; }
  .footer-links a { color: rgba(255,255,255,.75); text-decoration: none; font-size: 14px; padding-block: 6px; display: inline-block; }
  .footer-links a:hover { color: #fff; text-decoration: underline; }
  .footer-contact { font-size: 14px; line-height: 1.9; }
  .footer-contact a { color: rgba(255,255,255,.85); text-decoration: none; }
  .footer-contact a:hover { text-decoration: underline; }
  .footer-bottom {
    display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 8px 24px;
    border-top: 1px solid rgba(255,255,255,.12); padding-block: 24px; font-size: 12px; color: rgba(255,255,255,.55);
  }
  .footer-bottom-links { display: inline-flex; flex-wrap: wrap; gap: 4px 20px; }
  .footer-cookie-settings, .footer-credit {
    display: inline-block; padding: 6px 0; color: rgba(255,255,255,.7);
    text-decoration: underline; text-underline-offset: 3px; transition: color .12s ease-out;
  }
  .footer-cookie-settings:hover, .footer-credit:hover { color: #fff; }
  .footer-links small { font-size: 12px; color: rgba(255,255,255,.5); }
  @media (max-width: 780px) {
    .footer-top { grid-template-columns: 1fr; gap: 32px; padding-block: 56px 32px; }
    .footer-top > .footer-links { justify-content: start; }
  }

  /* ─── INQUIRY DIALOG (styly formuláře sdíleného inquiry-form Livewire komponenty) ── */
  #inquiry-dialog {
    border: none; padding: 0; width: min(880px, calc(100% - 32px));
    max-height: calc(100svh - 48px); background: var(--bg); color: var(--ink);
    /* position: fixed + inset i mimo :modal — v Safari/Firefoxu (bez podpory `overlay`) dialog při zavírání
       vypadne z top layeru a bez toho by na 160 ms skočil na začátek dokumentu. */
    position: fixed; inset: 0; margin: auto; z-index: 300;
    opacity: 0; scale: .97;
    transition: opacity 160ms var(--ease-out), scale 160ms var(--ease-out), display 160ms, overlay 160ms;
    transition-behavior: allow-discrete;
  }
  #inquiry-dialog[open] { opacity: 1; scale: 1; transition-duration: 240ms; }
  @starting-style { #inquiry-dialog[open] { opacity: 0; scale: .97; } }
  #inquiry-dialog::backdrop {
    background: rgba(16,13,10,0);
    transition: background 160ms var(--ease-out), display 160ms, overlay 160ms;
    transition-behavior: allow-discrete;
  }
  #inquiry-dialog[open]::backdrop { background: rgba(16,13,10,.72); transition-duration: 240ms; }
  @starting-style { #inquiry-dialog[open]::backdrop { background: rgba(16,13,10,0); } }
  .dialog-inner { padding: 56px 40px 40px; position: relative; }
  .dialog-close {
    position: absolute; top: 12px; right: 14px; width: 40px; height: 40px;
    background: none; border: none; font-size: 30px; line-height: 1; cursor: pointer; color: var(--ink);
  }
  .dialog-tel { font-size: 14px; color: var(--ink-mid); margin-bottom: 28px; }
  .dialog-tel a { color: var(--accent-muted); font-weight: 700; text-decoration: underline; text-underline-offset: 3px; }

  .inquiry { display: block; }
  .inquiry-title { font-family: var(--display); font-weight: 800; text-transform: uppercase; font-size: clamp(26px, 3vw, 36px); margin-bottom: 12px; }
  .inquiry-lead { font-size: 15px; color: var(--ink-mid); line-height: 1.75; margin-bottom: 28px; }
  .inquiry-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 4px; }
  .inquiry-field { display: flex; flex-direction: column; gap: 8px; }
  .inquiry-field-full { grid-column: 1 / -1; }
  .inquiry-label { font-size: 12px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: var(--ink-mid); }
  .inquiry-label em { font-style: normal; text-transform: none; letter-spacing: 0; color: var(--ink-mid); font-weight: 400; }
  .inquiry-input {
    font-family: var(--sans); font-size: 15px; color: var(--ink); background: #fff;
    border: 1px solid var(--rule); border-radius: 0; padding: 12px 14px; width: 100%;
    transition: border-color .12s ease-out;
  }
  .inquiry-input:focus-visible { outline: 2px solid var(--accent); outline-offset: 1px; }
  textarea.inquiry-input { resize: vertical; min-height: 96px; }
  .inquiry-error { font-size: 12px; color: var(--accent-muted); margin-top: 2px; }
  .inquiry-consent { display: flex; gap: 10px; align-items: flex-start; margin-top: 22px; font-size: 13px; color: var(--ink-mid); line-height: 1.5; cursor: pointer; max-width: 560px; }
  .inquiry-consent input { margin-top: 3px; accent-color: var(--accent); width: 16px; height: 16px; flex: none; }
  .inquiry-submit { margin-top: 24px; }
  .inquiry-success { border: 1px solid var(--rule); background: var(--bg-alt); padding: 44px 36px; text-align: center; }
  .inquiry-success-mark { width: 48px; height: 48px; border-radius: 50%; background: var(--accent); color: #fff; font-size: 22px; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px; }
  .inquiry-success-title { font-family: var(--display); font-weight: 800; text-transform: uppercase; font-size: 22px; margin-bottom: 10px; }
  .inquiry-success-body { font-size: 15px; color: var(--ink-mid); margin-bottom: 24px; }
  /* Potvrzení po odeslání vloží Livewire jako nový uzel → stačí @starting-style, bez JS. */
  .inquiry-success { transition: opacity 300ms var(--ease-out), translate 300ms var(--ease-out); }
  .inquiry-success-mark { transition: scale 300ms var(--ease-out) 80ms; }
  @starting-style {
    .inquiry-success { opacity: 0; translate: 0 8px; }
    .inquiry-success-mark { scale: .8; }
  }
  .contact-link { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; }
  .contact-link:hover { color: var(--accent-muted); }
  @media (max-width: 600px) {
    .dialog-inner { padding: 52px 20px 28px; }
    .inquiry-grid { grid-template-columns: 1fr; }
  }

  /* ─── GLOSSARY (portováno z landing.blade.php, nové tokeny) ─────────── */
  .glossary-term { color: inherit; cursor: help; border-bottom: 1px dotted var(--accent); transition: color .15s ease; }
  .glossary-term:hover, .glossary-term:focus-visible { color: var(--accent-muted); }
  .glossary-pop {
    position: fixed; top: 0; left: 0; max-width: min(340px, 90vw); padding: 16px 18px;
    background: var(--ink-black); color: #EDE8E0; font-family: var(--sans); font-size: 13px;
    line-height: 1.6; border-top: 2px solid var(--accent); box-shadow: 0 14px 36px rgba(0,0,0,.30);
    z-index: 9999; opacity: 0; visibility: hidden; pointer-events: none; transform: translateY(4px);
    transition: opacity .16s var(--ease-out), transform .16s var(--ease-out);
  }
  .glossary-pop.is-visible { opacity: 1; visibility: visible; pointer-events: auto; transform: translateY(0); }
  .glossary-pop::after {
    content: ''; position: absolute; left: var(--arrow-left, 50%); top: 100%; transform: translateX(-50%);
    border: 7px solid transparent; border-top-color: var(--ink-black);
  }
  .glossary-pop.is-below::after { top: auto; bottom: 100%; border-top-color: transparent; border-bottom-color: var(--ink-black); }
  .glossary-pop-term { display: block; margin-bottom: 6px; font-family: var(--display); font-weight: 800; text-transform: uppercase; font-size: 14px; color: #E8B3AE; }
  .glossary-pop-body { display: block; }

  /* ─── RESPONSIVE: 1024–1279px – 6 odkazů je na hraně, ať se nic nezalomí
     ani nepřeteče přes okraj hlavičky. ─────────────────────────────────── */
  @media (min-width: 1024px) and (max-width: 1279px) {
    .site-header-inner { width: calc(100% - 32px); gap: 14px; }
    .site-nav { gap: 13px; margin-left: 0; }
    .site-nav a { font-size: 12px; letter-spacing: .02em; }
    .site-header-right { gap: 12px; }
    .site-phone { font-size: 12px; }
    .brand-text strong { font-size: 16px; }
    .brand-text small { font-size: 10px; }
    .btn-primary.btn-sm { white-space: nowrap; padding: 10px 14px; font-size: 13px; }
  }

  /* ─── RESPONSIVE: NAV BREAKPOINT ─────────────────────────────────────── */
  @media (max-width: 1023px) {
    .site-nav, .site-phone, .site-header-right > .btn-primary { display: none; }
    .site-header-right { display: none; }
    .menu-toggle { display: inline-flex; }
    .site-header-inner { justify-content: space-between; }
  }

  /* ─── COOKIE LIŠTA (livewire/cookie-banner) ──────────────────────────── */
  /* Komponenta lištu po volbě z DOM odebere, takže stačí nástup přes @starting-style.
     Pod menu (200) i dialogem (300). */
  .cookie-bar {
    position: fixed; left: 16px; bottom: max(16px, env(safe-area-inset-bottom)); z-index: 150;
    width: min(440px, calc(100vw - 32px));
    background: var(--bg); color: var(--ink); border: 1px solid var(--ink);
    box-shadow: 0 16px 40px rgba(16,13,10,.22);
    padding: 22px 24px 24px;
    transition: opacity 240ms var(--ease-out), translate 240ms var(--ease-out);
  }
  @starting-style { .cookie-bar { opacity: 0; translate: 0 12px; } }
  .cookie-bar-title { display: block; font-family: var(--display); font-size: 18px; font-weight: 800; letter-spacing: .01em; text-transform: uppercase; margin-bottom: 8px; }
  .cookie-bar-text p { font-size: 14px; line-height: 1.6; color: var(--ink-mid); max-width: none; }
  .cookie-bar-text a { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; white-space: nowrap; }
  .cookie-bar-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 18px; }
  .cookie-bar-actions .btn-primary, .cookie-bar-actions .btn-ghost { flex: 1 1 auto; }
  .cookie-bar-actions button[disabled] { opacity: .6; cursor: wait; }
  @media (max-width: 600px) {
    .cookie-bar {
      left: 12px; right: 12px; width: auto; bottom: max(12px, env(safe-area-inset-bottom));
      max-height: calc(100dvh - 24px); overflow: auto; padding: 18px 18px 20px;
    }
    .cookie-bar-actions { flex-direction: column; }
  }

  @media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
    *, *::before, *::after { transition-duration: .001ms !important; animation-duration: .001ms !important; transition-delay: 0s !important; animation-delay: 0s !important; }
    /* Samostatná pravidla: neznámý pseudoelement by jinak zneplatnil celý seznam selektorů výše. */
    ::backdrop { transition-duration: .001ms !important; }
    ::details-content { transition-duration: .001ms !important; }
  }
</style>
@stack('head')
@livewireStyles
</head>
<body>

@php
  // Kotvy (#judo, #rozvrh, #kontakt…) míří na úvod nového designu. Na něm samotném scrollují
  // v rámci stránky, z případné podstránky by vedly na route('home.v2').'#…'.
  // Odkazy na ostatní stránky webu jsou obyčejné (bez wire:navigate) — ty jsou zatím
  // na layoutu `landing` (viz poznámka nahoře).
  $onHome = request()->routeIs('home.v2');
  $homeUrl = $onHome ? '' : route('home.v2');
  // aria-current="page" pro odkaz na stránku, na které právě jsme.
  $current = fn (string $route) => request()->routeIs($route) ? 'aria-current="page"' : '';
  // „Původní web" vede na stejnou stránku ve starém designu.
  $originalRoutes = [
      'v2.instructors' => 'instructors', 'v2.children' => 'children', 'v2.events' => 'events',
      'v2.pricing' => 'pricing', 'v2.gallery' => 'gallery', 'v2.downloads' => 'downloads',
      'v2.masters-stay' => 'kodokan.masters-stay', 'v2.cookies' => 'cookies',
  ];
  $originalUrl = route($originalRoutes[request()->route()?->getName()] ?? 'home');
@endphp
<a class="skip-link" href="#main-content">Přeskočit na obsah</a>

<header class="site-header" id="site-header">
  <div class="site-header-inner">
    <a class="brand" href="{{ route('home.v2') }}" aria-label="Judo Club Raion-ryu">
      <img src="{{ asset('images/logo-praha.jpeg') }}" alt="" width="44" height="44">
    </a>
    {{-- Popisky odkazů 1:1 z navigace živého webu (x-ui.landing-nav), jen bez rozbalovacích nabídek. --}}
    <nav class="site-nav" aria-label="Hlavní navigace">
      <a href="{{ $homeUrl }}#judo">Judo</a>
      <a href="{{ route('v2.instructors') }}" {!! $current('v2.instructors') !!}>Trenéři</a>
      <a href="{{ route('v2.children') }}" {!! $current('v2.children') !!}>Tréninky dětí</a>
      <a href="{{ route('v2.pricing') }}" {!! $current('v2.pricing') !!}>Ceník</a>
      <a href="{{ route('v2.events') }}" {!! $current('v2.events') !!}>Akce</a>
      <a href="{{ route('v2.gallery') }}" {!! $current('v2.gallery') !!}>Galerie</a>
      <a href="{{ $homeUrl }}#kontakt">Kontakt</a>
    </nav>
    <div class="site-header-right">
      <a class="site-phone" href="tel:+420777166156">777 166 156</a>
      <button type="button" class="btn-primary btn-sm" data-inquiry>První trénink zdarma</button>
    </div>
    <button type="button" class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="mobile-menu" aria-label="Menu">☰</button>
  </div>
</header>
{{-- V normálním toku dokumentu (mimo position:fixed hlavičku), aby IntersectionObserver skutečně zaznamenal odscrollování. --}}
<div id="nav-sentinel" style="height:1px;" aria-hidden="true"></div>

{{-- Mobilní menu: položky a pořadí jako mobilní navigace živého webu (Judo ▾, Techniky, …, Japonsko ▾, …). --}}
<nav id="mobile-menu" class="mobile-menu" aria-label="Mobilní navigace" hidden>
  <div class="mobile-menu-inner">
    <button type="button" class="mobile-menu-close" id="mobile-menu-close" aria-label="Zavřít menu">✕</button>
    <p class="mobile-menu-group">Judo</p>
    <a href="{{ route('v2.instructors') }}" {!! $current('v2.instructors') !!}>Trenéři</a>
    <a href="{{ route('home.v2') }}">Úvod</a>
    <a href="{{ route('v2.events') }}" {!! $current('v2.events') !!}>Akce</a>
    <a href="{{ $homeUrl }}#judo">Historie</a>
    <a href="{{ route('v2.downloads') }}" {!! $current('v2.downloads') !!}>Klub – ke stažení</a>
    <a href="{{ $homeUrl }}#techniky">Techniky</a>
    <a href="{{ route('v2.children') }}" {!! $current('v2.children') !!}>Tréninky dětí</a>
    <a href="{{ route('v2.pricing') }}" {!! $current('v2.pricing') !!}>Ceník</a>
    <p class="mobile-menu-group">Japonsko</p>
    <a href="{{ $homeUrl }}#mistri">Japonští mistři u nás</a>
    <a href="{{ route('v2.masters-stay') }}" {!! $current('v2.masters-stay') !!}>Pobyt mistrů u nás</a>
    <a href="{{ $homeUrl }}#japonsko">Trénink v Japonsku</a>
    <a href="{{ route('v2.gallery') }}" {!! $current('v2.gallery') !!}>Galerie</a>
    <a href="{{ $homeUrl }}#kontakt">Kontakt</a>
    <a href="{{ $homeUrl }}#faq">FAQ</a>
    <a class="mobile-menu-phone" href="tel:+420777166156">777 166 156</a>
    <button type="button" class="btn-primary mobile-menu-cta" data-inquiry>První trénink zdarma</button>
    <a class="btn-ghost mobile-menu-cta-alt" href="{{ $homeUrl }}#kontakt">Přijďte trénovat</a>
  </div>
</nav>

<main id="main-content">
{{ $slot }}
</main>

{{-- Patička: texty a odkazy 1:1 z patičky živého webu (x-ui.landing-footer); navíc jen „Původní web" pro náhled. --}}
<footer class="site-footer">
  <div class="frame">
    <div class="footer-top">
      <div>
        <div class="footer-brand">
          <img src="{{ asset('images/logo-praha.jpeg') }}" alt="" width="52" height="52" loading="lazy" decoding="async">
          <div class="footer-logo">Škola Bojových Umění Rubidó · JC Raion-Ryu/Taijutsu · od roku 2010</div>
        </div>
        <div class="footer-social">
          <a href="https://www.instagram.com/raion_ryu_judo_club_praha" target="_blank" rel="noopener" aria-label="Instagram">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
          </a>
          <a href="https://www.facebook.com/profile.php?id=100063623530603" target="_blank" rel="noopener" aria-label="Facebook">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073C0 18.1 4.388 23.094 10.125 24v-8.437H7.078v-3.49h3.047v-2.66c0-3.025 1.791-4.697 4.533-4.697 1.313 0 2.686.235 2.686.235v2.97h-1.514c-1.491 0-1.956.93-1.956 1.886v2.266h3.328l-.532 3.49h-2.796V24C19.612 23.094 24 18.1 24 12.073z"/></svg>
          </a>
          <a href="https://www.tiktok.com/@rubinekfilip" target="_blank" rel="noopener" aria-label="TikTok">
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
          </a>
        </div>
      </div>
      <div class="footer-links">
        <a href="{{ $homeUrl }}#judo">Judo</a>
        <a href="{{ $homeUrl }}#techniky">Techniky</a>
        <a href="{{ route('v2.masters-stay') }}" {!! $current('v2.masters-stay') !!}>Pobyt mistrů</a>
        <a href="{{ route('v2.gallery') }}" {!! $current('v2.gallery') !!}>Galerie</a>
        <a href="{{ route('v2.downloads') }}" {!! $current('v2.downloads') !!}>Ke stažení</a>
        <a href="{{ $homeUrl }}#kontakt">Kontakt</a>
        <a href="{{ $homeUrl }}#faq">FAQ</a>
        <a class="footer-cookie-settings" href="{{ route('v2.cookies') }}" {!! $current('v2.cookies') !!}>Cookies</a>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© {{ date('Y') }} ŠKOLA BOJOVÝCH UMĚNÍ – RUBIDÓ, z.s.</span>
      <span class="footer-bottom-links">
        <a href="{{ $originalUrl }}">Původní web</a>
        <a class="footer-credit" href="https://itvoriste.cz" target="_blank" rel="noopener">Vytvořilo itvoriste.cz</a>
      </span>
    </div>
  </div>
</footer>

<dialog id="inquiry-dialog" closedby="any" aria-label="Dotazy a objednání na trénink">
  <div class="dialog-inner">
    <button type="button" class="dialog-close" data-dialog-close aria-label="Zavřít formulář">&times;</button>
    <livewire:inquiry-form />
  </div>
</dialog>
<noscript><p style="padding:24px;text-align:center;">Pro objednání na trénink nám zavolejte na <a href="tel:+420777166156">+420 777 166 156</a>.</p></noscript>

<div id="cookie-consent"><livewire:cookie-banner /></div>

<x-ui.glossary />

<script>
  // Sdílené komponenty (cookie lišta…) mají odkazy s wire:navigate pro layout `landing`. Odsud by SPA
  // výměna stránky přenesla styly tohoto layoutu i na cílovou stránku — před startem Livewire je
  // proto z vykresleného DOM odebereme a odkazy se otevřou normálně.
  document.querySelectorAll('[wire\\:navigate]').forEach(function (el) { el.removeAttribute('wire:navigate'); });
</script>
@livewireScripts

{{-- Lenis 1.3.26 (MIT) vendorovaný kvůli plynulému rolování; data-navigate-once = po wire:navigate se znovu nespouští. --}}
<script src="{{ asset('js/lenis-1.3.26.min.js') }}" data-navigate-once></script>
<script>
(function () {
  // Header / mobilní menu / dialog – vše v jednom skriptu, re-init na livewire:navigated,
  // globální listenery (document-level) chráněné window guardem.
  if (window.__cinematicChromeInit) return;
  window.__cinematicChromeInit = true;

  // ── Plynulé rolování kolečkem a touchpadem (Lenis) ──
  // Jen pro myš (hover + jemný ukazatel) a bez prefers-reduced-motion; dotyk zůstává nativní.
  // Kotvy posouvá Lenis sám a respektuje scroll-padding-top. Zastavený Lenis kolečko propustí
  // nativnímu scrollu, ať se obsah modálu či menu dál roluje; v <dialog>
  // zůstává kolečko nativní vždy.
  var lenis = null;
  if (window.Lenis && matchMedia('(hover: hover) and (pointer: fine)').matches && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    lenis = new Lenis({
      autoRaf: true,
      anchors: true,
      prevent: function (node) { return node.nodeName === 'DIALOG'; },
      virtualScroll: function () { return !lenis.isStopped; },
    });
  }

  // Zámek stránky pod modálem a menu: overflow na body (propadne na viewport, view() animace
  // zůstanou) + zastavený Lenis, který by jinak stránkou posouval programově.
  function lockScroll(on) {
    document.body.style.overflow = on ? 'hidden' : '';
    if (!lenis) return;
    if (on) lenis.stop(); else lenis.start();
  }

  // wire:navigate: rozběhnutý dojezd by přebil obnovení scrollu (nahoru / zpět na původní místo).
  // Výměna stránky navíc smaže třídy z <html>; initAll Lenis zase pustí a přepočítá.
  document.addEventListener('livewire:navigating', function () { if (lenis) lenis.stop(); });

  // Prvky, na kterých už visí posluchače. Příznak drží JS, ne data-* atribut: Zpět/Vpřed vrací
  // stránku ze snímku (outerHTML) i s atributy, ale nové prvky jsou bez posluchačů.
  var bound = new WeakSet();

  var dialog, returnFocus = null;

  function openDialog() {
    if (!dialog || dialog.open) return;
    returnFocus = document.activeElement;
    closeMobileMenu();
    dialog.showModal();
    lockScroll(true);
  }
  function closeDialog() {
    if (dialog && dialog.open) dialog.close();
  }

  // Delegace kliknutí na libovolný [data-inquiry] prvek (tlačítka v hero, nav,
  // pásu i detailu dne v kalendáři). data-training, data-date a data-message,
  // pokud jsou přítomné, se před otevřením formuláře přeplní přes sdílenou
  // Livewire událost inquiry-prefill (datum server přijme, jen když je pro
  // daný typ tréninku platné).
  document.addEventListener('click', function (event) {
    var trigger = event.target.closest('[data-inquiry]');
    if (!trigger) return;
    event.preventDefault();
    var training = trigger.getAttribute('data-training');
    var date = trigger.getAttribute('data-date');
    var message = trigger.getAttribute('data-message');
    if ((training || date || message) && window.Livewire) {
      Livewire.dispatch('inquiry-prefill', { trainingType: training || '', date: date || '', message: message || '' });
    }
    openDialog();
  });

  document.addEventListener('click', function (event) {
    if (event.target.closest('[data-dialog-close]')) closeDialog();
  });

  // 'close' nebublá — zachytávací posluchač na dokumentu platí pro každý dialog, i ten ze snímku
  // stránky. Událost chodí asynchronně: když se dialog mezitím znovu otevřel (initAll zavře obnovený
  // dialog a kvůli #inquiry ho hned otevře), stránku neodemyká.
  document.addEventListener('close', function (event) {
    if (event.target !== dialog || dialog.open) return;
    lockScroll(false);
    if (location.hash === '#inquiry') history.replaceState(null, '', location.pathname + location.search);
    if (returnFocus && returnFocus.isConnected) returnFocus.focus();
  }, true);

  function initDialog() {
    dialog = document.getElementById('inquiry-dialog');
    if (!dialog || bound.has(dialog)) return;
    bound.add(dialog);

    // Safari fallback pro light-dismiss kliknutím na backdrop (closedby="any"
    // pokrývá prohlížeče, co ho podporují nativně).
    if (!('closedBy' in HTMLDialogElement.prototype)) {
      dialog.addEventListener('click', function (event) {
        if (event.target !== dialog) return;
        var b = dialog.getBoundingClientRect();
        if (event.clientX < b.left || event.clientX > b.right || event.clientY < b.top || event.clientY > b.bottom) {
          dialog.close();
        }
      });
    }
  }

  // ── Mobilní menu: focus trap + návrat fokusu ──
  var menu, menuToggle, menuFocusables = [];

  function trapKeydown(event) {
    if (event.key === 'Escape') { closeMobileMenu(); return; }
    if (event.key !== 'Tab' || !menuFocusables.length) return;
    var first = menuFocusables[0], last = menuFocusables[menuFocusables.length - 1];
    if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
    else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
  }

  // Zbytek stránky (hlavička za menu, hlavní obsah, patička) je při otevřeném
  // menu vizuálně skrytý za overlay — inert ho skryje i pro asistivní technologie.
  function setBackgroundInert(state) {
    [document.getElementById('site-header'), document.getElementById('main-content'), document.querySelector('.site-footer'), document.getElementById('cookie-consent')]
      .forEach(function (el) {
        if (!el) return;
        if (state) el.setAttribute('inert', ''); else el.removeAttribute('inert');
      });
  }

  function openMobileMenu() {
    if (!menu || !menu.hidden) return;
    menu.hidden = false;
    menuToggle.setAttribute('aria-expanded', 'true');
    menuFocusables = Array.prototype.slice.call(menu.querySelectorAll('a, button'));
    lockScroll(true);
    setBackgroundInert(true);
    document.addEventListener('keydown', trapKeydown);
    var firstLink = menu.querySelector('a');
    if (firstLink) firstLink.focus(); else if (menuFocusables[0]) menuFocusables[0].focus();
  }
  function closeMobileMenu() {
    if (!menu || menu.hidden) return;
    menu.hidden = true;
    menuToggle.setAttribute('aria-expanded', 'false');
    lockScroll(false);
    setBackgroundInert(false);
    document.removeEventListener('keydown', trapKeydown);
    if (menuToggle) menuToggle.focus();
  }

  function initMenu() {
    menu = document.getElementById('mobile-menu');
    menuToggle = document.getElementById('menu-toggle');
    if (!menu || !menuToggle || bound.has(menu)) return;
    bound.add(menu);
    menuToggle.addEventListener('click', openMobileMenu);
    var closeBtn = document.getElementById('mobile-menu-close');
    if (closeBtn) closeBtn.addEventListener('click', closeMobileMenu);
    menu.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', closeMobileMenu); });
  }

  // ── Sdílený focus-trap pro Alpine modály vnořené v obsahu stránky (certifikáty,
  // náhled PDF) — na rozdíl od mobilního menu (sourozenec <main>) tyto modály
  // leží uvnitř #main-content, takže je nelze zaslepit najednou; místo toho se
  // inertem postupně zaslepí větve od <body> až k modálu, modál samotný zůstane
  // interaktivní. Zpřístupněno jako window.__inertAllExcept / __releaseInert,
  // ať je můžou použít i Alpine komponenty mimo tento skript. Zároveň zamyká rolování stránky.
  function inertAllExcept(keepEl) {
    lockScroll(true);
    var node = keepEl;
    while (node && node !== document.body) {
      var parent = node.parentElement;
      if (parent) {
        Array.prototype.forEach.call(parent.children, function (child) {
          if (child !== node) { child.setAttribute('inert', ''); child.setAttribute('data-modal-inert', ''); }
        });
      }
      node = parent;
    }
  }
  function releaseInert() {
    lockScroll(false);
    document.querySelectorAll('[data-modal-inert]').forEach(function (el) {
      el.removeAttribute('inert');
      el.removeAttribute('data-modal-inert');
    });
  }
  window.__inertAllExcept = inertAllExcept;
  window.__releaseInert = releaseInert;

  // ── Header scroll state (IntersectionObserver na sentinelu, re-observe po navigaci) ──
  var headerObserver = null;
  function initHeaderScroll() {
    var header = document.getElementById('site-header');
    var sentinel = document.getElementById('nav-sentinel');
    if (!header || !sentinel) return;
    if (headerObserver) headerObserver.disconnect();
    headerObserver = new IntersectionObserver(function (entries) {
      header.classList.toggle('is-scrolled', !entries[0].isIntersecting);
    }, { threshold: 0 });
    headerObserver.observe(sentinel);
  }

  function initAll() {
    if (lenis) { lenis.start(); lenis.resize(); }
    initDialog();
    initMenu();
    initHeaderScroll();
    // Snímek pro Zpět/Vpřed vrací i stav, ve kterém se odcházelo: otevřené menu, inert, zamčené body
    // a <dialog open>, který už není modální. Srovnáme ho do výchozího stavu, bez přesunu fokusu.
    if (menu && menuToggle) {
      menu.hidden = true;
      menuToggle.setAttribute('aria-expanded', 'false');
    }
    setBackgroundInert(false);
    document.removeEventListener('keydown', trapKeydown);
    releaseInert();
    document.querySelectorAll('dialog[open]').forEach(function (el) { el.close(); });
    if (location.hash === '#inquiry') openDialog();
  }

  document.addEventListener('livewire:navigated', initAll);
  window.addEventListener('hashchange', function () { if (location.hash === '#inquiry') openDialog(); });
})();
</script>

<script>
(function () {
  // Motion fallback (rodokmen fade/fill, svitek u Tréninku + hero stagger) pro prohlížeče bez
  // scroll-driven animací, spouštěč hero stagger třídy a odhalení textů [data-reveal].
  // Vypnuto úplně pod prefers-reduced-motion: reduce. Guard: wire:navigate skript spouští znovu,
  // posluchač livewire:navigated ale stačí jeden (jako u ostatních skriptů layoutu).
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (window.__cinematicMotionInit) return;
  window.__cinematicMotionInit = true;

  // Kde už visí posluchače a observery — jen v JS, stejně jako u menu: snímek pro Zpět/Vpřed
  // by data-* příznak vrátil na nové prvky bez nich. Třídy (rodokmen-armed, *-io) zůstávají v DOM.
  var revealBound = new WeakSet(), ioBound = new WeakSet();

  // body.is-ready jen pustí pozastavenou keyframe animaci (viz CSS). wire:navigate vyměňuje celé <body>,
  // takže příznak nesmí žít na hero prvku — snímek stránky pro návrat zpět by ho vrátil bez is-ready.
  function initHeroStagger() {
    var body = document.body;
    if (!document.querySelector('.hero-stagger') || body.classList.contains('is-ready')) return;
    var img = document.querySelector('.hero-bg img');
    var ready = function () { body.classList.add('is-ready'); };
    if (!img || img.complete) ready();
    else { img.addEventListener('load', ready, { once: true }); img.addEventListener('error', ready, { once: true }); }
  }

  function initRodokmenFallback() {
    var wrap = document.querySelector('.rodokmen-wrap');
    if (!wrap || ioBound.has(wrap)) return;
    if (window.CSS && CSS.supports && CSS.supports('(animation-timeline: view()) and (animation-range: entry)')) return;
    ioBound.add(wrap);
    wrap.classList.add('rodokmen-io');

    var fillObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) { wrap.classList.toggle('is-filled', entry.isIntersecting); });
    }, { threshold: 0, rootMargin: '0px 0px -40% 0px' });
    fillObserver.observe(wrap);
  }

  // Odhalení bodů rodokmenu ve chvíli, kdy k nim dojede čára (linka 60 % výšky okna, viz CSS).
  // Oběma směry a i po skoku přes kotvu: bod je odhalený, právě když je jeho tečka nad linkou.
  // Posluchače se samy odpojí, jakmile wire:navigate rodokmen z DOM odstraní.
  function initRodokmenReveal() {
    var wrap = document.querySelector('.rodokmen-wrap');
    if (!wrap || revealBound.has(wrap)) return;
    revealBound.add(wrap);
    wrap.classList.add('rodokmen-armed');

    var stops = Array.prototype.slice.call(wrap.querySelectorAll('.rodokmen-stop'));
    var queued = false;
    function update() {
      queued = false;
      if (!wrap.isConnected) {
        window.removeEventListener('scroll', queue);
        window.removeEventListener('resize', queue);
        return;
      }
      var line = window.innerHeight * .6;
      stops.forEach(function (stop) {
        stop.classList.toggle('is-reached', stop.querySelector('.rodokmen-dot').getBoundingClientRect().top <= line);
      });
    }
    function queue() {
      if (queued) return;
      queued = true;
      requestAnimationFrame(update);
    }
    window.addEventListener('scroll', queue, { passive: true });
    window.addEventListener('resize', queue);
    update();
  }

  function initPracticeFallback() {
    var grid = document.querySelector('.practice-grid');
    if (!grid || ioBound.has(grid)) return;
    if (window.CSS && CSS.supports && CSS.supports('(animation-timeline: view()) and (animation-range: entry)')) return;
    ioBound.add(grid);
    grid.classList.add('practice-io');

    var cardObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        cardObserver.unobserve(entry.target);
      });
    }, { threshold: .3 });
    grid.querySelectorAll('.practice-card').forEach(function (card) { cardObserver.observe(card); });
  }

  // Jednorázové odhalení textových bloků [data-reveal]. Skryje jen prvky, které jsou při inicializaci
  // celé pod spodním okrajem okna; cokoli viditelného (nebo nad oknem) se rovnou označí jako hotové.
  // Znovu se vyhodnocuje i "pending" — wire:navigate ho vrací ze snímku stránky při návratu zpět.
  // Jediný observer pro celé okno (window), protože tento skript se po každé navigaci spustí znovu.
  function initTextReveal() {
    if (window.__revealObserver) window.__revealObserver.disconnect();
    var observer = window.__revealObserver = new IntersectionObserver(function (entries) {
      var batch = 0;
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        entry.target.style.transitionDelay = Math.min(batch++ * 80, 240) + 'ms';
        entry.target.setAttribute('data-reveal', 'shown');
        observer.unobserve(entry.target);
      });
    }, { rootMargin: '0px 0px -10% 0px' });

    var fold = window.innerHeight;
    document.querySelectorAll('[data-reveal=""], [data-reveal="pending"]').forEach(function (el) {
      if (el.getBoundingClientRect().top > fold) {
        el.setAttribute('data-reveal', 'pending');
        observer.observe(el);
      } else {
        el.setAttribute('data-reveal', 'done');
      }
    });
  }

  function initAll() {
    initHeroStagger(); initRodokmenReveal(); initRodokmenFallback(); initPracticeFallback();
    // Až po snímku: po wire:navigate se scroll vrací nahoru teprve po livewire:navigated.
    requestAnimationFrame(initTextReveal);
  }
  document.addEventListener('livewire:navigated', initAll);
})();
</script>

<script>
(function () {
  // Automaticky rotující slideshow (stíračka) pro .slideshow prvky.
  // Re-init na livewire:navigated; intervaly se čistí na livewire:navigating.
  if (window.__cinematicSlideshowInit) return;
  window.__cinematicSlideshowInit = true;

  // Bez autoplay při prefers-reduced-motion zůstane viditelný první snímek,
  // popisek se ale i tak očísluje.
  var autoplay = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  var slideshows = [];

  function pad(n) { return (n < 10 ? '0' : '') + n; }

  // Popisek rozdělíme na úvod a doplněk podle první pomlčky — doplněk se
  // v pruhu sází tlumenější barvou, čte se ale úplně stejně jako dřív.
  function splitCaption(el, text) {
    var i = text.indexOf(' — ');
    el.firstElementChild.textContent = i === -1 ? text : text.slice(0, i);
    el.lastElementChild.textContent = i === -1 ? '' : text.slice(i + 1);
  }

  function prepareCaption(el) {
    if (el.dataset.plaqueSplit) return;
    el.dataset.plaqueSplit = '1';
    var text = el.textContent.trim();
    el.textContent = '';
    ['hero-plaque-lead', 'hero-plaque-detail'].forEach(function (cls) {
      var span = document.createElement('span');
      span.className = cls;
      el.appendChild(span);
    });
    splitCaption(el, text);
  }

  // Číslo snímku čte CSS přes attr() z data-slide / data-total.
  function paintCaption(el, index, total, text) {
    el.dataset.slide = pad(index + 1);
    el.dataset.total = pad(total);
    if (text) splitCaption(el, text);
  }

  function initSlideshow(root) {
    if (root.dataset.slideshowReady) return;
    var slides = Array.prototype.slice.call(root.querySelectorAll('.slide'));
    var dots   = Array.prototype.slice.call(root.querySelectorAll('.slideshow-dot'));
    if (slides.length < 2) return;

    root.dataset.slideshowReady = '1';
    var captionTarget = root.dataset.captionTarget || null;
    var caption = captionTarget ? document.querySelector(captionTarget) : null;
    // Snímek stránky pro návrat zpět (wire:navigate) může nést jiný aktivní snímek i rozběhnutý
    // přechod — aktuální index proto čteme z DOM a přechodové třídy uklidíme.
    var current = Math.max(0, slides.findIndex(function (slide) { return slide.classList.contains('is-active'); }));
    var finishTimer = null;

    function show(index) {
      slides.forEach(function (slide, i) {
        slide.classList.remove('is-entering', 'is-leaving');
        slide.classList.toggle('is-active', i === index);
      });
      dots.forEach(function (dot, i) { dot.classList.toggle('is-active', i === index); });
    }
    function paint(index) {
      if (!caption) return;
      paintCaption(caption, index, slides.length, slides[index].dataset.caption);
      caption.classList.remove('is-swapping');
    }
    // Dokončí rozběhnutý přechod hned (další tik, odchod ze stránky).
    function finish() {
      if (finishTimer === null) return;
      clearTimeout(finishTimer);
      finishTimer = null;
      show(current);
      paint(current);
    }

    show(current);
    if (caption) prepareCaption(caption);
    paint(current);
    if (!autoplay) return;

    var id = setInterval(function () {
      finish();
      var prev = slides[current];
      current = (current + 1) % slides.length;
      var next = slides[current];
      prev.classList.remove('is-active');
      prev.classList.add('is-leaving');
      next.classList.add('is-active', 'is-entering');
      dots.forEach(function (dot, i) { dot.classList.toggle('is-active', i === current); });
      // Popisek zmizí hned a nový nastoupí až po dojetí stíračky. Délku čteme z CSS; setTimeout
      // místo animationend, protože v tabu na pozadí se animační události nedoručují.
      if (caption) caption.classList.add('is-swapping');
      finishTimer = setTimeout(finish, parseFloat(getComputedStyle(next).animationDuration) * 1000 || 0);
    }, 6000);

    slideshows.push({ id: id, root: root, finish: finish });
  }

  function initAll() {
    document.querySelectorAll('.slideshow').forEach(function (root) {
      initSlideshow(root);
    });
  }

  // Při navigaci pryč dokončíme přechod, zastavíme autoplay a odebereme ready příznak, aby snímek
  // stránky pro návrat zpět byl čistý a slideshow se po návratu znovu inicializovala.
  document.addEventListener('livewire:navigating', function () {
    slideshows.forEach(function (item) {
      clearInterval(item.id);
      item.finish();
      delete item.root.dataset.slideshowReady;
    });
    slideshows = [];
  });

  document.addEventListener('livewire:navigated', initAll);
})();
</script>

</body>
</html>
