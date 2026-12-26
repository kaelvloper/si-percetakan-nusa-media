@php
    $targetProduct = $product ?? $produk ?? null;
@endphp

<!-- Grid 2 Kolom Form Produk -->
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
            <!-- Harga Satuan dengan Auto-Format Ribuan -->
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
</div>
