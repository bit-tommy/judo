<?php

use App\Models\Event;
use Livewire\Attributes\{Layout, Title};
use Livewire\Volt\Component;

/*
 * Akce klubu v novém designu (náhled /v2/akce). PHP část je shodná se živou stránkou
 * pages/akce — mění se jen layout a markup. Dotaz k akci otevírá sdílený dialog
 * layoutu ([data-inquiry] + data-message), náhled PDF přílohy je vlastní modál.
 */
new #[Layout('components.layouts.cinematic', [
    'metaDescription' => 'Plánované akce Judo Clubu Raion-ryu — soustředění, turnaje, semináře a pobyty japonských mistrů. Termíny, místa konání a archiv proběhlých akcí.',
])]
#[Title('Akce | Judo Club Raion-ryu')]
class extends Component {
    public function with(): array
    {
        return [
            'upcoming' => Event::upcoming()->get(),
            'past' => Event::past()->take(12)->get(),
            'pastTotal' => Event::past()->count(),
        ];
    }
}; ?>

<div class="v2-akce"
     x-data="{
       pdf: { open: false, url: '', download: '', name: '' },
       pdfReturnFocus: null,
       openPdf(d) {
         this.pdfReturnFocus = document.activeElement;
         this.pdf = { open: true, url: d.url, download: d.download, name: d.name };
         this.$nextTick(() => {
           if (window.__inertAllExcept) window.__inertAllExcept(this.$refs.pdfModal);
           if (this.$refs.pdfClose) this.$refs.pdfClose.focus();
         });
       },
       closePdf() {
         if (!this.pdf.open) return;
         this.pdf.open = false;
         this.pdf.url = '';
         if (window.__releaseInert) window.__releaseInert();
         if (this.pdfReturnFocus && this.pdfReturnFocus.isConnected) this.pdfReturnFocus.focus();
       },
     }"
     @keydown.escape.window="closePdf()">
