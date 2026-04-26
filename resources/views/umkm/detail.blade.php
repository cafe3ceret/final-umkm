@extends('layouts.app')

@section('title', $product->name)
@section('meta_description', Str::limit($product->description, 160))

@section('content')

{{-- ====== PAGE HEADER ====== --}}
<div class="pt-20 bg-gradient-to-br from-primary to-blue-600">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        {{-- Breadcrumb --}}
        <nav class="mb-6 flex items-center gap-2 text-sm text-blue-200">
            <a href="{{ route('umkm') }}" class="hover:text-white transition-colors duration-200 flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Produk UMKM
            </a>
            <span class="text-blue-300">/</span>
            <span class="text-white font-semibold truncate max-w-xs">{{ $product->name }}</span>
        </nav>

        <div class="text-center">
            <span class="inline-block px-4 py-2 bg-white/20 text-white font-semibold text-sm rounded-full mb-4">Detail Produk</span>
            <h1 class="text-3xl md:text-5xl font-extrabold text-white leading-tight">{{ $product->name }}</h1>
        </div>
    </div>
    <div class="overflow-hidden">
        <svg viewBox="0 0 1440 60" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 60L1440 60L1440 20C1080 -10 720 50 360 10L0 0L0 60Z" fill="white"/>
        </svg>
    </div>
</div>

{{-- ====== DETAIL SECTION ====== --}}
<section class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">

            {{-- LEFT: Product Image --}}
            <div class="aos-fade-up">
                <div class="relative rounded-3xl overflow-hidden shadow-2xl aspect-square bg-gradient-to-br from-blue-100 to-blue-200">
                    @if($product->image)
                        <img
                            src="{{ Storage::url($product->image) }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover"
                        >
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-blue-400 to-blue-600">
                            <svg class="w-24 h-24 text-white/40 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <p class="text-white/60 text-sm font-medium">Belum ada foto</p>
                        </div>
                    @endif
                    {{-- Badge --}}
                    <span class="absolute top-4 left-4 bg-primary text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">UMKM</span>
                </div>
            </div>

            {{-- RIGHT: Product Info --}}
            <div class="aos-fade-up flex flex-col gap-6">

                {{-- Name --}}
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 leading-tight mb-1">{{ $product->name }}</h2>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-primary bg-blue-50 px-3 py-1 rounded-full">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                            Produk Unggulan
                        </span>
                        <span class="text-xs text-gray-400">Desa Sudimoro</span>
                    </div>
                </div>

                {{-- Divider --}}
                <hr class="border-gray-100">

                {{-- Description --}}
                <div>
                    <h3 class="text-sm font-bold text-gray-500 uppercase tracking-widest mb-3">Deskripsi Produk</h3>
                    <p class="text-gray-700 text-base leading-relaxed whitespace-pre-line">{{ $product->description }}</p>
                </div>

                {{-- Divider --}}
                <hr class="border-gray-100">

                {{-- CTA Buttons --}}
                <div class="flex flex-col sm:flex-row gap-3">
                    @if($product->whatsapp)
                    <a
                        href="https://wa.me/{{ $product->whatsapp }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex-1 flex items-center justify-center gap-2 px-6 py-4 bg-green-500 hover:bg-green-600 active:scale-95 text-white text-sm font-bold rounded-2xl transition-all duration-200 shadow-lg shadow-green-200"
                    >
                        <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                        </svg>
                        Hubungi via WhatsApp
                    </a>
                    @else
                    <div class="flex-1 flex items-center justify-center gap-2 px-6 py-4 bg-gray-100 text-gray-400 text-sm font-medium rounded-2xl cursor-not-allowed">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        Kontak Tidak Tersedia
                    </div>
                    @endif

                    <a
                        href="{{ route('umkm') }}"
                        class="flex items-center justify-center gap-2 px-6 py-4 border-2 border-gray-200 hover:border-primary hover:text-primary text-gray-600 text-sm font-bold rounded-2xl transition-all duration-200"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Kembali ke Daftar
                    </a>
                </div>

                {{-- Info Card --}}
                <div class="bg-blue-50 rounded-2xl p-5 flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-800 mb-0.5">Produk Lokal Desa Sudimoro</p>
                        <p class="text-xs text-gray-500 leading-relaxed">Produk ini dihasilkan oleh pelaku UMKM warga Desa Sudimoro, Boyolali. Dukung produk lokal kita bersama.</p>
                    </div>
                </div>

            </div>{{-- / RIGHT --}}
        </div>
    </div>
</section>

@endsection
