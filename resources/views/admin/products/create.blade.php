@extends('admin.layouts.sidebar')

@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk')
@section('page_subtitle', 'Data produk UMKM baru')

@section('admin_content')

<div class="max-w-3xl">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <h2 class="text-lg font-bold text-gray-900">Form Tambah Produk</h2>
        </div>

        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf

            {{-- Name --}}
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Nama Produk <span class="text-red-500">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                       placeholder="Contoh: Keripik Singkong Original">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Category --}}
            <div>
                <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">Kategori</label>
                <input type="text" id="category" name="category" value="{{ old('category') }}"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                       placeholder="Contoh: Makanan Ringan, Minuman, Kerajinan, dll">
                @error('category') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Description --}}
            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi <span class="text-red-500">*</span></label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm resize-none"
                          placeholder="Deskripsi singkat tentang produk">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Owner --}}
            <div>
                <label for="owner" class="block text-sm font-semibold text-gray-700 mb-2">Nama Pemilik / UMKM</label>
                <input type="text" id="owner" name="owner" value="{{ old('owner') }}"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                       placeholder="Contoh: UMKM Sari Rasa">
                @error('owner') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Address --}}
            <div>
                <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Alamat UMKM</label>
                <textarea id="address" name="address" rows="3"
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm resize-none"
                          placeholder="Alamat lengkap lokasi usaha">{{ old('address') }}</textarea>
                @error('address') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- WhatsApp --}}
            <div>
                <label for="whatsapp" class="block text-sm font-semibold text-gray-700 mb-2">Nomor WhatsApp</label>
                <div class="flex items-center">
                    <span class="px-4 py-3 bg-gray-50 border border-r-0 border-gray-200 rounded-l-xl text-gray-500 text-sm font-medium">+62</span>
                    <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                           class="flex-1 px-4 py-3 border border-gray-200 rounded-r-xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                           placeholder="6281234567890 (tanpa +)">
                </div>
                <p class="text-gray-400 text-xs mt-1">Format: 628xxxxxxxxxx (tanpa tanda + atau spasi)</p>
                @error('whatsapp') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Phone (same format as WA) --}}
            <div>
                <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon (opsional)</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm"
                       placeholder="Nomor telepon alternatif">
                @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Main Image --}}
            @include('admin.partials.image-upload', ['name' => 'image', 'label' => 'Foto Utama Produk'])

            {{-- Gallery Images --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Galeri Foto
                    <span class="ml-2 text-xs font-normal text-gray-400">(Variasi produk, proses produksi, dll)</span>
                </label>
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-5 text-center hover:border-primary transition-colors duration-200">
                    <input type="file" id="gallery" name="gallery[]" multiple accept="image/*"
                           class="hidden" onchange="previewGallery(event)">
                    <label for="gallery" class="cursor-pointer">
                        <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-sm font-semibold text-gray-700">Pilih beberapa foto</p>
                        <p class="text-xs text-gray-400 mt-1">JPG, PNG, WEBP — Maks. 4MB per foto</p>
                    </label>
                </div>
                <div id="gallery-preview" class="grid grid-cols-4 gap-3 mt-4 hidden"></div>
                @error('gallery.*') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            {{-- Google Maps Embed --}}
            <div>
                <label for="map" class="block text-sm font-semibold text-gray-700 mb-2">
                    Google Maps Embed URL
                    <span class="ml-2 text-xs font-normal text-gray-400">(opsional)</span>
                </label>
                <textarea id="map" name="map" rows="3"
                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all duration-200 text-sm font-mono resize-none"
                          placeholder="https://www.google.com/maps/embed?pb=...">{{ old('map') }}</textarea>
                <p class="text-gray-400 text-xs mt-1">Buka Google Maps → Bagikan → Sematkan peta → Salin URL src dari iframe</p>
                @error('map') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-4 pt-2">
                <button type="submit"
                        class="px-8 py-3 bg-primary text-white font-bold rounded-xl hover:bg-primary-dark hover:shadow-lg transition-all duration-200">
                    Simpan Produk
                </button>
                <a href="{{ route('admin.products.index') }}"
                   class="px-8 py-3 border border-gray-200 text-gray-600 font-semibold rounded-xl hover:bg-gray-50 transition-all duration-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function previewGallery(event) {
    const files = event.target.files;
    const preview = document.getElementById('gallery-preview');
    preview.innerHTML = '';
    if (files.length === 0) { preview.classList.add('hidden'); return; }
    preview.classList.remove('hidden');
    Array.from(files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const div = document.createElement('div');
            div.className = 'relative rounded-xl overflow-hidden aspect-square bg-gray-100';
            div.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
            preview.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}
</script>
@endpush

@endsection
