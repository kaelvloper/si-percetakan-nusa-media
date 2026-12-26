@extends('layouts.admin')

@section('title', 'Manajemen Produk - CV Media Perkasa')
@section('page_title', 'Manajemen Produk')
@section('page_subtitle', 'Kelola daftar katalog dan tarif percetakan untuk ditampilkan ke sistem pemesanan.')

@section('content')
<div class="space-y-6">
    <!-- Top Action Bar -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-white p-5 rounded-sm border border-gray-200 shadow-xs">
        <div>
            <h3 class="text-base font-bold text-slate-900">Daftar Produk Percetakan</h3>
            <p class="text-xs text-slate-500 mt-0.5">
                Total terdapat <strong class="text-slate-800">{{ $products->total() }}</strong> produk terdaftar dalam katalog percetakan.
            </p>
        </div>
        <a href="{{ route('produk.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-cyan-600 hover:bg-cyan-700 text-white text-sm font-semibold rounded-sm transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Produk
        </a>
    </div>

    <!-- Baris Form Filter Horizontal (Pencarian & Filter Satuan) -->
    <div class="bg-white p-4 rounded-sm border border-gray-200 shadow-xs">
        <form action="{{ route('produk.index') }}" method="GET" class="flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                <!-- Input Pencarian Kata Kunci -->
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </span>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}" 
                           placeholder="Cari nama produk percetakan..." 
                           class="w-full pl-10 pr-3.5 py-2 text-xs bg-slate-50 border border-gray-200 rounded-sm focus:border-cyan-500 focus:bg-white focus:ring-1 focus:ring-cyan-500 outline-none transition-colors text-slate-900 placeholder-slate-400">
                </div>

                <!-- Dropdown Filter Satuan -->
                <div class="sm:w-48">
                    <select name="satuan" 
                            onchange="this.form.submit()" 
                            class="w-full px-3 py-2 text-xs bg-slate-50 border border-gray-200 rounded-sm focus:border-cyan-500 focus:bg-white focus:ring-1 focus:ring-cyan-500 outline-none transition-colors text-slate-800 cursor-pointer">
                        <option value="semua" {{ request('satuan') == 'semua' || !request('satuan') ? 'selected' : '' }}>Semua Satuan</option>
                        <option value="m2" {{ request('satuan') == 'm2' ? 'selected' : '' }}>m2 (Meteran)</option>
                        <option value="pcs" {{ request('satuan') == 'pcs' ? 'selected' : '' }}>pcs (Satuan)</option>
                        <option value="rim" {{ request('satuan') == 'rim' ? 'selected' : '' }}>rim</option>
                        <option value="box" {{ request('satuan') == 'box' ? 'selected' : '' }}>box</option>
                        <option value="lembar" {{ request('satuan') == 'lembar' ? 'selected' : '' }}>lembar</option>
                    </select>
                </div>

                <!-- Tombol Filter -->
                <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-sm transition-colors shadow-xs shrink-0 cursor-pointer">
                    Filter
                </button>

                <!-- Tombol Reset jika filter aktif -->
                @if(request('search') || (request('satuan') && request('satuan') !== 'semua'))
                    <a href="{{ route('produk.index') }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-semibold rounded-sm transition-colors shrink-0 text-center">
                        Reset Filter
                    </a>
                @endif
            </div>

            <div class="text-xs text-slate-500 md:text-right shrink-0">
                Menampilkan <strong class="text-slate-800">{{ $products->count() }}</strong> dari <strong class="text-slate-800">{{ $products->total() }}</strong> produk
            </div>
        </form>
    </div>

    <!-- Tabel Produk -->
    <div class="bg-white rounded-sm border border-gray-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-gray-200 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                        <th class="py-3.5 px-4 text-center w-12">No</th>
                        <th class="py-3.5 px-4 w-20">Foto</th>
                        <th class="py-3.5 px-4">Nama Produk</th>
                        <th class="py-3.5 px-4">Harga Satuan</th>
                        <th class="py-3.5 px-4">Satuan</th>
                        <th class="py-3.5 px-4">Deskripsi</th>
                        <th class="py-3.5 px-4 text-center w-36">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 text-sm">
                    @forelse($products as $index => $product)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="py-3 px-4 text-center text-xs font-mono text-slate-500 font-semibold">
                                {{ $products->firstItem() ? $products->firstItem() + $index : $index + 1 }}
                            </td>
                            <td class="py-3 px-4">
                                @php
                                    $thumb = $product->gambar ?: ($product->images->first()?->image_path);
                                    $imgCount = $product->images->count();
                                @endphp
                                <div class="relative w-12 h-12">
                                    @if($thumb)
                                        <img src="{{ asset('storage/' . $thumb) }}" alt="{{ $product->nama_produk }}" class="w-12 h-12 aspect-square object-cover rounded-sm border border-gray-200 shadow-xs">
                                        @if($imgCount > 1)
                                            <span class="absolute -top-1 -right-1 px-1 py-0.2 bg-slate-900/90 text-white text-[9px] font-bold rounded-xs shadow-xs" title="{{ $imgCount }} foto produk">
                                                {{ $imgCount }}
                                            </span>
                                        @endif
                                    @else
                                        <div class="w-12 h-12 aspect-square bg-slate-100 border border-gray-200 rounded-sm flex items-center justify-center text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-bold text-slate-900 block">{{ $product->nama_produk }}</span>
                                <span class="text-xs text-slate-400">ID: #PRD-{{ str_pad($product->id, 3, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="font-sans font-extrabold tracking-tight text-cyan-600 text-sm">Rp {{ number_format($product->harga, 0, ',', '.') }}</span>
                            </td>
                            <td class="py-3 px-4">
                                <span class="inline-block px-2.5 py-0.5 text-xs font-medium bg-slate-100 text-slate-700 rounded-sm border border-gray-200">
                                    / {{ $product->satuan }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-xs text-slate-600 max-w-xs truncate">
                                {{ $product->deskripsi ?: '-' }}
                            </td>
                            <td class="py-3 px-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('produk.edit', $product->id) }}" class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold text-slate-700 bg-white border border-gray-300 rounded-sm hover:bg-slate-50 transition-colors" title="Edit Produk">
                                        <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <button type="button" 
                                            onclick="openDeleteModal('{{ route('produk.destroy', $product->id) }}', '{{ addslashes($product->nama_produk) }}', '#PRD-{{ str_pad($product->id, 3, '0', STR_PAD_LEFT) }}')" 
                                            class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold text-rose-600 bg-white border border-rose-200 rounded-sm hover:bg-rose-50 hover:border-rose-300 transition-colors cursor-pointer" 
                                            title="Hapus Produk">
                                        <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 px-4 text-center">
                                <div class="max-w-sm mx-auto">
                                    <div class="w-12 h-12 mx-auto rounded-sm bg-slate-100 border border-gray-200 flex items-center justify-center text-slate-400 mb-3">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                    <h4 class="text-sm font-bold text-slate-900">
                                        @if(request('search') || request('satuan'))
                                            Produk tidak ditemukan
                                        @else
                                            Belum ada produk
                                        @endif
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-1 mb-4">
                                        @if(request('search') || request('satuan'))
                                            Tidak ada produk yang cocok dengan kriteria filter atau pencarian Anda.
                                        @else
                                            Tambahkan data produk percetakan pertama Anda untuk memulai katalog produk.
                                        @endif
                                    </p>
                                    @if(request('search') || request('satuan'))
                                        <a href="{{ route('produk.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-white text-xs font-semibold rounded-sm transition-colors shadow-xs">
                                            Reset Filter & Pencarian
                                        </a>
                                    @else
                                        <a href="{{ route('produk.create') }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white text-xs font-semibold rounded-sm transition-colors shadow-xs">
                                            + Tambah Produk Baru
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($products->hasPages())
            <!-- Pagination Footer Container -->
            <div class="px-6 py-4 bg-white border-t border-slate-200 flex items-center justify-end">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Konfirmasi Hapus Produk (Flat Corporate) -->
<div id="deleteModal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
    <!-- Backdrop Gelap (Solid Overlay, NO Glassmorphism) -->
    <div class="fixed inset-0 bg-slate-900/60 transition-opacity" onclick="closeDeleteModal()"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center">
        <div class="relative transform overflow-hidden rounded-sm bg-white text-left shadow-lg border border-gray-200 transition-all sm:my-8 sm:w-full sm:max-w-md p-6">
            
            <!-- Header Modal & Icon -->
            <div class="flex items-start gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-sm bg-rose-50 border border-rose-200 text-rose-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-slate-900 leading-6">Konfirmasi Hapus Produk</h3>
                        <button type="button" onclick="closeDeleteModal()" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer" title="Tutup">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    <div class="mt-2.5 text-xs text-slate-600 leading-relaxed">
                        Apakah Anda yakin ingin menghapus produk <span id="modalNamaProduk" class="font-bold text-slate-900 bg-slate-100 px-1.5 py-0.5 rounded-xs border border-gray-200"></span> (<span id="modalKodeProduk" class="font-mono text-cyan-700"></span>)?
                    </div>
                    <p class="mt-2.5 text-[11px] text-rose-700 bg-rose-50 border border-rose-200 rounded-xs p-2.5 leading-relaxed">
                        ⚠️ <strong>Peringatan:</strong> Tindakan ini permanen. Seluruh data spesifikasi dan berkas foto produk akan terhapus dari server.
                    </p>
                </div>
            </div>

            <!-- Tombol Aksi Form -->
            <form id="deleteForm" method="POST" action="" class="mt-6 pt-4 border-t border-gray-200 flex items-center justify-end gap-3">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-white border border-gray-300 hover:bg-slate-50 rounded-sm transition-colors cursor-pointer">
                    Batal
                </button>
                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 rounded-sm transition-colors shadow-xs cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Ya, Hapus Produk
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openDeleteModal(actionUrl, namaProduk, kodeProduk) {
        const modal = document.getElementById('deleteModal');
        const form = document.getElementById('deleteForm');
        const namaEl = document.getElementById('modalNamaProduk');
        const kodeEl = document.getElementById('modalKodeProduk');

        form.action = actionUrl;
        namaEl.innerText = namaProduk;
        kodeEl.innerText = kodeProduk;

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeDeleteModal() {
        const modal = document.getElementById('deleteModal');
        modal.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Tutup modal dengan tombol ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeDeleteModal();
        }
    });
</script>
@endpush
