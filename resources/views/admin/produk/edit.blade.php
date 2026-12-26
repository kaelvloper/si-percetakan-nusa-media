@extends('layouts.admin')

@section('title', 'Edit Produk - CV Media Perkasa')
@section('page_title', 'Edit Produk')
@section('page_subtitle', 'Perbarui rincian tarif atau spesifikasi produk katalog.')

@section('content')
@php
    $targetProduct = $product ?? $produk ?? null;
    $existingImages = $targetProduct ? $targetProduct->images : collect();
    $slotTersisa = max(0, 5 - $existingImages->count());
@endphp

<div class="bg-white rounded-sm border border-gray-200 shadow-xs p-6 sm:p-8">
    <div class="flex items-center justify-between pb-5 mb-8 border-b border-gray-200">
        <div>
            <h3 class="text-base font-bold text-slate-900">Perbarui Data Produk</h3>
            <p class="text-xs text-slate-500 mt-0.5">ID Produk: #PRD-{{ str_pad($targetProduct->id ?? 1, 3, '0', STR_PAD_LEFT) }}</p>
        </div>
        <a href="{{ route('produk.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-sm bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <form id="productEditForm" action="{{ route('produk.update', $targetProduct->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Grid 2 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Kolom Kiri: Input Data Produk -->
            <div class="lg:col-span-2">
                <!-- Nama Produk -->
                <div class="mb-6">
                    <label for="nama_produk" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">
                        Nama Produk <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" 
                           id="nama_produk" 
                           name="nama_produk" 
                           value="{{ old('nama_produk', $targetProduct->nama_produk ?? '') }}" 
                           required 
                           class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-200 rounded-sm focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition-colors text-slate-900 placeholder-slate-400">
                    @error('nama_produk')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Baris Harga & Satuan Hitung -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-6">
                    <!-- Harga Satuan -->
                    <div>
                        <label for="harga" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">
                            Harga Satuan <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex rounded-sm border border-gray-200 overflow-hidden focus-within:border-cyan-500 focus-within:ring-1 focus-within:ring-cyan-500 bg-white transition-colors">
                            <span class="inline-flex items-center px-3.5 bg-slate-100 text-slate-600 font-semibold text-sm border-r border-gray-200 select-none">
                                Rp
                            </span>
                            <input type="text" 
                                   inputmode="numeric"
                                   id="harga" 
                                   name="harga" 
                                   value="{{ old('harga') ? number_format((int) preg_replace('/[^0-9]/', '', old('harga')), 0, ',', '.') : (isset($targetProduct) && $targetProduct->harga ? number_format($targetProduct->harga, 0, ',', '.') : '') }}" 
                                   class="w-full px-3.5 py-2.5 text-sm outline-none border-0 bg-transparent font-sans font-extrabold tracking-tight text-slate-900 placeholder-slate-400 focus:ring-0 focus:outline-none" 
                                   placeholder="0" 
                                   required>
                        </div>
                        @error('harga')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Satuan Hitung -->
                    <div>
                        <label for="satuan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">
                            Satuan Hitung <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <select id="satuan" 
                                    name="satuan" 
                                    class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-200 rounded-sm focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none appearance-none pr-10 text-slate-900 cursor-pointer transition-colors" 
                                    required>
                                <option value="m2" {{ old('satuan', $targetProduct->satuan ?? '') == 'm2' ? 'selected' : '' }}>m2 (Meter Persegi)</option>
                                <option value="pcs" {{ old('satuan', $targetProduct->satuan ?? '') == 'pcs' ? 'selected' : '' }}>pcs (Satuan Buah)</option>
                                <option value="rim" {{ old('satuan', $targetProduct->satuan ?? '') == 'rim' ? 'selected' : '' }}>rim (500 Lembar)</option>
                                <option value="box" {{ old('satuan', $targetProduct->satuan ?? '') == 'box' ? 'selected' : '' }}>box (Kotak)</option>
                                <option value="lembar" {{ old('satuan', $targetProduct->satuan ?? '') == 'lembar' ? 'selected' : '' }}>lembar</option>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-slate-500">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                        @error('satuan')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Deskripsi Produk -->
                <div class="mb-2">
                    <label for="deskripsi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2.5">
                        Deskripsi / Catatan Produk <span class="text-slate-400 font-normal lowercase">(opsional)</span>
                    </label>
                    <textarea id="deskripsi" 
                              name="deskripsi" 
                              rows="5" 
                              placeholder="Jelaskan detail spesifikasi bahan, waktu pengerjaan, atau ketentuan minimum order..." 
                              class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-200 rounded-sm focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition-colors text-slate-900 placeholder-slate-400 leading-relaxed">{{ old('deskripsi', $targetProduct->deskripsi ?? '') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Kolom Kanan: Pengelolaan Foto Produk (Rasio 1:1, Max 5 Foto) -->
            <div class="lg:col-span-1">
                <div class="bg-slate-50 p-5 rounded-sm border border-gray-200 space-y-5">
                    
                    <!-- Foto Yang Sedang Tersimpan -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Galeri Foto Tersimpan
                            </label>
                            <span class="text-[10px] font-bold text-slate-600 bg-slate-200 px-2 py-0.5 rounded-xs">
                                {{ $existingImages->count() }} / 5 Foto
                            </span>
                        </div>

                        @if($existingImages->count() > 0)
                            <div class="grid grid-cols-2 gap-2.5 mb-3">
                                @foreach($existingImages as $img)
                                    <div class="relative aspect-square rounded-sm overflow-hidden border border-gray-200 bg-white shadow-xs group">
                                        <img src="{{ asset('storage/' . $img->image_path) }}" alt="Foto Produk" class="w-full h-full object-cover">
                                        
                                        @if($img->is_primary)
                                            <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 bg-cyan-600 text-white text-[9px] font-bold rounded-xs shadow-xs">
                                                Foto Utama
                                            </span>
                                        @endif

                                        <!-- Tombol Hapus Foto Per Item -->
                                        <div class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-2">
                                            <button type="submit" 
                                                    form="delete-image-form-{{ $img->id }}" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus foto ini?')"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-rose-600 hover:bg-rose-700 text-white text-[11px] font-bold rounded-sm shadow-xs transition-colors cursor-pointer"
                                                    title="Hapus foto ini">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 bg-white border border-dashed border-slate-300 rounded-sm text-center mb-3">
                                <svg class="w-8 h-8 mx-auto text-slate-300 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-xs text-slate-400">Belum ada foto tersimpan untuk produk ini.</span>
                            </div>
                        @endif
                    </div>

                    <!-- Input Tambah Foto Baru -->
                    @if($slotTersisa > 0)
                        <div class="pt-3 border-t border-gray-200">
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="images" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                    Tambah Foto Baru
                                </label>
                                <span class="text-[10px] font-bold text-cyan-700 bg-cyan-100 px-2 py-0.5 rounded-xs">
                                    Sisa Slot: {{ $slotTersisa }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 mb-3 leading-relaxed">
                                Format JPG, PNG, WEBP (maks. 4MB/foto). Rasio 1:1 Square.
                            </p>

                            <input type="file" 
                                   id="images" 
                                   name="images[]" 
                                   multiple
                                   accept="image/jpeg,image/png,image/jpg,image/webp" 
                                   class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-sm file:border-0 file:text-xs file:font-semibold file:bg-cyan-600 file:text-white hover:file:bg-cyan-700 cursor-pointer border border-gray-200 rounded-sm bg-white p-2 focus:outline-none focus:border-cyan-500">
                            
                            @error('images')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                            @error('images.*')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Wadah Pratinjau Foto Baru Sebelum Disimpan -->
                        <div id="newPreviewWrapper" class="hidden pt-2">
                            <div class="flex items-center justify-between mb-2">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 font-bold text-[10px] uppercase tracking-wider bg-cyan-100 text-cyan-800 rounded-xs">
                                    <span class="w-1.5 h-1.5 rounded-full bg-cyan-600"></span>
                                    <span id="newPreviewCountText">0 Foto Baru Terpilih</span>
                                </span>
                                <button type="button" id="btnHapusNewPreview" class="text-xs text-rose-600 hover:text-rose-700 font-semibold inline-flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    Batal
                                </button>
                            </div>
                            <div id="newPreviewGrid" class="grid grid-cols-2 gap-2.5">
                                <!-- Previews injected by JS -->
                            </div>
                        </div>
                    @else
                        <div class="p-3.5 rounded-sm bg-amber-50 border border-amber-200 text-amber-800 text-xs leading-relaxed">
                            <p class="font-bold">Batas Maksimal Tercapai (5 Foto)</p>
                            <p class="mt-0.5 text-amber-700">Hapus salah satu foto di atas terlebih dahulu jika ingin mengunggah foto produk pengganti.</p>
                        </div>
                    @endif

                </div>
            </div>
        </div>

        <!-- Tombol Aksi di Bawah -->
        <div class="pt-6 mt-8 border-t border-gray-200 flex items-center justify-end gap-3">
            <a href="{{ route('produk.index') }}" class="px-5 py-2.5 text-sm font-semibold text-slate-700 bg-white border border-gray-300 hover:bg-slate-50 rounded-sm transition-colors">
                Batal
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 text-sm font-semibold text-white bg-cyan-600 hover:bg-cyan-700 rounded-sm transition-colors shadow-xs">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                Perbarui Produk
            </button>
        </div>
    </form>

    <!-- Hidden Individual Forms for Image Deletions (Avoids nested form HTML validation issues) -->
    @foreach($existingImages as $img)
        <form id="delete-image-form-{{ $img->id }}" 
              action="{{ route('admin.produk.image.destroy', $img->id) }}" 
              method="POST" 
              class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Auto-Format Ribuan Rupiah (Pemisah Titik)
        const hargaInput = document.getElementById('harga');
        if (hargaInput) {
            function formatRupiahNumber(val) {
                let digits = String(val).replace(/[^0-9]/g, '');
                if (!digits) return '';
                return new Intl.NumberFormat('id-ID').format(digits);
            }

            hargaInput.addEventListener('input', function() {
                this.value = formatRupiahNumber(this.value);
            });

            hargaInput.addEventListener('blur', function() {
                this.value = formatRupiahNumber(this.value);
            });

            const productForm = hargaInput.closest('form');
            if (productForm) {
                productForm.addEventListener('submit', function() {
                    // Bersihkan pemisah titik sebelum dikirim ke backend Laravel
                    hargaInput.value = hargaInput.value.replace(/\./g, '').replace(/[^0-9]/g, '');
                });
            }
        }

        const imagesInput = document.getElementById('images');
        const newPreviewWrapper = document.getElementById('newPreviewWrapper');
        const newPreviewGrid = document.getElementById('newPreviewGrid');
        const newPreviewCountText = document.getElementById('newPreviewCountText');
        const btnHapusNewPreview = document.getElementById('btnHapusNewPreview');
        const maxSlots = {{ $slotTersisa }};

        if (imagesInput && newPreviewWrapper && newPreviewGrid) {
            imagesInput.addEventListener('change', function (e) {
                const files = Array.from(e.target.files).slice(0, maxSlots);
                newPreviewGrid.innerHTML = '';

                if (files.length > 0) {
                    newPreviewCountText.textContent = `${files.length} Foto Baru Terpilih`;
                    newPreviewWrapper.classList.remove('hidden');

                    files.forEach((file, index) => {
                        const reader = new FileReader();
                        reader.onload = function (event) {
                            const itemDiv = document.createElement('div');
                            itemDiv.className = 'relative aspect-square rounded-sm overflow-hidden border border-cyan-400 bg-white shadow-xs group';
                            itemDiv.innerHTML = `
                                <img src="${event.target.result}" alt="Preview Foto Baru ${index + 1}" class="w-full h-full object-cover">
                                <span class="absolute bottom-1 right-1 px-1.5 py-0.5 bg-cyan-700 text-white text-[9px] font-bold rounded-xs">
                                    Baru #${index + 1}
                                </span>
                            `;
                            newPreviewGrid.appendChild(itemDiv);
                        };
                        reader.readAsDataURL(file);
                    });
                } else {
                    newPreviewWrapper.classList.add('hidden');
                }
            });

            if (btnHapusNewPreview) {
                btnHapusNewPreview.addEventListener('click', function () {
                    imagesInput.value = '';
                    newPreviewGrid.innerHTML = '';
                    newPreviewWrapper.classList.add('hidden');
                });
            }
        }
    });
</script>
@endpush
