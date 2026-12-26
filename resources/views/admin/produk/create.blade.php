@extends('layouts.admin')

@section('title', 'Tambah Produk Baru - CV Media Perkasa')
@section('page_title', 'Tambah Produk')
@section('page_subtitle', 'Masukkan spesifikasi produk percetakan baru ke dalam katalog.')

@section('content')
<div class="bg-white rounded-sm border border-gray-200 shadow-xs p-6 sm:p-8">
    <div class="flex items-center justify-between pb-5 mb-8 border-b border-gray-200">
        <div>
            <h3 class="text-base font-bold text-slate-900">Formulir Produk Baru</h3>
            <p class="text-xs text-slate-500 mt-0.5">Lengkapi rincian spesifikasi dan tarif produk di bawah ini.</p>
        </div>
        <a href="{{ route('produk.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-sm transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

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
                           value="{{ old('nama_produk') }}" 
                           placeholder="Contoh: Spanduk Flexi 280gr, Brosur A5 Art Paper" 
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
                                   value="{{ old('harga') ? number_format((int) preg_replace('/[^0-9]/', '', old('harga')), 0, ',', '.') : '' }}" 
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
                                <option value="m2" {{ old('satuan') == 'm2' ? 'selected' : '' }}>m2 (Meter Persegi)</option>
                                <option value="pcs" {{ old('satuan') == 'pcs' ? 'selected' : '' }}>pcs (Satuan Buah)</option>
                                <option value="rim" {{ old('satuan') == 'rim' ? 'selected' : '' }}>rim (500 Lembar)</option>
                                <option value="box" {{ old('satuan') == 'box' ? 'selected' : '' }}>box (Kotak)</option>
                                <option value="lembar" {{ old('satuan') == 'lembar' ? 'selected' : '' }}>lembar</option>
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
                              placeholder="Jelaskan spesifikasi bahan, resolusi cetak, atau ketentuan pesanan..." 
                              class="w-full px-3.5 py-2.5 text-sm bg-white border border-gray-200 rounded-sm focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 outline-none transition-colors text-slate-900 placeholder-slate-400 leading-relaxed">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Kolom Kanan: Area Unggah & Pratinjau Foto Produk -->
            <div class="lg:col-span-1">
                <div class="bg-slate-50 p-5 rounded-sm border border-gray-200 space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="images" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Galeri Foto Produk
                            </label>
                            <span class="text-[10px] font-bold text-cyan-700 bg-cyan-100 px-2 py-0.5 rounded-xs">
                                Maks. 5 Foto
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mb-3 leading-relaxed">
                            Pilih hingga 5 foto (JPG, PNG, WEBP, maks. 4MB/foto). Foto pertama akan menjadi foto utama (rasio 1:1 Square).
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

                    <!-- Wadah Pratinjau Gambar Langsung (Grid Aspect Square 1:1) -->
                    <div id="previewWrapper" class="hidden pt-3 border-t border-gray-200">
                        <div class="flex items-center justify-between mb-2">
                            <span class="inline-flex items-center gap-1.5 px-2 py-0.5 font-bold text-[10px] uppercase tracking-wider bg-cyan-100 text-cyan-800 rounded-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-cyan-600"></span>
                                <span id="previewCountText">0 Foto Terpilih</span>
                            </span>
                            <button type="button" id="btnHapusPreview" class="text-xs text-rose-600 hover:text-rose-700 font-semibold inline-flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                Bersihkan
                            </button>
                        </div>
                        <div id="previewGrid" class="grid grid-cols-3 gap-2.5">
                            <!-- Preview item thumbnails injected by JS -->
                        </div>
                    </div>

                    <div class="pt-2 text-[11px] text-slate-500 flex items-start gap-2">
                        <svg class="w-4 h-4 text-cyan-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Seluruh foto akan ditampilkan dalam rasio 1:1 Square lengkap dengan lightbox modal pratinjau.</span>
                    </div>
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
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Produk
            </button>
        </div>
    </form>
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
        const previewWrapper = document.getElementById('previewWrapper');
        const previewGrid = document.getElementById('previewGrid');
        const previewCountText = document.getElementById('previewCountText');
        const btnHapusPreview = document.getElementById('btnHapusPreview');

        if (imagesInput && previewWrapper && previewGrid) {
            imagesInput.addEventListener('change', function (e) {
                const files = Array.from(e.target.files).slice(0, 5);
                previewGrid.innerHTML = '';

                if (files.length > 0) {
                    previewCountText.textContent = `${files.length} Foto Terpilih`;
                    previewWrapper.classList.remove('hidden');

                    files.forEach((file, index) => {
                        const reader = new FileReader();
                        reader.onload = function (event) {
                            const itemDiv = document.createElement('div');
                            itemDiv.className = 'relative aspect-square rounded-sm overflow-hidden border border-gray-200 bg-white shadow-xs group';
                            itemDiv.innerHTML = `
                                <img src="${event.target.result}" alt="Preview ${index + 1}" class="w-full h-full object-cover">
                                <span class="absolute bottom-1 right-1 px-1.5 py-0.5 bg-slate-900/80 text-white text-[9px] font-bold rounded-xs">
                                    #${index + 1}
                                </span>
                            `;
                            previewGrid.appendChild(itemDiv);
                        };
                        reader.readAsDataURL(file);
                    });
                } else {
                    previewWrapper.classList.add('hidden');
                }
            });

            if (btnHapusPreview) {
                btnHapusPreview.addEventListener('click', function () {
                    imagesInput.value = '';
                    previewGrid.innerHTML = '';
                    previewWrapper.classList.add('hidden');
                });
            }
        }
    });
</script>
@endpush
