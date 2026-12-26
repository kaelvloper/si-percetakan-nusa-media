@extends('layouts.admin')

@section('title', 'Kelola Pesanan #' . $order->nomor_resi . ' - CV Media Perkasa')
@section('page_title', 'Kelola Pesanan #' . $order->nomor_resi)
@section('page_subtitle', 'Detail lengkap transaksi, verifikasi bukti bayar, unggah draf desain, dan status produksi.')

@section('content')
<div class="space-y-6">

    <!-- Tombol Kembali & Breadcrumb -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}"
           class="inline-flex items-center gap-2 px-3.5 py-2 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-sm border border-slate-300 transition-colors shadow-xs">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            <span>Kembali ke Daftar Pesanan</span>
        </a>

        <!-- Fast WA Customer Link -->
        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $order->no_wa)) }}?text={{ urlencode('Halo ' . $order->nama_pelanggan . ', kami dari Admin CV Media Perkasa ingin mengonfirmasi pesanan Anda #' . $order->nomor_resi) }}"
           target="_blank"
           class="inline-flex items-center gap-2 px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-sm border border-emerald-700 transition-colors shadow-xs">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
            </svg>
            <span>Hubungi WhatsApp Pemesan</span>
        </a>
    </div>

    <!-- Header Ringkasan Pesanan & Status -->
    <div class="bg-white border border-gray-200 rounded-sm p-6 shadow-xs">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 pb-5 border-b border-gray-200">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Faktur Transaksi</span>
                    <span class="text-slate-300">•</span>
                    <span class="text-xs text-slate-500 font-mono">{{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                </div>
                <h3 class="text-2xl font-black text-slate-900 font-mono tracking-tight">{{ $order->nomor_resi }}</h3>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Badge Kategori Pemesan (Tamu vs Member) -->
                @if(!$order->user_id)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm border text-xs font-bold uppercase tracking-wider bg-amber-50 text-amber-900 border-amber-300 shadow-xs">
                        <svg class="w-4 h-4 text-emerald-600 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        <span>TAMU / CHECKOUT WA</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm border text-xs font-bold uppercase tracking-wider bg-cyan-50 text-cyan-800 border-cyan-300 shadow-xs">
                        <svg class="w-4 h-4 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>MEMBER TERDAFTAR</span>
                    </span>
                @endif

                <!-- Status Badge -->
                @php
                    $status = $order->status;
                    $badgeClass = 'bg-slate-100 text-slate-700 border-slate-300';
                    $statusLabel = 'Menunggu Pembayaran';

                    if ($status === 'menunggu_pembayaran' || $status === 'menunggu') {
                        $badgeClass = 'bg-amber-50 text-amber-800 border-amber-300';
                        $statusLabel = 'Menunggu Pembayaran';
                    } elseif ($status === 'menunggu_validasi_bayar' || $status === 'menunggu_validasi' || $status === 'verifikasi') {
                        $badgeClass = 'bg-blue-50 text-blue-800 border-blue-300';
                        $statusLabel = 'Menunggu Validasi Kasir';
                    } elseif ($status === 'menunggu_acc_desain') {
                        $badgeClass = 'bg-purple-50 text-purple-800 border-purple-300';
                        $statusLabel = 'Menunggu ACC Desain';
                    } elseif ($status === 'diproses' || $status === 'proses_cetak') {
                        $badgeClass = 'bg-cyan-50 text-cyan-800 border-cyan-300';
                        $statusLabel = 'Sedang Diproses Cetak';
                    } elseif ($status === 'siap_diambil') {
                        $badgeClass = 'bg-teal-50 text-teal-800 border-teal-300';
                        $statusLabel = 'Siap Diambil di Toko';
                    } elseif ($status === 'selesai' || $status === 'sedang_dikirim') {
                        $badgeClass = 'bg-emerald-50 text-emerald-800 border-emerald-300';
                        $statusLabel = 'Pesanan Selesai';
                    } elseif ($status === 'dibatalkan') {
                        $badgeClass = 'bg-rose-50 text-rose-800 border-rose-300';
                        $statusLabel = 'Pesanan Dibatalkan';
                    }
                @endphp
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm border text-xs font-bold uppercase tracking-wider {{ $badgeClass }}">
                    <span class="w-2 h-2 rounded-full bg-current"></span>
                    <span>{{ $statusLabel }}</span>
                </span>

                <div class="bg-slate-50 border border-slate-200 px-3.5 py-1.5 rounded-sm">
                    <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Total Tagihan:</span>
                    <span class="text-base font-sans font-extrabold tracking-tight text-cyan-600">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- 4 Kolom Info Cepat -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-5 text-xs">
            <div>
                <span class="text-slate-400 font-semibold uppercase tracking-wider block">Kategori Pemesan</span>
                <p class="font-bold text-slate-800 mt-1">
                    @if($order->user_id)
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-xs bg-cyan-50 text-cyan-800 border border-cyan-200 text-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-cyan-600"></span>
                            Member (#USR-{{ $order->user_id }})
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-xs bg-amber-50 text-amber-800 border border-amber-200 text-xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                            Tamu / Checkout WA
                        </span>
                    @endif
                </p>
            </div>

            <div>
                <span class="text-slate-400 font-semibold uppercase tracking-wider block">Opsi Pengiriman</span>
                <p class="font-bold text-slate-800 mt-0.5">
                    {{ $order->opsi_pengiriman === 'kurir_lokal' ? '🛵 Kurir Lokal Batam' : '🏪 Ambil di Toko' }}
                </p>
            </div>

            <div>
                <span class="text-slate-400 font-semibold uppercase tracking-wider block">Status Bukti Transfer</span>
                <p class="font-bold mt-1">
                    @if(!$order->user_id)
                        @if(in_array($order->bukti_transfer, ['terverifikasi_wa', 'lunas']) || in_array($order->status, ['terverifikasi_wa', 'lunas']))
                            <span class="text-emerald-700 font-bold inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                Terverifikasi (WA)
                            </span>
                        @else
                            <span class="text-amber-700 font-bold inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                Belum Ada Bukti (WA)
                            </span>
                        @endif
                    @else
                        @if($order->bukti_transfer)
                            <span class="text-emerald-700 font-bold inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                Sudah Diunggah
                            </span>
                        @else
                            <span class="text-amber-700 font-bold inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-600"></span>
                                Belum Ada Bukti
                            </span>
                        @endif
                    @endif
                </p>
            </div>

            <div>
                <span class="text-slate-400 font-semibold uppercase tracking-wider block">Status Draf Desain</span>
                <p class="font-bold mt-0.5 {{ $order->draf_desain ? 'text-purple-700' : 'text-slate-500' }}">
                    {{ $order->draf_desain ? 'Draf Telah Diunggah Admin' : 'Belum Diunggah' }}
                </p>
            </div>
        </div>
    </div>

    <!-- Layout Grid 2 Kolom: Detail Pesanan (Kiri) & Aksi Admin (Kanan) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- ============================================================= -->
        <!-- KOLOM KIRI (7/12): RINCIAN DATA PEMESAN & ITEM PESANAN        -->
        <!-- ============================================================= -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Data Pemesan & Pengiriman -->
            <div class="bg-white border border-gray-200 rounded-sm p-6 shadow-xs space-y-4">
                <div class="border-b border-gray-200 pb-3 flex items-center justify-between">
                    <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Data Pelanggan & Tujuan</h4>
                    <span class="text-xs text-slate-400">Identitas</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 font-medium block">Nama Lengkap:</span>
                        <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $order->nama_pelanggan }}</p>
                    </div>

                    <div>
                        <span class="text-slate-400 font-medium block">Nomor WhatsApp:</span>
                        <p class="text-sm font-mono font-bold text-slate-800 mt-0.5">{{ $order->no_wa }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <span class="text-slate-400 font-medium block">Alamat Pengiriman / Pengambilan:</span>
                        <p class="text-xs text-slate-700 bg-slate-50 p-3 rounded-sm border border-slate-200 mt-1 leading-relaxed">
                            📍 {{ $order->alamat_pengiriman ?: 'Ambil langsung di workshop CV Media Perkasa Batam' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Rincian Produk Percetakan -->
            <div class="bg-white border border-gray-200 rounded-sm p-6 shadow-xs space-y-4">
                <div class="border-b border-gray-200 pb-3 flex items-center justify-between">
                    <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Spesifikasi Item Percetakan</h4>
                    <span class="text-xs font-mono text-slate-500">ID: #PRD-{{ str_pad($order->product_id, 3, '0', STR_PAD_LEFT) }}</span>
                </div>

                <div class="flex items-start gap-4">
                    <div class="w-16 h-16 bg-slate-50 border border-slate-200 rounded-sm overflow-hidden flex items-center justify-center shrink-0">
                        @if($order->product && $order->product->gambar)
                            <img src="{{ asset('storage/' . $order->product->gambar) }}" alt="{{ $order->product->nama_produk }}" class="w-full h-full object-cover">
                        @else
                            <div class="text-slate-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 min-w-0">
                        <h5 class="text-sm font-bold text-slate-900 leading-snug">{{ $order->product->nama_produk ?? 'Percetakan' }}</h5>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Tarif Katalog: <span class="font-mono font-bold text-slate-700">Rp {{ number_format($order->product->harga ?? 0, 0, ',', '.') }}</span> / {{ $order->product->satuan ?? 'pcs' }}
                        </p>
                    </div>
                </div>

                <!-- Tabel Breakdown Biaya -->
                <div class="border border-slate-200 rounded-sm overflow-hidden text-xs">
                    <table class="w-full text-left">
                        <tbody class="divide-y divide-slate-200 bg-slate-50/50">
                            @if($order->panjang && $order->lebar)
                                <tr>
                                    <td class="px-4 py-2.5 text-slate-500 font-medium">Ukuran Dimensi:</td>
                                    <td class="px-4 py-2.5 font-mono font-bold text-slate-800">
                                        {{ $order->panjang }} cm &times; {{ $order->lebar }} cm
                                        <span class="text-slate-400 font-normal">({{ number_format(($order->panjang / 100) * ($order->lebar / 100), 2) }} m²)</span>
                                    </td>
                                </tr>
                            @endif
                            <tr>
                                <td class="px-4 py-2.5 text-slate-500 font-medium">Jumlah Pesanan:</td>
                                <td class="px-4 py-2.5 font-bold text-slate-800 font-mono">
                                    {{ $order->jumlah }} {{ $order->product->satuan ?? 'Pcs' }}
                                </td>
                            </tr>
                            <tr class="bg-cyan-50/60">
                                <td class="px-4 py-3 text-cyan-950 font-bold">Total Nilai Pesanan:</td>
                                <td class="px-4 py-3 font-sans font-extrabold tracking-tight text-sm text-cyan-600">
                                    Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Berkas Desain dari Pelanggan -->
            <div class="bg-white border border-gray-200 rounded-sm p-6 shadow-xs space-y-4">
                <div class="border-b border-gray-200 pb-3 flex items-center justify-between">
                    <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wide">File / Konsep Desain Pelanggan</h4>
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-xs {{ $order->opsi_desain === 'bantuan_desain' ? 'bg-purple-100 text-purple-800' : 'bg-cyan-100 text-cyan-800' }}">
                        {{ $order->opsi_desain === 'bantuan_desain' ? 'Minta Bantuan Desain' : 'Upload Desain Sendiri' }}
                    </span>
                </div>

                @if($order->opsi_desain === 'bantuan_desain')
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Catatan Desain dari Pelanggan:</span>
                        <div class="p-3 bg-slate-50 border border-slate-200 rounded-sm text-xs text-slate-800 leading-relaxed font-medium">
                            {{ $order->deskripsi_desain ?: 'Tidak ada instruksi khusus yang ditulis oleh pemesan.' }}
                        </div>
                    </div>
                @endif

                @if($order->file_desain)
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1.5">Berkas yang Diunggah Pelanggan:</span>
                        <div class="p-3 bg-slate-50 border border-slate-200 rounded-sm flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2 truncate text-xs">
                                <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                </svg>
                                <span class="font-mono text-slate-700 truncate">{{ basename($order->file_desain) }}</span>
                            </div>
                            <a href="{{ asset('storage/' . $order->file_desain) }}" target="_blank" download
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-xs rounded-sm shadow-xs transition-colors shrink-0">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                <span>Unduh Desain</span>
                            </a>
                        </div>
                    </div>
                @else
                    <div class="p-3 bg-slate-50 border border-dashed border-slate-300 rounded-sm text-xs text-slate-500 italic">
                        Pelanggan tidak melampirkan berkas langsung di web (dapat dikonfirmasi melalui chat WhatsApp).
                    </div>
                @endif
            </div>

        </div>

        <!-- ============================================================= -->
        <!-- KOLOM KANAN (5/12): AKSI ADMIN (VERIFIKASI, DRAF & STATUS)    -->
        <!-- ============================================================= -->
        <div class="lg:col-span-5 space-y-6">

            @if($order->user_id)
                <!-- ========================================================= -->
                <!-- ALUR OPERASIONAL MEMBER (PORTAL INVOICE WEB)              -->
                <!-- ========================================================= -->

                <!-- 1. VERIFIKASI PEMBAYARAN & PRATINJAU BUKTI TRANSFER -->
                <div class="bg-white border border-gray-200 rounded-sm p-6 shadow-xs space-y-4">
                    <div class="border-b border-gray-200 pb-3 flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wide">1. Verifikasi Pembayaran</h4>
                            <span class="text-[11px] text-cyan-600 font-semibold block">Integrasi Portal Invoice Member</span>
                        </div>
                        <span class="text-xs font-sans font-extrabold tracking-tight text-cyan-600">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                    </div>

                    <!-- Petunjuk Integrasi Web Portal -->
                    <div class="p-3 bg-cyan-50/70 border border-cyan-200 rounded-sm text-xs text-slate-700 leading-relaxed">
                        <strong class="text-cyan-950 font-bold block mb-0.5">Petunjuk Integrasi Member:</strong>
                        Bukti transfer diunggah mandiri oleh Member melalui halaman invoice akun mereka. Kasir memeriksa kesesuaian nominal, lalu tekan tombol <em>'ACC Pembayaran'</em> untuk memvalidasi.
                    </div>

                    <!-- Pratinjau Bukti Transfer -->
                    <div>
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-2">Pratinjau Bukti Transfer:</span>
                        @if($order->bukti_transfer)
                            <div class="border border-slate-200 bg-slate-50 rounded-sm p-2 text-center">
                                @php
                                    $ext = strtolower(pathinfo($order->bukti_transfer, PATHINFO_EXTENSION));
                                @endphp

                                @if(in_array($ext, ['jpg', 'jpeg', 'png', 'webp']))
                                    <a href="{{ asset('storage/' . $order->bukti_transfer) }}" target="_blank" title="Klik untuk memperbesar bukti transfer">
                                        <img src="{{ asset('storage/' . $order->bukti_transfer) }}"
                                             alt="Bukti Transfer Pelanggan"
                                             class="max-h-60 mx-auto object-contain rounded-xs border border-slate-200 hover:opacity-95 transition-opacity">
                                    </a>
                                    <p class="text-[10px] text-slate-400 mt-1.5">*Klik gambar untuk melihat resolusi penuh.</p>
                                @else
                                    <div class="py-6 flex flex-col items-center justify-center">
                                        <svg class="w-10 h-10 text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-xs font-mono font-bold text-slate-700">{{ basename($order->bukti_transfer) }}</span>
                                        <a href="{{ asset('storage/' . $order->bukti_transfer) }}" target="_blank" download
                                           class="mt-2 px-3 py-1 bg-white border border-slate-300 hover:bg-slate-100 rounded-sm text-xs font-bold text-slate-700 transition-colors">
                                            Buka Dokumen PDF
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @else
                            <div class="p-4 bg-amber-50 border border-amber-200 rounded-sm text-xs text-amber-800 text-center">
                                <p class="font-bold">Belum Ada Bukti Transfer</p>
                                <p class="text-[11px] mt-0.5">Member belum mengunggah struk atau bukti transfer via portal invoice.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Tombol Aksional ACC / Tolak Pembayaran Sesuai Status -->
                    <div class="pt-2">
                        @if(in_array($order->status, ['diproses', 'proses_cetak', 'menunggu_acc_desain', 'siap_diambil', 'selesai', 'sedang_dikirim']))
                            {{-- Kondisi B: Sudah Berhasil di-ACC --}}
                            <div class="w-full py-2.5 px-4 bg-emerald-50 border border-emerald-200 text-emerald-700 font-bold text-center rounded-sm text-sm">✓ Pembayaran Berhasil Diverifikasi (ACC)</div>
                        @elseif(in_array($order->status, ['menunggu_validasi_bayar', 'menunggu_validasi', 'verifikasi']))
                            {{-- Kondisi A: Menunggu Validasi Kasir --}}
                            <form action="{{ route('admin.orders.verifikasi-pembayaran', $order->id) }}" method="POST" class="grid grid-cols-2 gap-3">
                                @csrf
                                <button type="submit" name="aksi" value="acc"
                                        class="py-2.5 px-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-sm border border-emerald-700 shadow-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>✓ ACC PEMBAYARAN</span>
                                </button>

                                <button type="submit" name="aksi" value="tolak"
                                        onclick="return confirm('Apakah Anda yakin ingin menolak pembayaran ini? Status akan dikembalikan ke menunggu_pembayaran.');"
                                        class="py-2.5 px-3 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs uppercase tracking-wider rounded-sm border border-rose-700 shadow-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    <span>✕ TOLAK PEMBAYARAN</span>
                                </button>
                            </form>
                            <p class="text-[10px] text-slate-400 mt-2 text-center">*ACC Pembayaran otomatis mengubah status menjadi 'diproses'.</p>
                        @elseif(in_array($order->status, ['menunggu_pembayaran', 'menunggu']))
                            {{-- Kondisi C: Pembayaran Ditolak / Menunggu Pembayaran --}}
                            <div class="w-full py-2.5 px-4 bg-rose-50 border border-rose-200 text-rose-700 font-bold text-center rounded-sm text-sm">✕ Pembayaran Ditolak (Menunggu Unggah Ulang Struk)</div>
                        @else
                            <div class="w-full py-2.5 px-4 bg-slate-50 border border-slate-200 text-slate-600 font-bold text-center rounded-sm text-sm">
                                Status: {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </div>
                        @endif
                    </div>
                </div>

                <!-- 2. FORM UNGGAH DRAF DESAIN OLEH ADMIN -->
                <div class="bg-white border border-gray-200 rounded-sm p-6 shadow-xs space-y-4">
                    <div class="border-b border-gray-200 pb-3 flex items-center justify-between">
                        <div>
                            <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wide">2. Unggah Draf Desain</h4>
                            <span class="text-[11px] text-purple-600 font-semibold block">ACC Mandiri Portal Member</span>
                        </div>
                        <span class="text-xs text-slate-500 font-mono">Workshop ACC</span>
                    </div>

                    <p class="text-xs text-slate-600 leading-relaxed">
                        Unggah draf cetak hasil olahan desainer Media Perkasa. File ini akan tampil di halaman invoice member untuk mereka periksa dan klik tombol <strong>'Setujui Desain (ACC)'</strong> secara mandiri.
                    </p>

                    <!-- Pratinjau Draf yang Sudah Diunggah -->
                    @if($order->draf_desain)
                        <div class="p-3 bg-purple-50 border border-purple-200 rounded-sm space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-1.5 font-bold text-purple-900">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Draf Desain Aktif di Portal Member</span>
                                </div>
                                <a href="{{ asset('storage/' . $order->draf_desain) }}" target="_blank" class="text-[11px] font-bold text-purple-700 hover:underline">
                                    Buka File
                                </a>
                            </div>
                            <img src="{{ asset('storage/' . $order->draf_desain) }}" alt="Draf Desain" class="max-h-40 mx-auto object-contain rounded-xs border border-purple-200">
                        </div>
                    @endif

                    <form action="{{ route('admin.orders.upload-draf', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div>
                            <input type="file" name="draf_desain" id="draf_desain" required accept=".jpg,.jpeg,.png,.pdf"
                                   class="w-full px-3 py-2 bg-white border border-slate-300 rounded-sm text-xs text-slate-700 file:mr-3 file:py-1 file:px-2.5 file:rounded-xs file:border-0 file:text-xs file:font-bold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 cursor-pointer focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
                            <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG, PDF (Maks. 20MB).</p>
                        </div>

                        <button type="submit"
                                class="w-full py-2.5 px-4 bg-purple-600 hover:bg-purple-700 text-white font-bold text-xs uppercase tracking-wider rounded-sm border border-purple-700 shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            <span>{{ $order->draf_desain ? 'Ganti Draf Desain Portal' : 'Kirim Draf ke Invoice Member' }}</span>
                        </button>
                    </form>
                </div>

            @else
                <!-- ========================================================= -->
                <!-- ALUR OPERASIONAL TAMU (ALERT KHUSUS SLATE / AMBER)        -->
                <!-- ========================================================= -->
                <div class="bg-amber-50 border border-amber-300 rounded-sm p-6 shadow-xs space-y-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-sm bg-amber-100 border border-amber-300 flex items-center justify-center shrink-0 text-amber-900">
                            <svg class="w-5 h-5 text-emerald-600 fill-current" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-amber-800 block">Alur Operasional Tamu</span>
                            <h4 class="text-sm font-extrabold text-slate-900">Pesanan Diproses via WhatsApp</h4>
                        </div>
                    </div>

                    <!-- Keterangan Wajib Sesuai Aturan -->
                    <div class="p-3.5 bg-slate-900 text-white rounded-sm border border-slate-800 text-xs leading-relaxed">
                        <p class="font-medium text-slate-200">
                            Pesanan ini diproses via WhatsApp. Gunakan tombol <strong class="text-emerald-400 font-bold">'Hubungi WhatsApp Pemesan'</strong> untuk mengirimkan draf desain dan mengonfirmasi pembayaran secara manual.
                        </p>
                    </div>

                    <!-- Ringkasan Info Kontak & Tagihan -->
                    <div class="p-3.5 bg-white border border-amber-200 rounded-sm space-y-2 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 font-medium">Nama Pelanggan:</span>
                            <span class="font-bold text-slate-900">{{ $order->nama_pelanggan }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 font-medium">WhatsApp Kasir:</span>
                            <span class="font-mono font-bold text-slate-900">{{ $order->no_wa }}</span>
                        </div>
                        <div class="flex items-center justify-between border-t border-slate-100 pt-2">
                            <span class="text-slate-500 font-medium">Total Tagihan:</span>
                            <span class="font-sans font-extrabold tracking-tight text-cyan-600 text-sm">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Aksi Konfirmasi Pembayaran Manual WA -->
                    @php
                        $isWaVerified = in_array($order->bukti_transfer, ['terverifikasi_wa', 'lunas']) || in_array($order->status, ['terverifikasi_wa', 'lunas']);
                    @endphp

                    <div class="pt-1">
                        @if($isWaVerified)
                            <div class="py-2.5 px-3 bg-emerald-50 border border-emerald-300 rounded-sm flex items-center justify-center gap-2 text-xs font-bold text-emerald-800 shadow-xs">
                                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>✓ Pembayaran Terverifikasi via WA</span>
                            </div>
                        @else
                            <form action="{{ route('admin.orders.acc-wa', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        onclick="return confirm('Konfirmasi bahwa pembayaran pesanan #{{ $order->nomor_resi }} telah diterima/lunas via WhatsApp? Status pesanan akan otomatis menjadi diproses.');"
                                        class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-sm border border-emerald-700 shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Tandai Lunas / ACC Bayar (WA)</span>
                                </button>
                            </form>
                        @endif
                    </div>

                    <!-- Tombol Cepat Hubungi WA -->
                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $order->no_wa)) }}?text={{ urlencode('Halo ' . $order->nama_pelanggan . ', kami dari Admin CV Media Perkasa ingin mengonfirmasi pesanan Anda #' . $order->nomor_resi . ' sebesar Rp ' . number_format($order->total_harga, 0, ',', '.') . '. Mohon konfirmasi pembayaran atau draf desain.') }}"
                       target="_blank"
                       class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-sm border border-emerald-700 shadow-xs transition-colors flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        <span>Hubungi WhatsApp Pemesan</span>
                    </a>
                </div>
            @endif

            <!-- ========================================================= -->
            <!-- 3. PERBARUI STATUS PESANAN SECARA BERTAHAP                 -->
            <!-- ========================================================= -->
            <div class="bg-white border border-gray-200 rounded-sm p-6 shadow-xs space-y-4">
                <div class="border-b border-gray-200 pb-3 flex items-center justify-between">
                    <h4 class="text-sm font-bold text-slate-900 uppercase tracking-wide">3. Perbarui Status Pesanan</h4>
                    <span class="text-xs font-semibold text-slate-500">Alur Produksi</span>
                </div>

                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="statusSelect" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Pilih Status Saat Ini:
                        </label>
                        <select name="status" id="statusSelect"
                                class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-sm text-xs font-bold text-slate-800 focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
                            <option value="menunggu_pembayaran" {{ $order->status === 'menunggu_pembayaran' || $order->status === 'menunggu' ? 'selected' : '' }}>
                                ⏳ Menunggu Pembayaran
                            </option>
                            <option value="menunggu_validasi_bayar" {{ $order->status === 'menunggu_validasi_bayar' || $order->status === 'menunggu_validasi' || $order->status === 'verifikasi' ? 'selected' : '' }}>
                                🔍 Menunggu Validasi Kasir
                            </option>
                            <option value="menunggu_acc_desain" {{ $order->status === 'menunggu_acc_desain' ? 'selected' : '' }}>
                                ✏️ Menunggu ACC Desain (Member)
                            </option>
                            <option value="diproses" {{ $order->status === 'diproses' || $order->status === 'proses_cetak' ? 'selected' : '' }}>
                                🖨️ Sedang Diproses Cetak (Workshop)
                            </option>
                            <option value="siap_diambil" {{ $order->status === 'siap_diambil' ? 'selected' : '' }}>
                                📦 Siap Diambil di Toko Batam
                            </option>
                            <option value="selesai" {{ $order->status === 'selesai' || $order->status === 'sedang_dikirim' ? 'selected' : '' }}>
                                ✅ Selesai / Tuntas
                            </option>
                            <option value="dibatalkan" {{ $order->status === 'dibatalkan' ? 'selected' : '' }}>
                                ❌ Dibatalkan
                            </option>
                        </select>
                    </div>

                    <button type="submit"
                            class="w-full py-2.5 px-4 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider rounded-sm border border-slate-900 shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        <span>Simpan Perubahan Status</span>
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
