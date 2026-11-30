<?php

use App\Support\CookieConsent;
use Livewire\Attributes\{Layout, On, Title};
use Livewire\Volt\Component;

/*
 * Cookies v novém designu (náhled /v2/cookies). PHP část je shodná se živou stránkou
 * pages/cookies — mění se jen layout a markup. Cookie lišta (livewire:cookie-banner)
 * je v layoutu cinematic stejná jako na starém webu.
 */
new #[Layout('components.layouts.cinematic', [
    'metaDescription' => 'Jaké cookies web Judo Clubu Raion-ryu používá, k čemu slouží a jak změnit svou volbu. Žádné reklamy ani sledování napříč weby.',
])]
#[Title('Cookies | Judo Club Raion-ryu')]
class extends Component {
    /** Aktuální volba návštěvníka: all / necessary / null (zatím žádná). */
    public ?string $choice = null;

    public function mount(): void
    {
        $this->choice = CookieConsent::fromRequest(request());
    }

    /** Lišta právě uložila novou volbu – promítneme ji do stránky bez reloadu. */
    #[On('cookie-consent-changed')]
    public function updateChoice(string $choice): void
    {
        $this->choice = in_array($choice, [CookieConsent::ALL, CookieConsent::NECESSARY], true) ? $choice : null;
    }

    public function with(): array
    {
        return [
            'sessionCookie' => config('session.cookie'),
            'sessionMinutes' => (int) config('session.lifetime'),
            'decided' => $this->choice !== null,
            'allowsAnalytics' => $this->choice === CookieConsent::ALL,
        ];
    }
}; ?>

