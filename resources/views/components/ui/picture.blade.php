{{--
    Responzivní fotka nového designu (layout cinematic): WebP + JPG sada z public/images/v2/
    pojmenovaná {name}-{šířka}.{webp|jpg} (generuje se z originálů v public/images/).

    <x-ui.picture name="hero-tatami" :widths="[800, 1200, 1600]" sizes="60vw"
                  :width="1600" :height="1200" alt="…" />

    width/height = rozměr největší varianty (rezervuje místo, žádné poskakování layoutu).
    Atributy navíc (class, style, data-*) dostane <picture>; img-style jde na <img>
    (např. object-position). eager = LCP fotka (bez lazy loadingu, fetchpriority high).
--}}
@props([
    'name',
    'widths',
    'sizes',
    'width',
    'height',
    'alt' => '',
    'eager' => false,
    'imgStyle' => null,
])

@php
    $srcset = fn (string $ext) => collect($widths)
        ->map(fn (int $w) => asset("images/v2/{$name}-{$w}.{$ext}")." {$w}w")
        ->implode(', ');
@endphp

<picture {{ $attributes }}>
  <source type="image/webp" srcset="{{ $srcset('webp') }}" sizes="{{ $sizes }}">
  <img src="{{ asset('images/v2/'.$name.'-'.max($widths).'.jpg') }}"
       srcset="{{ $srcset('jpg') }}" sizes="{{ $sizes }}"
       width="{{ $width }}" height="{{ $height }}" alt="{{ $alt }}" decoding="async"
       @if ($eager) fetchpriority="high" @else loading="lazy" @endif
       @if ($imgStyle) style="{{ $imgStyle }}" @endif>
</picture>
