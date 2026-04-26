@extends('layouts.app')

@section('title', $umkm->name ?? 'Detail Produk UMKM')
@section('meta_description', 'Detail produk ' . ($umkm->name ?? '') . ' oleh ' . ($umkm->owner ?? 'UMKM') . ' - Desa Sudimoro')

@push('styles')
<style>
    /* ══════════════════════════════════════
       HERO SLIDER
    ══════════════════════════════════════ */
    #hero-slider {
        position: relative;
        overflow: hidden;
        background: #0f172a;
        border-radius: 1.25rem;
    }

    .hero-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        transition: opacity 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        pointer-events: none;
    }
    .hero-slide.active {
        position: relative;
        opacity: 1;
        pointer-events: auto;
    }

    /* Slide image */
    .hero-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 6s ease;
    }
    .hero-slide.active img {
        transform: scale(1.04);
    }

    /* ── Thumbnail active ring ── */
    .thumb-btn {
        cursor: pointer;
        transition: all .25s;
        border: 2px solid transparent;
        border-radius: 0.75rem;
        overflow: hidden;
        flex-shrink: 0;
        opacity: .6;
    }
    .thumb-btn.active, .thumb-btn:hover { border-color: #1D4ED8; opacity: 1; }

    /* ── Dot bar ── */
    .slider-dot {
        height: 4px;
        border-radius: 9999px;
        background: rgba(255,255,255,.4);
        cursor: pointer;
        transition: all .35s;
        flex: 1 1 0;
        max-width: 32px;
    }
    .slider-dot.active { background: #fff; max-width: 48px; }

    /* ══════════════════════════════════════
       GALLERY GRID
    ══════════════════════════════════════ */
    .gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: 1rem;
        cursor: zoom-in;
        background: #f1f5f9;
        aspect-ratio: 1 / 1;
    }
    .gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        display: block;
    }
    .gallery-item:hover img { transform: scale(1.08); }
    .gallery-item .gallery-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(29,78,216,.55), rgba(59,130,246,.35));
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    .gallery-item:hover .gallery-overlay { opacity: 1; }

    /* ══════════════════════════════════════
       LIGHTBOX MODAL
    ══════════════════════════════════════ */
    #lightbox {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9000;
        background: rgba(0,0,0,.92);
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(6px);
    }
    #lightbox.open { display: flex; }
    #lightbox img {
        max-width: 90vw;
        max-height: 88vh;
        object-fit: contain;
        border-radius: 1rem;
        box-shadow: 0 32px 64px rgba(0,0,0,.6);
        animation: lbOpen .25s ease;
    }
    @keyframes lbOpen {
        from { opacity: 0; transform: scale(.95); }
        to   { opacity: 1; transform: scale(1); }
    }

    /* ══════════════════════════════════════
       STICKY SIDEBAR (desktop only)
    ══════════════════════════════════════ */
    @media (min-width: 1024px) {
        .sticky-info { position: sticky; top: 96px; }
    }

    /* ══════════════════════════════════════
       MISC ANIMATIONS
    ══════════════════════════════════════ */
    .badge-pulse {
        animation: badgePulse 2.5s ease infinite;
    }
    @keyframes badgePulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(29,78,216,.25); }
        50%       { box-shadow: 0 0 0 6px rgba(29,78,216,0); }
    }
</style>
@endpush

@section('content')

{{-- ██████████  PAGE HEADER  ██████████ --}}
<div class="pt-20 bg-gradient-to-br from-primary via-blue-700 to-blue-500">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        {{-- Breadcrumb --}}
        <nav class="mb-6 flex items-center gap-2 text-sm text-blue-200">
            <a href="{{ route('umkm') }}"
               class="hover:text-white transition-colors flex items-center gap-1 font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Produk UMKM
            </a>
            <span class="text-blue-400">/</span>
            <span class="text-white font-semibold truncate max-w-xs">{{ $umkm->name ?? 'Detail' }}</span>
        </nav>

        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                @if($umkm->category)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-white/20 text-white text-xs font-bold rounded-full mb-3">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-200 inline-block"></span>
                    {{ $umkm->category }}
                </span>
                @endif
                <h1 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white leading-tight">
                    {{ $umkm->name ?? '-' }}
                </h1>
                @if($umkm->owner)
                <p class="mt-2 text-blue-200 text-sm font-medium">oleh {{ $umkm->owner }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Wave divider --}}
    <div class="overflow-hidden">
        <svg viewBox="0 0 1440 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 56L1440 56L1440 20C1080 -8 720 46 360 8L0 0L0 56Z" fill="white"/>
        </svg>
    </div>
