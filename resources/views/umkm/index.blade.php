@extends('layouts.app')

@section('title', 'Produk UMKM')
@section('meta_description', 'Produk UMKM unggulan Desa Sudimoro Boyolali - Belanja produk lokal berkualitas')

@push('styles')
<style>
    /* ── Hero ── */
    .umkm-hero {
        padding-top: 80px;
        background: linear-gradient(135deg, #1e40af 0%, #1D4ED8 50%, #2563eb 100%);
        position: relative;
        overflow: hidden;
    }
    .umkm-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.06) 0%, transparent 50%),
                          radial-gradient(circle at 80% 20%, rgba(255,255,255,0.04) 0%, transparent 40%);
        pointer-events: none;
    }
    .umkm-hero__inner {
        max-width: 80rem;
        margin: 0 auto;
        padding: 64px 24px 0;
        text-align: center;
        position: relative;
        z-index: 1;
    }
    .hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255,255,255,0.15);
        border: 1px solid rgba(255,255,255,0.2);
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 6px 14px;
        border-radius: 999px;
        margin-bottom: 20px;
    }
    .hero-title {
        font-size: clamp(2rem, 5vw, 3.25rem);
        font-weight: 800;
        color: #fff;
        line-height: 1.15;
        margin: 0 0 12px;
        letter-spacing: -0.02em;
    }
    .hero-title span { color: #bfdbfe; }
    .hero-desc {
        color: #bfdbfe;
        font-size: 1.0625rem;
        max-width: 480px;
        margin: 0 auto 36px;
        line-height: 1.6;
    }
    .hero-stats {
        display: inline-flex;
        align-items: center;
        gap: 0;
        background: rgba(255,255,255,0.1);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 16px;
        padding: 16px 32px;
        margin-bottom: 56px;
    }
    .hero-stat {
        text-align: center;
        padding: 0 24px;
    }
    .hero-stat + .hero-stat {
        border-left: 1px solid rgba(255,255,255,0.2);
    }
    .hero-stat__value {
        font-size: 1.5rem;
        font-weight: 800;
        color: #fff;
        display: block;
        line-height: 1;
        margin-bottom: 4px;
    }
    .hero-stat__label {
        font-size: 11px;
        font-weight: 600;
        color: rgba(191,219,254,0.9);
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }
    .hero-wave {
        display: block;
        width: 100%;
        margin-bottom: -1px;
    }

    /* ── Product Grid Section ── */
    .products-section {
        background: #f8fafc;
        padding: 56px 0 72px;
    }
    .products-inner {
        max-width: 80rem;
        margin: 0 auto;
        padding: 0 24px;
    }
    .products-divider {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 36px;
    }
    .products-divider__line {
        flex: 1;
        height: 1px;
        background: #e2e8f0;
    }
    .products-divider__label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #94a3b8;
        white-space: nowrap;
    }
    .products-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 24px;
    }
    @media (min-width: 640px) {
        .products-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (min-width: 1024px) {
        .products-grid { grid-template-columns: repeat(3, 1fr); }
    }

    /* ── Product Card ── */
    .p-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        transition: box-shadow 0.3s ease;
    }
    .p-card:hover {
        box-shadow: 0 8px 24px rgba(0,0,0,0.10);
    }
    .p-card__img {
        position: relative;
        width: 100%;
        height: 224px;
        overflow: hidden;
        background: #f1f5f9;
        flex-shrink: 0;
    }
    .p-card__img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 0.3s ease;
    }
    .p-card:hover .p-card__img img {
        transform: scale(1.03);
    }
    .p-card__no-img {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #cbd5e1;
        gap: 8px;
    }
    .p-card__no-img span {
        font-size: 12px;
        font-weight: 600;
        color: #94a3b8;
    }
    .p-card__badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: #1D4ED8;
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 999px;
        box-shadow: 0 2px 8px rgba(29,78,216,0.3);
    }
    .p-card__body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }
    .p-card__name {
        font-size: 0.9375rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 6px;
        line-height: 1.35;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
    }
    .p-card__desc {
        font-size: 0.8125rem;
        color: #64748b;
        line-height: 1.55;
        margin: 0 0 18px;
        flex: 1;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
    }
    .p-card__actions {
        display: flex;
        gap: 8px;
        margin-top: auto;
    }
    .btn-primary {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 12px;
        background: #1D4ED8;
        color: #fff;
        font-size: 0.8125rem;
        font-weight: 600;
        border-radius: 10px;
        text-decoration: none;
        border: none;
        transition: background 0.15s;
    }
    .btn-primary:hover { background: #1e40af; color: #fff; }
    .btn-wa {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 10px 12px;
        background: #16a34a;
        color: #fff;
        font-size: 0.8125rem;
        font-weight: 600;
        border-radius: 10px;
        text-decoration: none;
        border: none;
        transition: background 0.15s;
    }
    .btn-wa:hover { background: #15803d; color: #fff; }
    .btn-disabled {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 12px;
        background: #f1f5f9;
        color: #94a3b8;
        font-size: 0.8125rem;
        font-weight: 600;
        border-radius: 10px;
        cursor: not-allowed;
    }

    /* ── Empty State ── */
    .empty-state {
        text-align: center;
        padding: 80px 0;
    }
    .empty-state__icon {
        width: 72px; height: 72px;
        background: #eff6ff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }
</style>
@endpush

@section('content')

{{-- ====== HERO ====== --}}
<div class="umkm-hero">
    <div class="umkm-hero__inner">
        <div class="hero-pill">
            <svg width="13" height="13" fill="currentColor" viewBox="0 0 20 20">
                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3z"/>
                <path d="M16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"/>
            </svg>
            Belanja Produk Lokal
        </div>

        <h1 class="hero-title">
            Produk UMKM<br>
            <span>Desa Sudimoro</span>
        </h1>
        <p class="hero-desc">
            Produk berkualitas dari tangan para pengrajin dan pelaku usaha lokal Desa Sudimoro, Boyolali.
        </p>

        <div class="hero-stats">
            <div class="hero-stat">
                <span class="hero-stat__value">{{ $products->total() }}</span>
                <span class="hero-stat__label">Produk</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat__value">100%</span>
                <span class="hero-stat__label">Lokal</span>
            </div>
            <div class="hero-stat">
                <span class="hero-stat__value">Boyolali</span>
                <span class="hero-stat__label">Daerah</span>
            </div>
        </div>
    </div>

    <svg class="hero-wave" viewBox="0 0 1440 56" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
        <path d="M0 56L1440 56L1440 18C1080 -6 720 46 360 8L0 0L0 56Z" fill="#f8fafc"/>
    </svg>
</div>

{{-- ====== PRODUCTS ====== --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($products->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $product)
            <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-2 border border-gray-100">

                {{-- Image --}}
                <div class="relative h-56 overflow-hidden">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full bg-gray-50 border-2 border-dashed border-gray-200 flex flex-col items-center justify-center gap-2">
                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="text-gray-400 text-xs font-medium">Foto belum tersedia</span>
                        </div>
                    @endif
                    <span class="absolute top-3 left-3 bg-primary text-white text-xs font-bold px-3 py-1 rounded-full">UMKM</span>
                </div>

                {{-- Content --}}
                <div class="p-5 flex flex-col flex-1">
                    <h3 class="text-lg font-bold text-gray-900 mb-2 line-clamp-1">{{ $product->name }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed line-clamp-2 flex-1 mb-4">{{ $product->description }}</p>

                    <div class="flex gap-3">
                        <a href="{{ route('umkm.detail', $product->id) }}"
                           class="flex-1 inline-flex justify-center items-center px-4 py-2.5 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors duration-200">
                            Lihat Detail
                        </a>

                        @if($product->whatsapp)
                            <a href="https://wa.me/{{ $product->whatsapp }}"
                               target="_blank" rel="noopener noreferrer"
                               class="flex-1 inline-flex justify-center items-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-green-500 rounded-lg hover:bg-green-600 transition-colors duration-200">
                                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                                WhatsApp
                            </a>
                        @else
                            <div class="flex-1 inline-flex justify-center items-center px-4 py-2.5 text-sm font-semibold text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                                Tidak Tersedia
                            </div>
                        @endif
                    </div>
                </div>

            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            {{ $products->links() }}
        </div>

        @else
        <div class="text-center py-20">
            <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-700 mb-2">Belum Ada Produk</h3>
            <p class="text-gray-400 text-sm">Produk UMKM akan segera hadir.</p>
        </div>
        @endif

    </div>
</section>

@endsection