<style>
  /* ─── Stránka „Akce" (v2) — vlasové výpisy akcí, štítky, náhled PDF ── */
  .v2-akce .ak-sub { font-size: 16px; color: var(--ink-mid); margin-top: 12px; margin-bottom: 32px; }
  .v2-akce svg { display: block; }

  /* ─── Nadcházející akce ─── */
  .v2-akce .ak-list { display: flex; flex-direction: column; gap: 1px; background: var(--rule); border: 1px solid var(--rule); }
  .v2-akce .ak-item { display: flex; align-items: flex-start; gap: 28px; padding: 28px 30px; background: var(--bg); }
  .v2-akce .ak-item.is-main { background: var(--bg-alt); border-left: 3px solid var(--accent); padding-left: 27px; }
  .v2-akce .ak-date { text-align: center; min-width: 60px; flex-shrink: 0; }
  .v2-akce .ak-day { display: block; font-family: var(--display); font-size: 36px; font-weight: 800; line-height: 1; color: var(--ink); }
  .v2-akce .ak-month { display: block; font-size: 11px; letter-spacing: .1em; text-transform: uppercase; color: var(--accent-muted); margin-top: 6px; font-weight: 600; }
  .v2-akce .ak-rule { width: 1px; align-self: stretch; background: var(--rule); flex-shrink: 0; }
  .v2-akce .ak-body { flex: 1; min-width: 0; }
  .v2-akce .ak-title { font-size: 22px; font-weight: 800; line-height: 1.2; margin-bottom: 6px; }
  .v2-akce .ak-meta { font-size: 13px; color: var(--ink-mid); display: flex; gap: 6px 18px; flex-wrap: wrap; }
  .v2-akce .ak-desc { margin-top: 10px; font-size: 15px; line-height: 1.7; color: var(--ink-mid); max-width: 62ch; }
  .v2-akce .ak-tag {
    flex-shrink: 0; margin-left: auto;
    font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase;
    padding: 5px 10px; white-space: nowrap;
  }
  .v2-akce .ak-tag.red { background: var(--accent); color: #fff; }
  .v2-akce .ak-tag.dark { background: var(--ink); color: #fff; }
  .v2-akce .ak-tag.line { border: 1px solid var(--rule); color: var(--ink-mid); }
  .v2-akce .ak-tag.faint { background: rgba(23,20,15,.07); color: var(--ink-mid); }

  /* ─── Proběhlé akce ─── */
  .v2-akce .ak-past { display: grid; grid-template-columns: 1fr 1fr; gap: 1px; background: var(--rule); border: 1px solid var(--rule); }
  /* Řádek archivu: datum + akce nahoře, název přes celou šířku, místo pod ním. */
  .v2-akce .ak-past-row {
    display: grid; grid-template-columns: minmax(0, 1fr) auto; gap: 4px 16px; align-items: baseline;
    padding: 18px 24px; background: var(--bg-alt);
  }
  .v2-akce .ak-past-row:last-child:nth-child(odd) { grid-column: 1 / -1; }
  .v2-akce .ak-past-date { grid-column: 1; grid-row: 1; font-size: 12px; letter-spacing: .04em; color: var(--accent-muted); font-weight: 600; white-space: nowrap; }
  .v2-akce .ak-past-actions { grid-column: 2; grid-row: 1; display: flex; gap: 14px; }
  .v2-akce .ak-past-title { grid-column: 1 / -1; font-size: 16px; font-weight: 600; line-height: 1.35; color: var(--ink); }
  .v2-akce .ak-past-place { grid-column: 1 / -1; font-size: 13px; color: var(--ink-mid); }
  .v2-akce .note { margin-top: 16px; font-size: 14px; color: var(--ink-mid); display: flex; align-items: center; gap: 10px; }
  .v2-akce .note::before { content: ''; display: block; width: 18px; height: 1px; background: var(--accent); flex-shrink: 0; }
  .v2-akce .note a { color: var(--accent-muted); text-decoration: underline; text-underline-offset: 3px; }

  .v2-akce .ak-empty {
    border: 1px dashed var(--rule); padding: 42px 28px; text-align: center; margin-top: 24px;
    font-size: 13px; letter-spacing: .06em; text-transform: uppercase; color: var(--ink-mid);
  }

  /* „Zeptat se na akci" — [data-inquiry], otevírá sdílený dialog layoutu */
  .v2-akce .ak-contact {
    display: inline-block; margin-top: 12px; background: transparent; border: none; padding: 6px 0;
    color: var(--accent-muted); font-family: var(--sans); font-size: 13px; font-weight: 600;
    letter-spacing: .04em; text-transform: uppercase; cursor: pointer; text-align: left;
  }
  .v2-akce .ak-past-contact, .v2-akce .ak-past-file {
    position: relative; background: transparent; border: none; padding: 0;
    color: var(--accent-muted); font-family: var(--sans); font-size: 11px; font-weight: 600; letter-spacing: .04em;
    text-transform: uppercase; cursor: pointer; white-space: nowrap; text-decoration: none;
  }
  .v2-akce .ak-past-contact::before, .v2-akce .ak-past-file::before { content: ''; position: absolute; inset: -6px -6px; }

  /* Příloha (zobrazit / stáhnout) — funguje jako <a> i <button> */
  .v2-akce .ak-file {
    display: inline-flex; align-items: center; gap: 9px; margin-top: 14px;
    font-family: var(--sans); font-size: 13px; font-weight: 600;
    color: var(--accent-muted); text-decoration: none; cursor: pointer;
    background: transparent; border: 1px solid var(--rule); padding: 9px 15px;
    transition: border-color 160ms var(--ease-out);
  }
  .v2-akce .ak-file svg { flex-shrink: 0; }
  .v2-akce .ak-file em { font-style: normal; font-weight: 400; color: var(--ink-mid); }

  /* Přidat do kalendáře (Google + .ics) */
  .v2-akce .ak-cal-row { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 12px; }
  .v2-akce .ak-cal {
    display: inline-flex; align-items: center; gap: 6px;
    background: transparent; border: 1px solid var(--rule); padding: 8px 13px;
    color: var(--accent-muted); font-family: var(--sans); font-size: 12px; font-weight: 600;
    letter-spacing: .04em; text-transform: uppercase; text-decoration: none;
    transition: border-color 160ms var(--ease-out);
  }

  @media (hover: hover) and (pointer: fine) {
    .v2-akce .ak-contact:hover, .v2-akce .ak-past-contact:hover, .v2-akce .ak-past-file:hover { text-decoration: underline; text-underline-offset: 3px; }
    .v2-akce .ak-file:hover, .v2-akce .ak-cal:hover { border-color: var(--accent-muted); }
  }

  /* ─── Náhled PDF v modálu ─── */
  .v2-akce .pdf-modal {
    position: fixed; inset: 0; z-index: 400;
    background: rgba(16,13,10,.72);
    display: flex; align-items: center; justify-content: center; padding: 40px 24px;
  }
  .v2-akce .pdf-modal-box {
    position: relative; width: 100%; max-width: 920px; height: 90vh;
    display: flex; flex-direction: column;
    background: var(--bg); border-top: 3px solid var(--accent);
  }
  .v2-akce .pdf-modal-head { display: flex; align-items: center; gap: 16px; flex-shrink: 0; padding: 13px 16px 13px 20px; border-bottom: 1px solid var(--rule); }
  .v2-akce .pdf-modal-title { font-size: 14px; font-weight: 600; color: var(--ink); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .v2-akce .pdf-modal-actions { margin-left: auto; display: flex; gap: 10px; align-items: center; flex-shrink: 0; }
  .v2-akce .pdf-dl {
    display: inline-flex; align-items: center; gap: 7px;
    background: var(--accent); color: #fff; text-decoration: none;
    font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
    padding: 9px 16px; transition: background-color 160ms var(--ease-out);
  }
  .v2-akce .pdf-close {
    background: transparent; border: 1px solid var(--rule); cursor: pointer;
    font-family: var(--sans); font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase;
    color: var(--ink-mid); padding: 9px 14px; transition: border-color 160ms var(--ease-out), color 160ms var(--ease-out);
  }
  @media (hover: hover) and (pointer: fine) {
    .v2-akce .pdf-dl:hover { background: var(--accent-muted); }
    .v2-akce .pdf-close:hover { border-color: var(--accent-muted); color: var(--accent-muted); }
  }
  .v2-akce .pdf-modal-body { flex: 1; min-height: 0; background: #525659; }
  .v2-akce .pdf-frame { width: 100%; height: 100%; border: none; display: block; }

  @media (max-width: 780px) {
    /* Mobil: datum a štítek v horním řádku, text akce pod nimi přes celou šířku. */
    .v2-akce .ak-item { display: grid; grid-template-columns: auto minmax(0, 1fr); gap: 14px 16px; padding: 22px 20px; }
    .v2-akce .ak-item.is-main { padding-left: 17px; }
    .v2-akce .ak-date { display: flex; align-items: baseline; gap: 8px; min-width: 0; text-align: left; }
    .v2-akce .ak-month { margin-top: 0; }
    .v2-akce .ak-rule { display: none; }
    .v2-akce .ak-tag { grid-column: 2; grid-row: 1; justify-self: end; align-self: center; margin-left: 0; }
    .v2-akce .ak-body { grid-column: 1 / -1; }
    .v2-akce .ak-past { grid-template-columns: 1fr; }
    .v2-akce .ak-past-row { padding: 16px 20px; }
    .v2-akce .pdf-modal { padding: 0; }
    .v2-akce .pdf-modal-box { max-width: none; height: 100%; border-top: none; }
    .v2-akce .pdf-modal-head { padding: 11px 12px 11px 16px; }
    .v2-akce .pdf-modal-title { font-size: 12px; }
    .v2-akce .pdf-dl, .v2-akce .pdf-close { padding: 8px 12px; }
  }
</style>

<header class="page-head">
  <div class="frame">
    <p class="section-eyebrow">Klub</p>
    <h1>Akce klubu</h1>
    <p class="page-lead page-sub">Soustředění, turnaje, semináře a pobyty japonských mistrů. Co nás čeká — a co už máme za sebou.</p>
  </div>
</header>

{{-- Nadcházející akce --}}
<section class="section frame" style="padding-top: 0;">
  <h2 class="section-title" data-reveal>Nadcházející akce</h2>

  <p class="ak-sub" data-reveal>{{ $upcoming->count() }} {{ $upcoming->count() === 1 ? 'akce' : ($upcoming->count() >= 2 && $upcoming->count() <= 4 ? 'akce' : 'akcí') }}</p>
  @if ($upcoming->isEmpty())
    <div class="ak-empty" data-reveal>Aktuálně nejsou naplánované žádné akce — sledujte tuto stránku.</div>
  @else
    <div class="ak-list">
      @foreach ($upcoming as $event)
        <article class="ak-item {{ $event->is_main ? 'is-main' : '' }}" wire:key="ak-{{ $event->id }}">
          <div class="ak-date">
            <span class="ak-day">{{ $event->day() }}</span>
            <span class="ak-month">{{ $event->monthAbbr() }}</span>
          </div>
          <div class="ak-rule"></div>
          <div class="ak-body">
            <h3 class="ak-title">{{ $event->title }}</h3>
            <div class="ak-meta">
              <span>{{ $event->dateRange() }}</span>
              @if ($event->place)<span>{{ $event->place }}</span>@endif
              @if ($event->note)<span>{{ $event->note }}</span>@endif
            </div>
            @if ($event->description)
              <p class="ak-desc about-body">{{ $event->description }}</p>
            @endif
            @if ($event->hasAttachment())
              <div>
                @if ($event->attachmentIsPdf())
                  <button type="button" class="ak-file"
                          data-url="{{ $event->attachmentInlineHref() }}"
                          data-download="{{ $event->attachmentHref() }}"
                          data-name="{{ $event->attachment_name }}"
                          @click="openPdf($el.dataset)">
                    <svg width="15" height="15" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M1.5 10S4.5 4.5 10 4.5 18.5 10 18.5 10 15.5 15.5 10 15.5 1.5 10 1.5 10z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><circle cx="10" cy="10" r="2.4" stroke="currentColor" stroke-width="1.5"/></svg>
                    <span>Zobrazit: {{ $event->attachment_name }}</span>
                    @if ($event->attachmentSizeLabel())<em>· {{ $event->attachmentSizeLabel() }}</em>@endif
                  </button>
                @else
                  <a class="ak-file" href="{{ $event->attachmentHref() }}">
                    <svg width="15" height="15" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 3v10m0 0l-3.6-3.6M10 13l3.6-3.6M4 16.5h12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>Stáhnout: {{ $event->attachment_name }}</span>
                    @if ($event->attachmentSizeLabel())<em>· {{ $event->attachmentSizeLabel() }}</em>@endif
                  </a>
                @endif
              </div>
            @endif
            <button type="button" class="ak-contact" data-inquiry data-training="Obecný dotaz"
                    data-message="Dotaz k akci „{{ $event->title }}&quot; ({{ $event->dateRange() }}): ">Zeptat se na akci &rarr;</button>
            <div class="ak-cal-row">
              <a class="ak-cal" target="_blank" rel="noopener" href="{{ $event->googleCalendarUrl() }}">Google kalendář <span aria-hidden="true">↗</span><span class="visually-hidden"> (otevře se v novém okně)</span></a>
              <a class="ak-cal" href="{{ route('events.calendar', $event) }}">Stáhnout .ics</a>
            </div>
          </div>
          <span class="ak-tag {{ $event->tagClass() }}">{{ $event->tagLabel() }}</span>
        </article>
      @endforeach
    </div>
  @endif
</section>

{{-- Proběhlé akce --}}
<section class="section" style="background: var(--bg-alt);">
  <div class="frame">
    <h2 class="section-title" data-reveal>Proběhlé akce</h2>

    <p class="ak-sub" data-reveal>{{ $pastTotal }} celkem</p>
    @if ($past->isEmpty())
      <div class="ak-empty" data-reveal>Archiv akcí se teprve plní.</div>
    @else
      <div class="ak-past">
        @foreach ($past as $event)
          <div class="ak-past-row" wire:key="ak-past-{{ $event->id }}">
            <span class="ak-past-date">{{ $event->dateRange() }}</span>
            <span class="ak-past-title">{{ $event->title }}</span>
            @if ($event->place)<span class="ak-past-place">{{ $event->place }}</span>@endif
            <span class="ak-past-actions">
              @if ($event->hasAttachment())
                @if ($event->attachmentIsPdf())
                  <button type="button" class="ak-past-file"
                          data-url="{{ $event->attachmentInlineHref() }}"
                          data-download="{{ $event->attachmentHref() }}"
                          data-name="{{ $event->attachment_name }}"
                          @click="openPdf($el.dataset)">PDF</button>
                @else
                  <a class="ak-past-file" href="{{ $event->attachmentHref() }}">{{ $event->attachmentExt() }} &darr;</a>
                @endif
              @endif
              <button type="button" class="ak-past-contact" data-inquiry data-training="Obecný dotaz"
                      data-message="Dotaz k akci „{{ $event->title }}&quot; ({{ $event->dateRange() }}): ">Dotaz</button>
            </span>
          </div>
        @endforeach
      </div>
      @if ($pastTotal > $past->count())
        <p class="note" data-reveal>Zobrazujeme posledních {{ $past->count() }} akcí. Fotky z proběhlých akcí najdete v <a href="{{ route('v2.gallery') }}">galerii</a>.</p>
      @else
        <p class="note" data-reveal>Fotky z proběhlých akcí najdete v <a href="{{ route('v2.gallery') }}">galerii</a>.</p>
      @endif
    @endif
  </div>
</section>

{{-- POPUP: NÁHLED PDF PŘÍLOHY (zámek stránky i Lenisu přes __inertAllExcept z layoutu) --}}
<div class="pdf-modal" x-ref="pdfModal" x-show="pdf.open" x-cloak
     x-transition.opacity.duration.200ms
     @click.self="closePdf()"
     role="dialog" aria-modal="true" aria-label="Náhled dokumentu">
  <div class="pdf-modal-box">
    <div class="pdf-modal-head">
      <span class="pdf-modal-title" x-text="pdf.name"></span>
      <div class="pdf-modal-actions">
        <a class="pdf-dl" :href="pdf.download">
          <svg width="14" height="14" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M10 3v10m0 0l-3.6-3.6M10 13l3.6-3.6M4 16.5h12" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
          Stáhnout
        </a>
        <button type="button" class="pdf-close" x-ref="pdfClose" @click="closePdf()">Zavřít&nbsp;✕</button>
      </div>
    </div>
    <div class="pdf-modal-body">
      <iframe class="pdf-frame" :src="pdf.url" title="Náhled dokumentu"></iframe>
    </div>
  </div>
</div>

</div>
