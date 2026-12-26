<div x-data="{
    lightboxOpen: false,
    lightboxImages: [],
    lightboxIndex: 0,
    lightboxTitle: '',
    openLightbox(images, title, index = 0) {
        if (!images || images.length === 0) return;
        this.lightboxImages = images;
        this.lightboxTitle = title;
        this.lightboxIndex = index;
        this.lightboxOpen = true;
        document.body.classList.add('overflow-hidden');
    },
    closeLightbox() {
        this.lightboxOpen = false;
        document.body.classList.remove('overflow-hidden');
    },
    nextImage() {
        if (this.lightboxImages.length > 1) {
            this.lightboxIndex = (this.lightboxIndex + 1) % this.lightboxImages.length;
        }
    },
    prevImage() {
        if (this.lightboxImages.length > 1) {
            this.lightboxIndex = (this.lightboxIndex - 1 + this.lightboxImages.length) % this.lightboxImages.length;
        }
    }
}" 
@keydown.escape.window="closeLightbox()"
@keydown.arrow-right.window="lightboxOpen && nextImage()"
@keydown.arrow-left.window="lightboxOpen && prevImage()">

    <!-- Bar Pencarian & Filter Kategori Satuan -->
    <div class="mb-8 space-y-4">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-4 rounded-sm border border-slate-200 shadow-xs">
            <!-- Input Pencarian -->
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text"
                       wire:model.live.debounce.300ms="search"
                       placeholder="Cari layanan percetakan (spanduk, banner, brosur, stiker...)"
                       class="w-full pl-10 pr-10 py-2.5 bg-slate-50 border border-slate-300 rounded-sm text-sm text-slate-800 placeholder-slate-400 font-medium focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                @if(!empty($search))
                    <button type="button"
                            wire:click="$set('search', '')"
                            class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 transition-colors text-xs font-semibold"
                            title="Hapus pencarian">
                        ✕
                    </button>
                @endif
            </div>

            <!-- Tombol Filter Kategori Satuan Horizontal -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 md:pb-0 scrollbar-none">
                <button type="button"
                        wire:click="setFilter('semua')"
                        class="px-3.5 py-2 text-xs font-bold rounded-sm border transition-colors whitespace-nowrap {{ $filterSatuan === 'semua' ? 'bg-cyan-600 text-white border-cyan-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50 hover:border-slate-300' }}">
                    Semua
                </button>
                <button type="button"
                        wire:click="setFilter('m2')"
                        class="px-3.5 py-2 text-xs font-bold rounded-sm border transition-colors whitespace-nowrap {{ $filterSatuan === 'm2' ? 'bg-cyan-600 text-white border-cyan-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50 hover:border-slate-300' }}">
                    Meteran (m2)
                </button>
                <button type="button"
                        wire:click="setFilter('pcs')"
                        class="px-3.5 py-2 text-xs font-bold rounded-sm border transition-colors whitespace-nowrap {{ $filterSatuan === 'pcs' ? 'bg-cyan-600 text-white border-cyan-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50 hover:border-slate-300' }}">
                    Satuan (pcs)
                </button>
                <button type="button"
                        wire:click="setFilter('rim')"
                        class="px-3.5 py-2 text-xs font-bold rounded-sm border transition-colors whitespace-nowrap {{ $filterSatuan === 'rim' ? 'bg-cyan-600 text-white border-cyan-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50 hover:border-slate-300' }}">
                    Rim
                </button>
                <button type="button"
                        wire:click="setFilter('box')"
                        class="px-3.5 py-2 text-xs font-bold rounded-sm border transition-colors whitespace-nowrap {{ $filterSatuan === 'box' ? 'bg-cyan-600 text-white border-cyan-600 shadow-xs' : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-50 hover:border-slate-300' }}">
                    Box
                </button>
            </div>
        </div>

        <!-- Indikator Hasil Pencarian & Filter Aktif -->
        @if(!empty($search) || $filterSatuan !== 'semua')
            <div class="flex items-center justify-between text-xs text-slate-600 px-1">
                <span>
                    Menampilkan <strong>{{ $produk->count() }}</strong> produk
                    @if(!empty($search)) untuk kata kunci "<strong>{{ $search }}</strong>" @endif
                    @if($filterSatuan !== 'semua') pada kategori <strong>{{ strtoupper($filterSatuan) }}</strong> @endif
                </span>
                <button type="button"
                        wire:click="setFilter('semua'); $set('search', '')"
                        class="text-cyan-600 hover:text-cyan-700 font-bold hover:underline">
                    Reset Filter
                </button>
            </div>
        @endif
    </div>

    <!-- Grid Kartu Produk Percetakan (Aspek Rasio 1:1 Square) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($produk as $item)
            @php
                $itemImages = $item->all_images;
                $imageUrlList = array_map(function($path) {
                    return asset('storage/' . $path);
                }, $itemImages);
                $imagesJson = json_encode($imageUrlList);
                $firstImage = !empty($imageUrlList) ? $imageUrlList[0] : '';
            @endphp

            <div x-data="{
                    activeImg: '{{ $firstImage }}',
                    activeIndex: 0,
                    images: {{ $imagesJson }},
                    title: '{{ addslashes($item->nama_produk) }}'
                 }" 
                 class="rounded-sm border border-gray-200 bg-white overflow-hidden shadow-xs flex flex-col justify-between hover:border-cyan-500 transition-all group">
                
                <div>
                    <!-- Container Gambar Produk 1:1 Aspect Square -->
                    <div class="w-full aspect-square bg-slate-100 overflow-hidden relative border-b border-slate-100 flex items-center justify-center">
                        <template x-if="activeImg">
                            <div class="w-full h-full relative cursor-pointer group/img" 
                                 @click="openLightbox(images, title, activeIndex)"
                                 title="Klik untuk memperbesar foto (Lightbox)">
                                <img :src="activeImg" :alt="title" class="w-full h-full object-cover group-hover/img:scale-105 transition-transform duration-300">
                                
                                <!-- Hover Zoom Overlay -->
                                <div class="absolute inset-0 bg-slate-950/25 opacity-0 group-hover/img:opacity-100 transition-opacity flex items-center justify-center">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-900/85 text-white text-[11px] font-semibold rounded-xs shadow-xs">
                                        <svg class="w-3.5 h-3.5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                                        </svg>
                                        Perbesar Foto
                                    </span>
                                </div>
                            </div>
                        </template>

                        <template x-if="!activeImg">
                            <div class="flex flex-col items-center justify-center text-slate-400 p-4 text-center">
                                <svg class="w-12 h-12 mb-1.5 opacity-50 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-[11px] font-medium tracking-tight">Media Perkasa Printing</span>
                            </div>
                        </template>

                        <!-- Badge Satuan di Pojok Kanan Atas -->
                        <span class="absolute top-2.5 right-2.5 px-2 py-0.5 bg-slate-900/80 text-white text-[10px] font-mono font-bold uppercase rounded-xs z-10 pointer-events-none">
                            / {{ $item->satuan }}
                        </span>

                        <!-- Badge Indikator Jumlah Foto jika > 1 di Pojok Kiri Atas -->
                        @if(count($itemImages) > 1)
                            <span class="absolute top-2.5 left-2.5 px-2 py-0.5 bg-cyan-700/90 text-white text-[10px] font-bold rounded-xs z-10 pointer-events-none flex items-center gap-1 shadow-xs">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ count($itemImages) }} Foto
                            </span>
                        @endif
                    </div>

                    <!-- Strip Thumbnail Interaktif (Jika memiliki lebih dari 1 foto) -->
                    @if(count($itemImages) > 1)
                        <div class="px-3 py-2 flex items-center gap-1.5 overflow-x-auto bg-slate-50 border-b border-slate-100 scrollbar-none">
                            @foreach($imageUrlList as $idx => $url)
                                <button type="button" 
                                        @click="activeImg = '{{ $url }}'; activeIndex = {{ $idx }}" 
                                        :class="activeIndex === {{ $idx }} ? 'ring-2 ring-cyan-500 border-transparent' : 'border-slate-200 opacity-70 hover:opacity-100'" 
                                        class="w-8 h-8 rounded-xs border overflow-hidden shrink-0 transition-all cursor-pointer bg-white">
                                    <img src="{{ $url }}" alt="Thumb {{ $idx + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Detail Produk & Tombol Pesan -->
                <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm tracking-tight leading-snug line-clamp-2">
                            {{ $item->nama_produk }}
                        </h3>
                        @if($item->deskripsi)
                            <p class="text-xs text-slate-500 line-clamp-2 mt-1.5 leading-relaxed">
                                {{ $item->deskripsi }}
                            </p>
                        @endif
                    </div>

                    <div class="pt-2">
                        <div class="border-t border-slate-100 pt-2 mb-3">
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Harga Dasar:</span>
                            <p class="font-sans font-extrabold tracking-tight text-cyan-600 text-base">
                                Rp {{ number_format($item->harga, 0, ',', '.') }} <span class="text-xs font-medium text-slate-500">/ {{ $item->satuan }}</span>
                            </p>
                        </div>

                        <a href="{{ route('mulai-pesan', ['product_id' => $item->id]) }}" class="block w-full py-2 text-center text-xs font-bold text-white bg-cyan-600 hover:bg-cyan-700 rounded-sm transition-colors shadow-xs">
                            Pesan Produk Ini &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <!-- Empty State -->
            <div class="col-span-full py-16 text-center bg-white border border-dashed border-slate-300 rounded-sm p-8">
                <svg class="w-12 h-12 text-slate-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                </svg>
                <p class="text-sm font-semibold text-slate-700">Produk tidak ditemukan untuk kata kunci atau filter ini.</p>
                <p class="text-xs text-slate-400 mt-1">Coba gunakan kata kunci lain atau pilih kategori satuan Semua.</p>
                <div class="mt-4">
                    <button type="button"
                            wire:click="setFilter('semua'); $set('search', '')"
                            class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold rounded-sm transition-colors">
                        Reset Filter & Pencarian
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Modal Lightbox Pratinjau Foto Penuh (Flat Corporate, Zero AI Slop, No Backdrop Blur) -->
    <div x-show="lightboxOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto" 
         role="dialog" 
         aria-modal="true">
        <!-- Solid dark backdrop -->
        <div class="fixed inset-0 bg-slate-950/85 transition-opacity" @click="closeLightbox()"></div>
        
        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div class="relative transform overflow-hidden rounded-sm bg-white text-left shadow-2xl border border-slate-300 transition-all sm:my-8 max-w-4xl w-full" 
                 @click.away="closeLightbox()">
                <!-- Header Lightbox -->
                <div class="flex items-center justify-between px-5 py-3.5 bg-slate-50 border-b border-slate-200">
                    <div class="flex items-center gap-2 truncate pr-4">
                        <span class="w-2.5 h-2.5 rounded-full bg-cyan-600 shrink-0"></span>
                        <h4 class="text-sm font-bold text-slate-900 truncate" x-text="lightboxTitle"></h4>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span x-show="lightboxImages.length > 1" class="text-xs font-mono font-bold text-slate-500 bg-slate-200 px-2 py-0.5 rounded-xs" x-text="`Foto ${lightboxIndex + 1} dari ${lightboxImages.length}`"></span>
                        <button type="button" @click="closeLightbox()" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-sm transition-colors cursor-pointer" title="Tutup Pratinjau (ESC)">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Area Tampilan Foto Full Resolution dengan Tombol Navigasi Prev/Next -->
                <div class="relative bg-slate-950 p-4 sm:p-6 flex items-center justify-center min-h-[350px] max-h-[75vh] select-none">
                    <!-- Tombol Prev -->
                    <button type="button" 
                            x-show="lightboxImages.length > 1" 
                            @click="prevImage()" 
                            class="absolute left-3 sm:left-4 z-10 p-2.5 rounded-sm bg-slate-900/80 hover:bg-cyan-600 text-white transition-colors cursor-pointer border border-slate-700 shadow-md"
                            title="Foto Sebelumnya (Panah Kiri)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <!-- Foto Resolusi Tinggi -->
                    <template x-if="lightboxImages.length > 0">
                        <img :src="lightboxImages[lightboxIndex]" :alt="lightboxTitle" class="max-w-full max-h-[70vh] object-contain rounded-xs shadow-md">
                    </template>

                    <!-- Tombol Next -->
                    <button type="button" 
                            x-show="lightboxImages.length > 1" 
                            @click="nextImage()" 
                            class="absolute right-3 sm:right-4 z-10 p-2.5 rounded-sm bg-slate-900/80 hover:bg-cyan-600 text-white transition-colors cursor-pointer border border-slate-700 shadow-md"
                            title="Foto Selanjutnya (Panah Kanan)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <!-- Footer Lightbox + Thumbnail Selector Strip jika > 1 Foto -->
                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200">
                    <div x-show="lightboxImages.length > 1" class="flex items-center justify-center gap-2 mb-3 overflow-x-auto pb-1 scrollbar-none">
                        <template x-for="(imgUrl, i) in lightboxImages" :key="i">
                            <button type="button" 
                                    @click="lightboxIndex = i" 
                                    :class="lightboxIndex === i ? 'ring-2 ring-cyan-500 border-transparent' : 'border-slate-300 opacity-60 hover:opacity-100'" 
                                    class="w-11 h-11 rounded-xs border overflow-hidden shrink-0 transition-all cursor-pointer bg-white">
                                <img :src="imgUrl" :alt="`Thumbnail ${i + 1}`" class="w-full h-full object-cover">
                            </button>
                        </template>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-slate-600">CV Media Perkasa Batam &bull; Digital Printing & Advertising</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-[11px] text-slate-400 hidden sm:inline">Navigasi: &larr; &rarr; / ESC</span>
                            <button type="button" @click="closeLightbox()" class="px-4 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 rounded-sm text-slate-700 font-semibold transition-colors cursor-pointer text-xs">
                                Tutup Pratinjau
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
