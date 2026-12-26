<div class="space-y-4">
    <style>
        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>

    @auth
        @if(auth()->user()->role == 'admin')
            <!-- Indikator Banner Mode Kasir / Transaksi Offline untuk Admin -->
            <div class="p-3.5 rounded-sm bg-slate-900 border-l-4 border-l-cyan-500 border border-slate-800 flex items-start gap-3 shadow-xs">
                <div class="w-7 h-7 rounded-sm bg-cyan-500/10 text-cyan-400 flex items-center justify-center shrink-0 border border-cyan-400/20">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-cyan-400 uppercase tracking-wider">Mode Input Kasir / Transaksi Offline</h4>
                    <p class="text-xs text-slate-300 mt-0.5 leading-relaxed">
                        Anda terhubung sebagai Admin. Pesanan yang dibuat di sini akan dicatat sebagai transaksi toko/kasir dan tidak masuk ke riwayat pribadi.
                    </p>
                </div>
            </div>
        @endif
    @endauth

    @php
        $selId = $selectedProduct?->id ?? '';
        $selHarga = $selectedProduct?->harga ?? 0;
        $selSatuan = $selectedProduct?->satuan ?? '';
        $selNama = $selectedProduct?->nama_produk ?? '';
        $selDeskripsi = $selectedProduct?->deskripsi ?? '';
        $selImages = $selectedProduct ? $selectedProduct->all_images : [];
        $selUrls = array_map(function($path) {
            return asset('storage/' . $path);
        }, $selImages);
        $firstUrl = !empty($selUrls) ? $selUrls[0] : '';
    @endphp

    <!-- Hidden Input Form Data untuk OrderSimulator & Validasi Submit -->
    <input type="hidden" name="produk_id" id="produkSelectLivewire" value="{{ $selId }}">
    <input type="hidden" name="product_id" value="{{ $selId }}">
    <input type="hidden" name="produk" value="{{ $selId }}">
    <input type="hidden" id="selectedProductHarga" value="{{ $selHarga }}">
    <input type="hidden" id="selectedProductSatuan" value="{{ $selSatuan }}">
    <input type="hidden" id="selectedProductNama" value="{{ $selNama }}">
    <input type="hidden" id="selectedProductGambar" value="{{ $firstUrl }}">
    <input type="hidden" id="selectedProductDeskripsi" value="{{ $selDeskripsi }}">

    @if(!$selectedProduct)
        <!-- ========================================================================= -->
        <!-- KONDISI A: BELUM ADA PRODUK TERPILIH / MODE CARI KATALOG                   -->
        <!-- ========================================================================= -->
        <div class="space-y-4">
            <!-- 1. Filter Kategori Satuan di Atas Input Search -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Filter Kategori Satuan:</span>
                    @if($filterSatuan !== 'semua' || !empty($search))
                        <button type="button" 
                                wire:click="$set('search', ''); setFilterSatuan('semua')" 
                                class="text-[11px] font-semibold text-cyan-700 hover:text-cyan-800 transition-colors cursor-pointer">
                            Reset Filter
                        </button>
                    @endif
                </div>
                <div class="flex items-center gap-1.5 overflow-x-auto pb-1 scrollbar-none">
                    @php
                        $filterOptions = [
                            'semua'  => 'Semua',
                            'm2'     => 'Meteran (m2)',
                            'pcs'    => 'Satuan (pcs)',
                            'rim'    => 'Rim',
                            'box'    => 'Box',
                            'lembar' => 'Lembar',
                        ];
                    @endphp
                    @foreach($filterOptions as $key => $label)
                        <button type="button" 
                                wire:click="setFilterSatuan('{{ $key }}')" 
                                class="px-2.5 py-1 text-xs font-semibold rounded-sm transition-colors whitespace-nowrap cursor-pointer {{ $filterSatuan === $key ? 'bg-cyan-600 text-white shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-700 border border-slate-200' }}">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Input Pencarian Produk -->
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </span>
                <input type="text" 
                       id="searchProdukInput"
                       wire:model.live.debounce.250ms="search" 
                       placeholder="Cari produk percetakan (spanduk, banner, stiker, kartu nama...)" 
                       class="w-full pl-10 pr-9 py-2.5 bg-white border border-slate-300 rounded-sm text-sm text-slate-800 placeholder-slate-400 font-medium focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                
                @if(!empty($search))
                    <button type="button" 
                            wire:click="$set('search', '')" 
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 transition-colors text-xs font-semibold"
                            title="Hapus pencarian">
                        ✕
                    </button>
                @endif
            </div>

            <!-- Grid Katalog Produk dalam Kontainer Scrollable (max-h-[500px]) -->
            <div class="max-h-[500px] overflow-y-auto pr-2 custom-scrollbar scrollbar-thin scrollbar-thumb-slate-300">
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-3">
                    @forelse($produkList as $item)
                        @php
                            $itemImages = $item->all_images;
                        @endphp
                        <div wire:click="selectProduct({{ $item->id }})" 
                             class="group bg-white border border-slate-200 hover:border-cyan-500 rounded-sm p-2.5 flex flex-col justify-between cursor-pointer transition-all shadow-xs hover:shadow-sm">
                            <div>
                                <!-- Foto Produk Aspect-Square 1:1 -->
                                <div class="w-full aspect-square bg-slate-50 border border-slate-100 rounded-xs overflow-hidden flex items-center justify-center relative">
                                    @if(!empty($itemImages))
                                        <img src="{{ asset('storage/' . $itemImages[0]) }}" 
                                             alt="{{ $item->nama_produk }}" 
                                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                    @else
                                        <div class="flex flex-col items-center justify-center text-slate-300 p-2 text-center">
                                            <svg class="w-7 h-7 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <span class="text-[9px] text-slate-400">Tanpa Foto</span>
                                        </div>
                                    @endif
                                    <span class="absolute top-1 left-1 px-1.5 py-0.5 bg-slate-900/75 text-white text-[9px] font-mono font-bold rounded-xs">
                                        #PRD-{{ str_pad($item->id, 3, '0', STR_PAD_LEFT) }}
                                    </span>
                                    @if(count($itemImages) > 1)
                                        <span class="absolute bottom-1 right-1 px-1.5 py-0.5 bg-cyan-700/90 text-white text-[9px] font-bold rounded-xs shadow-xs">
                                            {{ count($itemImages) }} Foto
                                        </span>
                                    @endif
                                </div>

                                <!-- Info Produk -->
                                <div class="mt-2 space-y-0.5">
                                    <h4 class="text-xs sm:text-sm font-bold text-slate-900 line-clamp-2 leading-tight group-hover:text-cyan-700 transition-colors">
                                        {{ $item->nama_produk }}
                                    </h4>
                                    <div class="flex items-baseline justify-between pt-0.5">
                                        <span class="font-sans font-extrabold tracking-tight text-cyan-600 text-xs sm:text-sm">
                                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[10px] text-slate-500 font-medium">
                                            / {{ $item->satuan }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi Bawah -->
                            <div class="mt-2.5 pt-1.5 border-t border-slate-100 flex items-center justify-between text-[11px] font-semibold text-cyan-700 group-hover:text-cyan-800">
                                <span>Pilih Produk</span>
                                <span>&rarr;</span>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 md:col-span-3 p-8 text-center bg-slate-50 border border-dashed border-slate-300 rounded-sm">
                            <svg class="w-9 h-9 mx-auto text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p class="text-xs font-bold text-slate-700">Produk tidak ditemukan</p>
                            <p class="text-[11px] text-slate-500 mt-1">Tidak ada produk yang cocok dengan pencarian atau filter satuan.</p>
                            <button type="button" 
                                    wire:click="$set('search', ''); setFilterSatuan('semua')" 
                                    class="mt-2.5 px-3 py-1 bg-white border border-slate-300 hover:bg-slate-100 rounded-sm text-xs font-semibold text-slate-700 transition-colors cursor-pointer">
                                Reset Filter
                            </button>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @else
        <!-- ========================================================================= -->
        <!-- KONDISI B: SETELAH PRODUK TERPILIH / SELECTED PRODUCT SHOWCASE (FOCUS MODE) -->
        <!-- ========================================================================= -->
        <div class="w-full bg-white border border-slate-200 rounded-sm p-4 sm:p-5 shadow-xs space-y-4"
             x-data="{
                activeUrl: '{{ $firstUrl }}',
                activeIndex: 0,
                urls: {{ json_encode($selUrls) }},
                title: '{{ addslashes($selectedProduct->nama_produk) }}',
                lightboxOpen: false,
                openPreview(index = 0) {
                    if (window.openImageGallery && this.urls.length > 0) {
                        window.openImageGallery(this.urls, this.title, index);
                    } else {
                        this.activeIndex = index;
                        this.activeUrl = this.urls[index] || '';
                        this.lightboxOpen = true;
                    }
                }
             }">

            <!-- Header Showcase: Nama Produk, Badge Satuan & Tombol Ganti Produk -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-3 border-b border-slate-200 gap-2">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                    <h3 class="text-base sm:text-lg font-bold text-slate-900 leading-tight truncate">
                        {{ $selectedProduct->nama_produk }}
                    </h3>
                    <span class="text-[11px] font-semibold text-cyan-800 bg-cyan-100 px-2 py-0.5 rounded-xs shrink-0 uppercase">
                        {{ $selectedProduct->satuan }}
                    </span>
                    <span class="text-[11px] font-mono text-slate-400 shrink-0 hidden sm:inline">
                        #PRD-{{ str_pad($selectedProduct->id, 3, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
                
                <!-- Tombol ← Ganti / Pilih Produk Lain -->
                <button type="button" 
                        wire:click="clearProduct" 
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 hover:bg-slate-100 border border-slate-300 rounded-sm text-xs font-semibold text-slate-700 hover:text-slate-900 transition-colors shadow-2xs cursor-pointer shrink-0 self-start sm:self-auto"
                        title="Kembali ke katalog produk untuk memilih produk lain">
                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>&larr; Ganti / Pilih Produk Lain</span>
                </button>
            </div>

            <!-- Grid 2 Kolom Showcase: Visual Produk (Kiri) & Informasi Lengkap (Kanan) -->
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-5 items-start">
                
                <!-- Kolom Kiri Showcase: Gambar Utama 1:1 & Galeri Thumbnail -->
                <div class="sm:col-span-5 space-y-2.5">
                    <!-- Gambar Utama 1:1 Besar (Click-to-Lightbox) -->
                    <div class="w-full aspect-square bg-slate-50 border border-slate-200 rounded-sm overflow-hidden flex items-center justify-center relative group cursor-pointer shadow-xs"
                         @click="openPreview(activeIndex)"
                         title="Klik untuk membuka Lightbox pratinjau foto resolusi penuh">
                        <template x-if="activeUrl">
                            <div class="w-full h-full relative">
                                <img :src="activeUrl" 
                                     :alt="title" 
                                     class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                                
                                <!-- Badge Hover Zoom -->
                                <div class="absolute bottom-2 right-2 px-2 py-1 bg-slate-900/80 text-white text-[10px] font-semibold rounded-xs flex items-center gap-1 pointer-events-none shadow-xs">
                                    <svg class="w-3 h-3 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                                    </svg>
                                    <span>Perbesar</span>
                                </div>
                            </div>
                        </template>

                        <template x-if="!activeUrl">
                            <div class="flex flex-col items-center justify-center text-slate-300 text-center p-4">
                                <svg class="w-10 h-10 mb-1 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs text-slate-400">Belum ada foto</span>
                            </div>
                        </template>
                    </div>

                    <!-- Deretan Thumbnail Kecil jika Terdapat > 1 Foto Galeri -->
                    @if(count($selUrls) > 1)
                        <div class="flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
                            @foreach($selUrls as $i => $u)
                                <button type="button" 
                                        @click="activeUrl = '{{ $u }}'; activeIndex = {{ $i }}" 
                                        :class="activeIndex === {{ $i }} ? 'ring-2 ring-cyan-600 border-cyan-600' : 'border-slate-200 opacity-70 hover:opacity-100'" 
                                        class="w-12 h-12 aspect-square rounded-xs border overflow-hidden shrink-0 transition-all cursor-pointer bg-white shadow-2xs">
                                    <img src="{{ $u }}" alt="Thumbnail {{ $i + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Kolom Kanan Showcase: Rincian Tarif, Kategori & Deskripsi Lengkap -->
                <div class="sm:col-span-7 space-y-3">
                    <!-- Tarif Harga & Satuan -->
                    <div>
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block">Tarif Percetakan:</span>
                        <div class="flex items-baseline gap-1.5 mt-0.5">
                            <span class="font-sans font-extrabold tracking-tight text-cyan-600 text-2xl">
                                Rp {{ number_format($selectedProduct->harga, 0, ',', '.') }}
                            </span>
                            <span class="text-xs font-bold text-slate-600 bg-slate-100 border border-slate-200 px-2 py-0.5 rounded-xs uppercase">
                                / {{ $selectedProduct->satuan }}
                            </span>
                        </div>
                    </div>

                    <!-- Badge Kategori / Satuan Hitungan -->
                    <div>
                        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Skema Hitungan:</span>
                        @php
                            $satuan = strtolower($selectedProduct->satuan ?? 'pcs');
                            $isMeteran = in_array($satuan, ['m2', 'meter']);
                        @endphp
                        @if($isMeteran)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-cyan-50 border border-cyan-200 rounded-xs text-xs font-semibold text-cyan-800">
                                <svg class="w-3.5 h-3.5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                                </svg>
                                Hitungan Luas Meter Persegi (Panjang &times; Lebar)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-100 border border-slate-200 rounded-xs text-xs font-semibold text-slate-700">
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                Hitungan Kuantitas Satuan (Per {{ ucfirst($selectedProduct->satuan) }})
                            </span>
                        @endif
                    </div>

                    <!-- Deskripsi Lengkap Produk -->
                    <div>
                        <span class="text-[11px] font-bold text-slate-700 uppercase tracking-wider block mb-1">Deskripsi Spesifikasi:</span>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium bg-slate-50 p-3 rounded-sm border border-slate-200">
                            {{ $selectedProduct->deskripsi ?: 'Bahan cetak berkualitas tinggi & pengerjaan presisi workshop CV Media Perkasa Batam.' }}
                        </p>
                    </div>

                    <!-- Micro-badge Workshop & Produksi Cepat -->
                    <div class="flex items-center gap-2 text-xs text-emerald-700 pt-0.5 font-medium">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Siap diproduksi langsung dengan mesin digital printing Media Perkasa.</span>
                    </div>
                </div>
            </div>

            <!-- Lightbox Fallback Modal Berlatar Gelap (bg-black/80) -->
            <template x-if="lightboxOpen">
                <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4" 
                     @keydown.escape.window="lightboxOpen = false">
                    <!-- Solid Dark Backdrop bg-black/80 -->
                    <div class="fixed inset-0 bg-black/80 transition-opacity" @click="lightboxOpen = false"></div>
                    
                    <div class="relative bg-white rounded-sm border border-slate-300 shadow-2xl max-w-3xl w-full overflow-hidden z-10">
                        <div class="flex items-center justify-between px-4 py-3 bg-slate-50 border-b border-slate-200">
                            <h4 class="text-sm font-bold text-slate-900 truncate" x-text="title"></h4>
                            <button type="button" @click="lightboxOpen = false" class="text-slate-400 hover:text-slate-700 p-1 cursor-pointer">
                                ✕
                            </button>
                        </div>
                        <div class="bg-slate-950 p-4 flex items-center justify-center max-h-[70vh]">
                            <img :src="activeUrl" :alt="title" class="max-h-[65vh] max-w-full object-contain">
                        </div>
                    </div>
                </div>
            </template>
        </div>
    @endif
</div>