</div>

{{-- ██████████  MAIN SECTION  ██████████ --}}
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- ── 25 / 75 layout ── --}}
        <div class="flex flex-col lg:flex-row gap-8 items-start">

            {{-- ════════════════════════════════════════════════
                 LEFT — 25%  PRODUCT INFO CARD  (sticky)
                 ════════════════════════════════════════════════ --}}
            <aside class="w-full lg:w-1/4 flex-shrink-0 sticky-info">
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

                    {{-- Top gradient bar --}}
                    <div class="h-1.5 bg-gradient-to-r from-blue-500 via-blue-600 to-primary"></div>

                    <div class="p-6 space-y-5">

                        {{-- UMKM Badge --}}
                        <span class="badge-pulse inline-block px-3 py-1 bg-primary/10 text-primary text-xs font-bold rounded-full">
                            UMKM Desa Sudimoro
                        </span>

                        {{-- Category --}}
                        @if($umkm->category)
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 bg-amber-50 text-amber-700 text-xs font-semibold rounded-xl border border-amber-100">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                            </svg>
                            {{ $umkm->category }}
                        </div>
                        @endif

                        {{-- Product Name --}}
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Nama Produk</p>
                            <h2 class="text-xl font-extrabold text-gray-900 leading-snug">
                                {{ $umkm->name ?? '-' }}
                            </h2>
                        </div>

                        <hr class="border-gray-100">

                        {{-- Description --}}
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Deskripsi</p>
                            <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">
                                {{ $umkm->description ?? '-' }}
                            </p>
                        </div>

                        {{-- Owner --}}
                        @if($umkm->owner)
                        <hr class="border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Pemilik / UMKM</p>
                                <p class="text-sm font-bold text-gray-800">{{ $umkm->owner }}</p>
                            </div>
                        </div>
                        @endif

                        {{-- Address --}}
                        @if($umkm->address)
                        <div class="flex items-start gap-3">
                            <div class="w-9 h-9 rounded-xl bg-blue-50 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-4 h-4 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest">Alamat</p>
                                <p class="text-sm font-semibold text-gray-800 leading-relaxed">{{ $umkm->address }}</p>
                            </div>
                        </div>
                        @endif

                        <hr class="border-gray-100">

                        {{-- WhatsApp CTA --}}
                        @php
                            $waNumber = $umkm->phone ?? $umkm->whatsapp ?? null;
                            $waText   = urlencode('Halo, saya tertarik dengan produk ' . ($umkm->name ?? 'Anda') . '. Boleh saya mendapatkan informasi lebih lanjut?');
                        @endphp

                        @if($waNumber)
                        <a id="wa-btn"
                           href="https://wa.me/{{ $waNumber }}?text={{ $waText }}"
                           target="_blank" rel="noopener noreferrer"
                           class="group flex items-center justify-center gap-2.5 w-full px-5 py-3.5
                                  bg-gradient-to-r from-green-500 to-emerald-500
                                  hover:from-green-600 hover:to-emerald-600
                                  active:scale-95 text-white text-sm font-bold rounded-xl
                                  transition-all duration-200 shadow-lg shadow-green-100/80">
                            <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Hubungi via WhatsApp
                        </a>
                        @else
                        <div class="flex items-center justify-center gap-2 w-full px-5 py-3.5
                                    bg-gray-100 text-gray-400 text-sm font-medium rounded-xl cursor-not-allowed">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            Kontak Tidak Tersedia
                        </div>
                        @endif

                        {{-- Back button --}}
                        <a href="{{ route('umkm') }}"
                           class="flex items-center justify-center gap-2 w-full px-5 py-3
                                  border-2 border-gray-200 hover:border-primary hover:text-primary
                                  text-gray-500 text-sm font-bold rounded-xl transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                            Kembali ke Daftar
                        </a>

                    </div>{{-- /p-6 --}}
                </div>{{-- /card --}}
            </aside>

            {{-- ════════════════════════════════════════════════
                 RIGHT — 75%  SLIDER + GALLERY
                 ════════════════════════════════════════════════ --}}
            <div class="w-full lg:w-3/4 space-y-8">

                {{-- ── Build image arrays ── --}}
                @php
                    // HERO SLIDER images = main image + gallery
                    $sliderImages = [];
                    if ($umkm->image) {
                        $sliderImages[] = [
                            'src'   => asset('storage/' . $umkm->image),
                            'label' => 'Foto Utama',
                        ];
                    }
                    $galleryImages = $umkm->gallery ?? [];
                    foreach ($galleryImages as $g) {
                        $sliderImages[] = [
                            'src'   => asset('storage/' . $g),
                            'label' => 'Galeri',
                        ];
                    }

                    $hasSlider  = count($sliderImages) > 0;
                    $multiSlide = count($sliderImages) > 1;
                @endphp

                {{-- ════ HERO IMAGE SLIDER ════ --}}
                <div id="hero-slider"
                     class="shadow-2xl"
                     style="height: clamp(320px, 50vw, 560px);">

                    {{-- Slides --}}
                    @if($hasSlider)
                        @foreach($sliderImages as $i => $slide)
                        <div class="hero-slide {{ $i === 0 ? 'active' : '' }}"
                             style="height: clamp(320px, 50vw, 560px);"
                             data-index="{{ $i }}">
                            <img src="{{ $slide['src'] }}"
                                 alt="{{ $umkm->name ?? 'Produk' }} — {{ $slide['label'] }} {{ $i + 1 }}"
                                 loading="{{ $i === 0 ? 'eager' : 'lazy' }}">

                            {{-- Caption overlay --}}
                            <div class="absolute bottom-0 left-0 right-0 p-6
                                        bg-gradient-to-t from-black/70 via-black/20 to-transparent">
                                <p class="text-white font-bold text-lg drop-shadow">{{ $umkm->name ?? '' }}</p>
                                <div class="flex items-center gap-3 mt-2">
                                    @if($umkm->category)
                                    <span class="px-2.5 py-0.5 bg-white/25 backdrop-blur text-white text-xs font-semibold rounded-full">
                                        {{ $umkm->category }}
                                    </span>
                                    @endif
                                    @if($multiSlide)
                                    <span class="text-white/70 text-xs">{{ $slide['label'] }} · {{ $i + 1 }}/{{ count($sliderImages) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        {{-- No image placeholder --}}
                        <div class="hero-slide active flex flex-col items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100"
                             style="height: clamp(320px, 50vw, 560px);">
                            <svg class="w-24 h-24 text-blue-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-blue-300 font-semibold text-lg">Foto belum tersedia</p>
                            <p class="text-blue-200 text-sm mt-1">Hubungi pengelola untuk foto produk</p>
                        </div>
                    @endif

                    {{-- Prev / Next arrows --}}
                    @if($multiSlide)
                    <button id="slider-prev"
                            class="absolute left-4 top-1/2 -translate-y-1/2 z-20
                                   w-11 h-11 rounded-full bg-white/90 hover:bg-white
                                   shadow-xl flex items-center justify-center
                                   transition-all duration-200 hover:scale-110 active:scale-95">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <button id="slider-next"
                            class="absolute right-4 top-1/2 -translate-y-1/2 z-20
                                   w-11 h-11 rounded-full bg-white/90 hover:bg-white
                                   shadow-xl flex items-center justify-center
                                   transition-all duration-200 hover:scale-110 active:scale-95">
                        <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    {{-- Dot bar --}}
                    <div id="slider-dots"
                         class="absolute bottom-5 left-1/2 -translate-x-1/2 z-20
                                flex items-center gap-1.5">
                        @foreach($sliderImages as $i => $slide)
                        <button class="slider-dot {{ $i === 0 ? 'active' : '' }}"
                                data-dot="{{ $i }}"
                                aria-label="Slide {{ $i + 1 }}"></button>
                        @endforeach
                    </div>
                    @endif

                </div>{{-- /#hero-slider --}}

                {{-- ── THUMBNAIL STRIP ── --}}
                @if($multiSlide)
                <div class="flex gap-3 overflow-x-auto pb-1" id="thumb-strip">
                    @foreach($sliderImages as $i => $slide)
                    <button class="thumb-btn {{ $i === 0 ? 'active' : '' }} w-20 h-16"
                            data-thumb="{{ $i }}"
                            aria-label="Thumbnail {{ $i + 1 }}">
                        <img src="{{ $slide['src'] }}"
                             alt="Thumbnail {{ $i + 1 }}"
                             class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif

                {{-- ════ GALLERY GRID SECTION ════ --}}
                @if($galleryImages && count($galleryImages) > 0)
                <div class="space-y-5 aos-fade-up">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-extrabold text-gray-900">Galeri Foto UMKM</h2>
                            <p class="text-sm text-gray-500">Proses produksi, variasi produk & tampilan toko</p>
                        </div>
                    </div>

                    {{-- Grid --}}
                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-4" id="gallery-grid">
                        @foreach($galleryImages as $gIndex => $gImg)
                        <div class="gallery-item"
                             data-lb-src="{{ asset('storage/' . $gImg) }}"
                             tabindex="0"
                             role="button"
                             aria-label="Lihat foto {{ $gIndex + 1 }}">
                            <img src="{{ asset('storage/' . $gImg) }}"
                                 alt="Galeri {{ $umkm->name ?? 'UMKM' }} foto {{ $gIndex + 1 }}"
                                 loading="lazy">
                            <div class="gallery-overlay">
                                <div class="w-12 h-12 rounded-full bg-white/30 backdrop-blur flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- ── INFO NOTE ── --}}
                <div class="flex items-start gap-3 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-5 border border-blue-100 aos-fade-up">
                    <div class="w-9 h-9 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800 mb-0.5">Produk Lokal Desa Sudimoro</p>
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Produk ini dihasilkan oleh pelaku UMKM warga Desa Sudimoro, Boyolali.
                            Dukung ekonomi lokal dengan membeli produk UMKM kita.
                        </p>
                    </div>
                </div>

            </div>{{-- /right panel --}}
        </div>{{-- /flex row --}}
    </div>
</section>

{{-- ██████████  GOOGLE MAPS SECTION  ██████████ --}}
@php
    /* ── Sanitize & normalise the stored map value ─────────────────────────
       Users sometimes paste the entire <iframe>…</iframe> tag instead of
       just the src URL. We handle both cases here.
    ─────────────────────────────────────────────────────────────────────── */
    $rawMap  = trim($umkm->map ?? '');
    $mapSrc  = '';

    if ($rawMap !== '') {
        if (str_contains($rawMap, '<iframe')) {
            // Extract src="…" from the pasted iframe tag
            preg_match('/src=["\']([^"\']+)["\']/', $rawMap, $m);
            $mapSrc = $m[1] ?? '';
        } else {
            $mapSrc = $rawMap;
        }

        // Strip stray whitespace / newlines that break iframe src
        $mapSrc = trim($mapSrc);

        // If someone saved a regular Google Maps link, convert it to embed
        // e.g. https://maps.google.com/?q=... or https://www.google.com/maps/place/...
        if ($mapSrc !== '' && !str_contains($mapSrc, '/maps/embed')) {
            // Try to extract coordinates from known patterns
            if (preg_match('/@(-?\d+\.\d+),(-?\d+\.\d+)/', $mapSrc, $coords)) {
                $lat = $coords[1];
                $lng = $coords[2];
                $mapSrc = "https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d1000!2d{$lng}!3d{$lat}!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1";
            } elseif (preg_match('/[?&]q=([^&]+)/', $mapSrc, $q)) {
                $query  = urlencode(urldecode($q[1]));
                $mapSrc = "https://www.google.com/maps/embed/v1/place?key=AIzaSyD-_placeholder_&q={$query}";
                // Fallback: use the output=embed trick on the original URL
                $mapSrc = preg_replace('/&output=[^&]*/', '', $rawMap);
                if (!str_contains($mapSrc, 'output=embed')) {
                    $mapSrc .= (str_contains($mapSrc, '?') ? '&' : '?') . 'output=embed';
                }
            }
        }
    }

    // Build a human-friendly "open in Google Maps" URL (never the embed URL)
    $openMapsUrl = '';
    if ($mapSrc !== '') {
        if (str_contains($mapSrc, 'maps/embed')) {
            // Convert embed URL → viewable URL
            $openMapsUrl = str_replace(['/maps/embed?pb=', '/maps/embed/v1/place'], ['/maps?pb=', '/maps/place'], $mapSrc);
        } else {
            $openMapsUrl = $rawMap; // original link is already viewable
        }
    }

    $hasValidMap = $mapSrc !== '' && str_contains($mapSrc, 'google.com/maps');
@endphp

@if($hasValidMap || $rawMap !== '')
<section class="bg-gray-50 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

        {{-- Section header --}}
        <div class="flex items-center gap-3 mb-7 aos-fade-up">
            <div class="w-11 h-11 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0">
                <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-xl font-extrabold text-gray-900">Lokasi Usaha</h2>
                <p class="text-sm text-gray-500">Temukan lokasi {{ $umkm->name ?? 'usaha ini' }} di peta</p>
            </div>
        </div>

        @if($hasValidMap)
            {{-- Map container with loading skeleton --}}
            <div class="relative w-full h-80 sm:h-96 rounded-2xl overflow-hidden shadow-xl border border-gray-200 aos-fade-up"
                 id="map-wrapper">

                {{-- Loading skeleton (hidden once iframe fires onload) --}}
                <div id="map-skeleton"
                     class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3
                            bg-gradient-to-br from-gray-100 to-gray-200 animate-pulse">
                    <div class="w-12 h-12 rounded-full bg-primary/20 flex items-center justify-center">
                        <svg class="w-6 h-6 text-primary/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-gray-400 font-medium">Memuat peta…</p>
                </div>

                <iframe
                    id="map-iframe"
                    src="{{ $mapSrc }}"
                    class="w-full h-full opacity-0 transition-opacity duration-500"
                    style="border: 0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    title="Lokasi {{ $umkm->name ?? 'UMKM' }}"
                    onload="
                        document.getElementById('map-skeleton').style.display='none';
                        this.classList.remove('opacity-0');
                        this.classList.add('opacity-100');
                    "
                ></iframe>
            </div>

            {{-- Action row --}}
            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                <p class="text-xs text-gray-400 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Klik peta untuk berinteraksi
                </p>
                <a href="{{ $openMapsUrl ?: $mapSrc }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold
                          text-white bg-primary hover:bg-blue-700 active:scale-95
                          transition-all duration-200 shadow-md shadow-primary/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Buka di Google Maps
                    <svg class="w-3.5 h-3.5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                </a>
            </div>

        @else
            {{-- Fallback: map data exists but URL is not valid/embed --}}
            <div class="w-full h-52 rounded-2xl border-2 border-dashed border-gray-200
                        flex flex-col items-center justify-center gap-3 bg-gray-50 aos-fade-up">
                <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center">
                    <svg class="w-6 h-6 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-400">Lokasi tidak tersedia</p>
                <p class="text-xs text-gray-300 text-center max-w-xs px-4">
                    URL peta belum valid. Gunakan URL embed dari Google Maps
                    (Bagikan → Sematkan peta → salin URL dari atribut <code class="font-mono">src</code>).
                </p>
            </div>
        @endif

    </div>
</section>
@endif

{{-- ██████████  LIGHTBOX MODAL  ██████████ --}}
<div id="lightbox" role="dialog" aria-modal="true" aria-label="Preview gambar">
    {{-- Close --}}
    <button id="lb-close"
            class="absolute top-4 right-4 z-50 w-10 h-10 rounded-full bg-white/20 hover:bg-white/40
                   flex items-center justify-center text-white transition-all duration-200">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>

    {{-- Prev / Next in lightbox --}}
    <button id="lb-prev"
            class="absolute left-4 top-1/2 -translate-y-1/2 z-50 w-10 h-10 rounded-full
                   bg-white/20 hover:bg-white/40 flex items-center justify-center text-white
                   transition-all duration-200 hidden">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
    </button>
    <button id="lb-next"
            class="absolute right-4 top-1/2 -translate-y-1/2 z-50 w-10 h-10 rounded-full
                   bg-white/20 hover:bg-white/40 flex items-center justify-center text-white
                   transition-all duration-200 hidden">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
    </button>

    <img id="lb-img" src="" alt="Preview">
</div>

@endsection

@push('scripts')
<script>
(function () {
    'use strict';

    /* ══════════════════════════════════════
       HERO SLIDER
    ══════════════════════════════════════ */
    const slides  = Array.from(document.querySelectorAll('.hero-slide'));
    const dots    = Array.from(document.querySelectorAll('.slider-dot'));
    const thumbs  = Array.from(document.querySelectorAll('.thumb-btn'));
    const DELAY   = 4000; // 4 seconds auto-slide

    let current = 0;
    let timer   = null;

    function goTo(n) {
        slides[current].classList.remove('active');
        if (dots[current])   dots[current].classList.remove('active');
        if (thumbs[current]) thumbs[current].classList.remove('active');

        current = ((n % slides.length) + slides.length) % slides.length;

        slides[current].classList.add('active');
        if (dots[current])   dots[current].classList.add('active');
        if (thumbs[current]) {
            thumbs[current].classList.add('active');
            
            // Scroll thumbnail horizontally without affecting page vertical scroll
            const strip = document.getElementById('thumb-strip');
            if (strip) {
                const thumbLeft = thumbs[current].offsetLeft;
                const thumbWidth = thumbs[current].offsetWidth;
                const stripWidth = strip.clientWidth;
                
                // Center the active thumbnail in the strip
                strip.scrollTo({
                    left: thumbLeft - (stripWidth / 2) + (thumbWidth / 2),
                    behavior: 'smooth'
                });
            }
        }
    }

    function startAuto() {
        if (slides.length <= 1) return;
        timer = setInterval(() => goTo(current + 1), DELAY);
    }

    function stopAuto()  { clearInterval(timer); }
    function resetAuto() { stopAuto(); startAuto(); }

    // Arrows
    const btnPrev = document.getElementById('slider-prev');
    const btnNext = document.getElementById('slider-next');
    if (btnPrev) btnPrev.addEventListener('click', () => { goTo(current - 1); resetAuto(); });
    if (btnNext) btnNext.addEventListener('click', () => { goTo(current + 1); resetAuto(); });

    // Dots
    dots.forEach(dot => {
        dot.addEventListener('click', () => { goTo(parseInt(dot.dataset.dot)); resetAuto(); });
    });

    // Thumbnails
    thumbs.forEach(thumb => {
        thumb.addEventListener('click', () => { goTo(parseInt(thumb.dataset.thumb)); resetAuto(); });
    });

    // Pause on hover
    const sliderEl = document.getElementById('hero-slider');
    if (sliderEl) {
        sliderEl.addEventListener('mouseenter', stopAuto);
        sliderEl.addEventListener('mouseleave', startAuto);
    }

    // Touch / swipe support for mobile
    let touchStartX = 0;
    if (sliderEl) {
        sliderEl.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
        sliderEl.addEventListener('touchend', e => {
            const diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) { goTo(diff > 0 ? current + 1 : current - 1); resetAuto(); }
        }, { passive: true });
    }

    // Keyboard navigation
    document.addEventListener('keydown', e => {
        if (e.key === 'ArrowLeft')  { goTo(current - 1); resetAuto(); }
        if (e.key === 'ArrowRight') { goTo(current + 1); resetAuto(); }
    });

    // Kick off
    startAuto();


    /* ══════════════════════════════════════
       LIGHTBOX
    ══════════════════════════════════════ */
    const lightbox = document.getElementById('lightbox');
    const lbImg    = document.getElementById('lb-img');
    const lbClose  = document.getElementById('lb-close');
    const lbPrev   = document.getElementById('lb-prev');
    const lbNext   = document.getElementById('lb-next');

    const galleryItems  = Array.from(document.querySelectorAll('.gallery-item'));
    let lbCurrentIndex  = 0;

    function openLightbox(index) {
        lbCurrentIndex = index;
        const src = galleryItems[index].dataset.lbSrc;
        lbImg.src = src;
        lightbox.classList.add('open');
        document.body.style.overflow = 'hidden';

        // Show prev/next only if multiple images
        if (galleryItems.length > 1) {
            lbPrev.classList.remove('hidden');
            lbNext.classList.remove('hidden');
        }
    }

    function closeLightbox() {
        lightbox.classList.remove('open');
        document.body.style.overflow = '';
        lbImg.src = '';
    }

    function lbNavigate(dir) {
        lbCurrentIndex = ((lbCurrentIndex + dir) % galleryItems.length + galleryItems.length) % galleryItems.length;
        lbImg.style.opacity = 0;
        setTimeout(() => {
            lbImg.src = galleryItems[lbCurrentIndex].dataset.lbSrc;
            lbImg.style.opacity = 1;
        }, 150);
    }

    // Wire up gallery items
    galleryItems.forEach((item, i) => {
        item.addEventListener('click',   () => openLightbox(i));
        item.addEventListener('keydown', e => { if (e.key === 'Enter' || e.key === ' ') openLightbox(i); });
    });

    if (lbClose) lbClose.addEventListener('click', closeLightbox);
    if (lbPrev)  lbPrev.addEventListener('click',  () => lbNavigate(-1));
    if (lbNext)  lbNext.addEventListener('click',  () => lbNavigate(1));

    // Close on backdrop click
    lightbox.addEventListener('click', e => { if (e.target === lightbox) closeLightbox(); });

    // Close on Escape, navigate with arrows in lightbox
    document.addEventListener('keydown', e => {
        if (!lightbox.classList.contains('open')) return;
        if (e.key === 'Escape')     closeLightbox();
        if (e.key === 'ArrowLeft')  lbNavigate(-1);
        if (e.key === 'ArrowRight') lbNavigate(1);
    });

    // Smooth image fade in lightbox
    lbImg.style.transition = 'opacity 0.15s ease';

})();
</script>
@endpush