<div class="v2-cookies">
<style>
  /* ─── Stránka „Cookies" (v2) — scopováno pod .v2-cookies ──────────────── */
  .v2-cookies .cookies-layout { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 20rem); gap: 64px; align-items: start; }
  .v2-cookies .cookies-body h2 { font-weight: 800; font-size: clamp(24px, 2.6vw, 32px); line-height: 1.05; margin: 48px 0 14px; }
  .v2-cookies .cookies-body h2:first-child { margin-top: 0; }
  .v2-cookies .cookies-body p { font-size: 16px; line-height: 1.75; color: var(--ink-mid); max-width: 68ch; }
  .v2-cookies .cookies-body p + p { margin-top: 14px; }
  .v2-cookies .cookies-body strong { color: var(--ink); }
  .v2-cookies .cookies-body a { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; }

  .v2-cookies .cookie-table { margin: 8px 0 20px; }
  .v2-cookies .cookie-table td { vertical-align: top; color: var(--ink-mid); line-height: 1.6; }
  .v2-cookies .cookie-table code { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 13px; color: var(--ink); white-space: nowrap; }
  .v2-cookies .cookie-tag { display: inline-block; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; padding: 4px 8px; white-space: nowrap; }
  .v2-cookies .cookie-tag.necessary { background: var(--ink); color: var(--bg); }
  .v2-cookies .cookie-tag.analytics { background: var(--accent); color: #fff; }

  /* Panel s aktuální volbou drží při scrollu pod hlavičkou. */
  .v2-cookies .cookies-panel { position: sticky; top: calc(var(--header-h) + 24px); }
  .v2-cookies .panel-choice { font-family: var(--display); font-weight: 800; font-size: 28px; text-transform: uppercase; line-height: 1.05; color: var(--ink); margin-bottom: 10px; }
  .v2-cookies .panel-choice.none { color: var(--ink-mid); }
  .v2-cookies .cookies-panel .btn-primary { margin-top: 20px; }

  @media (max-width: 900px) {
    .v2-cookies .cookies-layout { grid-template-columns: minmax(0, 1fr); gap: 40px; }
    .v2-cookies .cookies-panel { position: static; order: -1; }
  }
  /* Mobil: tabulka jako karty — popisek sloupce z data-label. */
  @media (max-width: 700px) {
    .v2-cookies .cookie-table thead { display: none; }
    .v2-cookies .cookie-table, .v2-cookies .cookie-table tbody, .v2-cookies .cookie-table tr, .v2-cookies .cookie-table td { display: block; width: 100%; }
    .v2-cookies .cookie-table tr { border-top: 1px solid var(--ink); padding-block: 8px 12px; }
    .v2-cookies .cookie-table td { border-bottom: 0; padding: 6px 0; }
    .v2-cookies .cookie-table td::before { content: attr(data-label); display: block; font-size: 11px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: var(--ink-mid); margin-bottom: 2px; }
  }
</style>

<header class="page-head">
  <div class="frame">
    <p class="section-eyebrow">Informace</p>
    <h1>Cookies</h1>
    <p class="page-lead page-sub">
      Co si web ukládá do vašeho prohlížeče, proč, a jak to změnit. Krátce: nezbytné minimum a – jen s vaším souhlasem – anonymní počítadlo návštěv.
    </p>
  </div>
</header>

<section class="section frame" style="padding-top: 24px;">
  <div class="cookies-layout">
    <div class="cookies-body">
      <h2>Co jsou cookies</h2>
      <p>Cookies jsou malé textové soubory, které si web ukládá ve vašem prohlížeči. Některé jsou nutné k tomu, aby stránky vůbec fungovaly (třeba zabezpečení formulářů), jiné slouží k měření návštěvnosti. Bez vašeho souhlasu používáme jen ty nezbytné.</p>

      <h2>Jaké cookies používáme</h2>
      <table class="table cookie-table">
        <caption class="visually-hidden">Cookies, které web používá</caption>
        <thead>
          <tr><th scope="col">Cookie</th><th scope="col">K čemu slouží</th><th scope="col">Typ</th><th scope="col">Platnost</th></tr>
        </thead>
        <tbody>
          <tr>
            <td data-label="Cookie"><code>{{ $sessionCookie }}</code></td>
            <td data-label="K čemu slouží">Relace návštěvníka – zabezpečení formulářů a fungování interaktivních částí webu (kalendář tréninků, poptávkový formulář, galerie).</td>
            <td data-label="Typ"><span class="cookie-tag necessary">Nezbytná</span></td>
            <td data-label="Platnost">{{ $sessionMinutes }} minut od poslední aktivity</td>
          </tr>
          <tr>
            <td data-label="Cookie"><code>XSRF-TOKEN</code></td>
            <td data-label="K čemu slouží">Ochrana formulářů proti podvrženým požadavkům (CSRF).</td>
            <td data-label="Typ"><span class="cookie-tag necessary">Nezbytná</span></td>
            <td data-label="Platnost">{{ $sessionMinutes }} minut od poslední aktivity</td>
          </tr>
          <tr>
            <td data-label="Cookie"><code>rr_cookie_consent</code></td>
            <td data-label="K čemu slouží">Pamatuje si vaši volbu z cookie lišty, aby se web neptal pořád dokola.</td>
            <td data-label="Typ"><span class="cookie-tag necessary">Nezbytná</span></td>
            <td data-label="Platnost">1 rok</td>
          </tr>
          <tr>
            <td data-label="Cookie"><code>rr_visitor</code></td>
            <td data-label="K čemu slouží">Náhodný anonymní identifikátor pro počítání unikátních návštěvníků (jeden záznam na den). Do databáze se ukládá jen jeho otisk – žádná IP adresa ani údaje o prohlížeči.</td>
            <td data-label="Typ"><span class="cookie-tag analytics">Analytická</span></td>
            <td data-label="Platnost">1 rok</td>
          </tr>
        </tbody>
      </table>
      <p>Analytickou cookie nastavíme jen po volbě <strong>Přijmout vše</strong>. Při volbě <strong>Pouze nezbytné</strong> ji neukládáme a případnou dřívější smažeme.</p>

      <h2>Služby třetích stran</h2>
      {{-- Nový design načítá jiná písma než starý web (Big Shoulders Display + Public Sans, viz layout cinematic). --}}
      <p>Písma webu (Big Shoulders Display a Public Sans) načítáme ze serverů Google Fonts – Google při tom obdrží vaši IP adresu, cookies ale nenastavuje. Žádné reklamní sítě, měřicí skripty třetích stran, vložená videa ani mapy web nepoužívá; fotky i videa v galerii běží z našeho serveru.</p>

      <h2>Jak volbu změnit</h2>
      <p>Kdykoli ji změníte tlačítkem <strong>Změnit nastavení</strong> na této stránce – znovu se otevře cookie lišta. Cookies můžete také smazat nebo zakázat přímo v nastavení prohlížeče; web pak bude fungovat dál, jen se vás lišta zeptá znovu.</p>

      <h2>Ochrana osobních údajů</h2>
      <p>Jak nakládáme s osobními údaji členů a zájemců o trénink, popisuje dokument <a href="{{ route('v2.downloads') }}">GDPR JC Raion-Ryu</a> v sekci Ke stažení. S dotazy se ozvěte přes <a href="{{ route('home.v2') }}#kontakt">kontakt</a> na úvodní stránce.</p>
    </div>

    <aside class="panel cookies-panel" aria-live="polite">
      <h3>Vaše volba</h3>
      @if ($allowsAnalytics)
        <div class="panel-choice">Přijmout vše</div>
        <p>Web počítá vaši návštěvu v anonymní statistice návštěvnosti.</p>
      @elseif ($decided)
        <div class="panel-choice">Pouze nezbytné</div>
        <p>Web ukládá jen cookies potřebné k fungování stránek.</p>
      @else
        <div class="panel-choice none">Zatím bez volby</div>
        <p>Dokud nerozhodnete, web používá jen nezbytné cookies a návštěvnost nepočítá.</p>
      @endif
      {{-- Alpine $dispatch doručí Livewire událost liště (#[On('cookie-consent-reopen')]). --}}
      <button type="button" class="btn-primary btn-sm" x-data x-on:click="$dispatch('cookie-consent-reopen')">Změnit nastavení</button>
    </aside>
  </div>
</section>

</div>
