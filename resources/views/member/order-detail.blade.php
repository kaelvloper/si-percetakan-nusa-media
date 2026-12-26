<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Invoice #{{ $order->nomor_resi }} - CV Media Perkasa Batam</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/Logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

    <!-- Vite Directives -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .font-mono {
            font-family: 'JetBrains Mono', monospace;
        }
    </style>
</head>
<body class="h-full text-slate-800 antialiased flex flex-col md:flex-row selection:bg-cyan-500 selection:text-white">

    <!-- ================================================================= -->
    <!-- SIDEBAR MEMBER (NAVY SLATE GELAP DENGAN AKSEN CYAN)                -->
    <!-- ================================================================= -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-300 flex-shrink-0 flex flex-col justify-between border-b md:border-b-0 md:border-r border-slate-800 md:min-h-screen">
        <div>
            <!-- Header Brand -->
            <div class="h-20 flex items-center justify-between md:justify-start gap-3 px-6 border-b border-slate-800/80">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/Logo.png') }}" alt="Logo Media Perkasa" class="w-9 h-9 object-contain">
                    <div>
                        <h1 class="text-base font-extrabold text-white tracking-wide">MEDIA PERKASA</h1>
                        <span class="text-[10px] uppercase tracking-wider font-semibold text-cyan-400">Portal Member</span>
                    </div>
                </a>
            </div>

            <!-- Navigasi Menu -->
            <nav class="p-4 space-y-1.5 font-medium text-sm">
                <!-- Riwayat Pesanan (Kembali ke Dasbor) -->
                <a href="{{ route('member.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md bg-cyan-500/10 text-cyan-400 font-semibold border border-cyan-500/20 shadow-xs transition-all">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    <span>Riwayat Pesanan</span>
                </a>

                <!-- Buat Pesanan Baru -->
                <a href="{{ url('/mulai-pesan') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-slate-400 hover:text-slate-200 hover:bg-slate-800/70 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Pesan Cetak Baru</span>
                </a>

                <!-- Pengaturan Profil -->
                <a href="{{ route('member.profile') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-slate-400 hover:text-slate-200 hover:bg-slate-800/70 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Pengaturan Profil</span>
                </a>

                <!-- Website Utama -->
                <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-slate-400 hover:text-slate-200 hover:bg-slate-800/70 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span>Lihat Katalog Produk</span>
                </a>

                <!-- Hubungi CS WA -->
                <a href="https://wa.me/628115452022?text={{ urlencode('Halo Kasir Media Perkasa, saya ingin menanyakan pesanan saya #' . $order->nomor_resi) }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-slate-400 hover:text-cyan-400 hover:bg-slate-800/70 transition-all">
                    <svg class="w-5 h-5 text-emerald-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>Bantuan Kasir WA</span>
                </a>
            </nav>
        </div>

        <!-- Profil Member & Tombol Logout di Bawah Sidebar -->
        <div class="p-4 border-t border-slate-800/80 m-3 bg-slate-800/40 rounded-lg">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-md bg-cyan-600 text-white flex items-center justify-center font-bold text-sm shadow-xs flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-cyan-400 font-medium truncate">{{ auth()->user()->no_wa ?? auth()->user()->email }}</p>
                </div>
            </div>

            <!-- Tombol Keluar (POST Form) -->
            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold text-rose-300 hover:text-white bg-rose-500/10 hover:bg-rose-600 border border-rose-500/20 rounded-md transition-all cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ================================================================= -->
    <!-- KONTEN UTAMA: DETAIL INVOICE & STATUS PESANAN                     -->
    <!-- ================================================================= -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <!-- Top Header Dasbor -->
        <header class="h-20 bg-white border-b border-slate-200 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-4">
                <a href="{{ route('member.dashboard') }}"
                   class="inline-flex items-center gap-2 px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-sm border border-slate-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali ke Dasbor</span>
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-xs font-mono font-bold text-slate-500">Invoice {{ $order->nomor_resi }}</span>
            </div>

            <div>
                <a href="{{ url('/mulai-pesan') }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-xs rounded-sm border border-cyan-700 shadow-xs transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Pesan Cetak Baru</span>
                </a>
            </div>
        </header>

        <!-- Area Konten Utama -->
        <main class="p-6 sm:p-8 space-y-6 max-w-6xl w-full mx-auto">

            <!-- Flash Alert Sukses & Error -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-sm text-emerald-800 text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <div>
                        <p class="font-bold">Berhasil!</p>
                        <p class="text-xs mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-sm text-rose-800 text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <p class="font-bold">Perhatian</p>
                        <p class="text-xs mt-0.5">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-sm text-rose-800 text-sm">
                    <p class="font-bold">Gagal memproses data:</p>
                    <ul class="list-disc list-inside text-xs mt-1 space-y-0.5 text-rose-700">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Top Alert Banner Jika Pembayaran Ditolak Admin -->
            @if(in_array($order->status, ['menunggu_pembayaran', 'menunggu']) && !empty($order->bukti_transfer))
                <div class="p-4 bg-rose-50 border-l-4 border-l-rose-600 border border-rose-200 rounded-sm text-rose-800 text-sm flex items-start gap-3 shadow-xs">
                    <div class="w-6 h-6 rounded-full bg-rose-100 border border-rose-300 text-rose-600 flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">
                        ✕
                    </div>
                    <div>
                        <h4 class="font-bold text-rose-900 text-sm">Pembayaran Ditolak oleh Kasir</h4>
                        <p class="text-xs mt-1 leading-relaxed text-rose-800">
                            Struk / bukti transfer yang Anda unggah sebelumnya tidak valid atau nominal tidak sesuai. Silakan periksa kembali dan unggah bukti transfer yang baru di bawah ini.
                        </p>
                    </div>
                </div>
            @endif

            <!-- ============================================================= -->
            <!-- HEADER KARTU INVOICE & STATUS BADGE                           -->
            <!-- ============================================================= -->
            <div class="bg-white border border-slate-200 rounded-md p-6 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-bold uppercase tracking-wider text-cyan-600">Faktur Pemesanan</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-xs text-slate-500 font-mono">{{ $order->created_at->format('d/m/Y H:i') }} WIB</span>
                        </div>
                        <h2 class="text-2xl font-black text-slate-900 font-mono tracking-tight">{{ $order->nomor_resi }}</h2>
                    </div>

                    <!-- Status Badge -->
                    <div class="flex items-center gap-3">
                        @php
                            $status = $order->status;
                            $badgeClass = 'bg-slate-100 text-slate-700 border-slate-300';
                            $statusLabel = 'Menunggu Pembayaran';

                            if ($status === 'menunggu_pembayaran' || $status === 'menunggu') {
                                if (!empty($order->bukti_transfer)) {
                                    $badgeClass = 'bg-rose-50 text-rose-800 border-rose-300';
                                    $statusLabel = 'PEMBAYARAN DITOLAK';
                                } else {
                                    $badgeClass = 'bg-amber-50 text-amber-800 border-amber-300';
                                    $statusLabel = 'MENUNGGU PEMBAYARAN';
                                }
                            } elseif ($status === 'menunggu_validasi_bayar' || $status === 'menunggu_validasi' || $status === 'verifikasi') {
                                $badgeClass = 'bg-blue-50 text-blue-800 border-blue-300';
                                $statusLabel = 'Menunggu Validasi Kasir';
                            } elseif ($status === 'menunggu_acc_desain') {
                                $badgeClass = 'bg-purple-50 text-purple-800 border-purple-300';
                                $statusLabel = 'Menunggu ACC Desain';
                            } elseif ($status === 'diproses' || $status === 'proses_cetak') {
                                $badgeClass = 'bg-cyan-50 text-cyan-800 border-cyan-300';
                                $statusLabel = 'Sedang Diproses Cetak';
                            } elseif ($status === 'selesai' || $status === 'siap_diambil' || $status === 'sedang_dikirim') {
                                $badgeClass = 'bg-emerald-50 text-emerald-800 border-emerald-300';
                                $statusLabel = 'Selesai / Siap Diambil';
                            } elseif ($status === 'dibatalkan') {
                                $badgeClass = 'bg-rose-50 text-rose-800 border-rose-300';
                                $statusLabel = 'Dibatalkan';
                            }
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm border text-xs font-bold uppercase tracking-wider {{ $badgeClass }}">
                            <span class="w-2 h-2 rounded-full bg-current"></span>
                            <span>{{ $statusLabel }}</span>
                        </span>
                    </div>
                </div>

                <!-- Ringkasan Singkat 4 Kolom -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 pt-6">
                    <div>
                        <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Pelanggan</span>
                        <p class="text-sm font-bold text-slate-800 mt-0.5 truncate">{{ $order->nama_pelanggan }}</p>
                        <p class="text-xs text-slate-500 font-mono">{{ $order->no_wa }}</p>
                    </div>

                    <div>
                        <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Metode Pengiriman</span>
                        <p class="text-sm font-bold text-slate-800 mt-0.5">
                            {{ $order->opsi_pengiriman === 'kurir_lokal' ? '🛵 Kurir Lokal Batam' : '🏪 Ambil di Toko' }}
                        </p>
                        <p class="text-xs text-slate-500 truncate" title="{{ $order->alamat_pengiriman }}">{{ $order->alamat_pengiriman }}</p>
                    </div>

                    <div>
                        <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Opsi Desain</span>
                        <p class="text-sm font-bold text-slate-800 mt-0.5">
                            {{ $order->opsi_desain === 'bantuan_desain' ? '✏️ Bantuan Desainer' : '📁 Desain Sendiri' }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $order->file_desain ? 'Berkas terunggah' : ($order->opsi_desain === 'bantuan_desain' ? 'Catatan terlampir' : 'Kirim via WA') }}
                        </p>
                    </div>

                    <div>
                        <span class="text-xs text-slate-400 font-semibold uppercase tracking-wider block">Total Tagihan</span>
                        <p class="text-xl font-sans font-extrabold tracking-tight text-cyan-600 mt-0.5">
                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-slate-500 font-medium">Transfer Bank Manual</p>
                    </div>
                </div>
            </div>

            <!-- ============================================================= -->
            <!-- GRID 2 KOLOM: RINCIAN PRODUK & AREA PEMBAYARAN / ACC DESAIN   -->
            <!-- ============================================================= -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- ========================================================= -->
                <!-- KOLOM KIRI (7/12): RINCIAN PRODUK & DETAIL TEKNIS CETAK    -->
                <!-- ========================================================= -->
                <div class="lg:col-span-7 space-y-6">

                    <!-- Rincian Produk & Spesifikasi Cetak -->
                    <div class="bg-white border border-slate-200 rounded-md p-6 shadow-xs space-y-4">
                        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                            <h3 class="text-base font-bold text-slate-900">Rincian Item Percetakan</h3>
                            <span class="text-xs font-mono text-slate-500">ID: #PRD-{{ str_pad($order->product_id, 3, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <div class="flex items-start gap-4">
                            <!-- Foto Produk -->
                            <div class="w-20 h-20 bg-slate-50 border border-slate-200 rounded-sm overflow-hidden flex items-center justify-center shrink-0">
                                @if($order->product && $order->product->gambar)
                                    <img src="{{ asset('storage/' . $order->product->gambar) }}" alt="{{ $order->product->nama_produk }}" class="w-full h-full object-cover">
                                @else
                                    <div class="text-slate-300 text-center p-1">
                                        <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- Info Nama & Tarif -->
                            <div class="flex-1 min-w-0">
                                <h4 class="text-base font-bold text-slate-900 leading-snug">
                                    {{ $order->product->nama_produk ?? 'Produk Percetakan' }}
                                </h4>
                                <p class="text-xs text-slate-500 mt-1">
                                    Tarif: <span class="font-sans font-extrabold tracking-tight text-cyan-600">Rp {{ number_format($order->product->harga ?? 0, 0, ',', '.') }}</span> / {{ $order->product->satuan ?? 'pcs' }}
                                </p>
                            </div>
                        </div>

                        <!-- Tabel Rincian Hitungan -->
                        <div class="border border-slate-200 rounded-sm overflow-hidden text-xs">
                            <table class="w-full text-left">
                                <tbody class="divide-y divide-slate-200 bg-slate-50/50">
                                    @if($order->panjang && $order->lebar)
                                        <tr>
                                            <td class="px-4 py-2.5 text-slate-500 font-medium">Dimensi / Ukuran:</td>
                                            <td class="px-4 py-2.5 font-mono font-bold text-slate-800">
                                                {{ $order->panjang }} cm &times; {{ $order->lebar }} cm
                                                <span class="text-slate-400 font-normal">({{ number_format(($order->panjang / 100) * ($order->lebar / 100), 2) }} m²)</span>
                                            </td>
                                        </tr>
                                    @endif
                                    <tr>
                                        <td class="px-4 py-2.5 text-slate-500 font-medium">Jumlah Pemesanan:</td>
                                        <td class="px-4 py-2.5 font-bold text-slate-800 font-mono">
                                            {{ $order->jumlah }} {{ $order->product->satuan ?? 'Pcs' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2.5 text-slate-500 font-medium">Opsi Pengiriman:</td>
                                        <td class="px-4 py-2.5 font-semibold text-slate-800">
                                            {{ $order->opsi_pengiriman === 'kurir_lokal' ? 'Kirim Kurir Lokal Area Batam' : 'Ambil di Toko CV Media Perkasa Batam' }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-2.5 text-slate-500 font-medium">Alamat Tujuan:</td>
                                        <td class="px-4 py-2.5 text-slate-700">
                                            {{ $order->alamat_pengiriman }}
                                        </td>
                                    </tr>
                                    <tr class="bg-cyan-50/60">
                                        <td class="px-4 py-3 text-cyan-950 font-bold">Total Pembayaran:</td>
                                        <td class="px-4 py-3 font-sans font-extrabold tracking-tight text-base text-cyan-600">
                                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Berkas & Catatan Desain Pelanggan -->
                    <div class="bg-white border border-slate-200 rounded-md p-6 shadow-xs space-y-4">
                        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                            <h3 class="text-base font-bold text-slate-900">Berkas & Instruksi Desain</h3>
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-xs {{ $order->opsi_desain === 'bantuan_desain' ? 'bg-purple-100 text-purple-800' : 'bg-cyan-100 text-cyan-800' }}">
                                {{ $order->opsi_desain === 'bantuan_desain' ? 'Butuh Bantuan Desain' : 'Desain Sendiri' }}
                            </span>
                        </div>

                        @if($order->opsi_desain === 'bantuan_desain')
                            <div>
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Catatan / Konsep dari Anda:</label>
                                <div class="p-3 bg-slate-50 border border-slate-200 rounded-sm text-xs text-slate-700 leading-relaxed">
                                    {{ $order->deskripsi_desain ?: 'Tidak ada catatan khusus yang ditulis.' }}
                                </div>
                            </div>
                        @endif

                        @if($order->file_desain)
                            <div>
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider block mb-1">Berkas Desain yang Anda Unggah:</label>
                                <div class="flex items-center justify-between p-3 bg-slate-50 border border-slate-200 rounded-sm">
                                    <div class="flex items-center gap-2 truncate">
                                        <svg class="w-4 h-4 text-cyan-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/>
                                        </svg>
                                        <span class="text-xs font-mono font-medium text-slate-700 truncate">{{ basename($order->file_desain) }}</span>
                                    </div>
                                    <a href="{{ asset('storage/' . $order->file_desain) }}" target="_blank" download
                                       class="px-2.5 py-1 bg-white border border-slate-300 hover:bg-slate-100 rounded-sm text-[11px] font-bold text-slate-700 transition-colors shrink-0">
                                        Unduh File
                                    </a>
                                </div>
                            </div>
                        @else
                            <p class="text-xs text-slate-400 italic">
                                *Belum ada berkas desain siap cetak yang dilampirkan langsung. Anda dapat mengirim berkas resolusi tinggi melalui WhatsApp ke Kasir.
                            </p>
                        @endif
                    </div>

                </div>

                <!-- ========================================================= -->
                <!-- KOLOM KANAN (5/12): PEMBAYARAN & AREA ACC DESAIN           -->
                <!-- ========================================================= -->
                <div class="lg:col-span-5 space-y-6">

                    <!-- ===================================================== -->
                    <!-- AREA 1: ACC DESAIN (JIKA ADMIN TELAH MENGUNGGAH DRAF) -->
                    <!-- ===================================================== -->
                    @if($order->draf_desain)
                        <div class="bg-white border-2 border-cyan-500 rounded-md p-6 shadow-xs space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-cyan-600"></span>
                                    <h3 class="text-base font-extrabold text-slate-900">Area Persetujuan Desain (ACC)</h3>
                                </div>
                                @if($order->status === 'diproses' || $order->status === 'proses_cetak' || $order->status === 'selesai')
                                    <span class="px-2 py-0.5 rounded-xs bg-emerald-100 text-emerald-800 text-[11px] font-bold uppercase tracking-wider">
                                        Sudah ACC
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-xs bg-amber-100 text-amber-800 text-[11px] font-bold uppercase tracking-wider">
                                        Perlu ACC Anda
                                    </span>
                                @endif
                            </div>

                            <p class="text-xs text-slate-600 leading-relaxed">
                                Tim desainer CV Media Perkasa telah mengunggah draf cetak untuk pesanan Anda. Silakan periksa gambar di bawah ini dengan saksama:
                            </p>

                            <!-- Gambar Draf Desain -->
                            <div class="border border-slate-200 rounded-sm bg-slate-50 p-2 overflow-hidden text-center">
                                <a href="{{ asset('storage/' . $order->draf_desain) }}" target="_blank" title="Klik untuk melihat ukuran asli">
                                    <img src="{{ asset('storage/' . $order->draf_desain) }}"
                                         alt="Draf Desain Media Perkasa"
                                         class="max-h-64 mx-auto object-contain rounded-xs border border-slate-200 hover:opacity-95 transition-opacity">
                                </a>
                                <p class="text-[10px] text-slate-400 mt-2">*Klik gambar untuk melihat resolusi penuh di tab baru.</p>
                            </div>

                            <!-- Form Tombol Setujui Desain (ACC) -->
                            @if($order->status !== 'diproses' && $order->status !== 'proses_cetak' && $order->status !== 'selesai')
                                <form action="{{ route('member.order.acc-desain', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin sudah memeriksa dan menyetujui draf desain ini untuk langsung dicetak?');">
                                    @csrf
                                    <button type="submit"
                                            class="w-full py-3 px-4 bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-xs uppercase tracking-wider rounded-sm border border-emerald-700 shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>Setujui Desain (ACC) & Lanjutkan Cetak</span>
                                    </button>
                                </form>
                            @else
                                <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-sm text-xs text-emerald-800 flex items-center gap-2">
                                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span class="font-bold">Desain telah disetujui (ACC) dan sedang diproses produksi di workshop.</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- ===================================================== -->
                    <!-- AREA 2: PETUNJUK PEMBAYARAN REKENING BANK             -->
                    <!-- ===================================================== -->
                    <div class="bg-white border border-slate-200 rounded-md p-6 shadow-xs space-y-4">
                        <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                            <h3 class="text-base font-bold text-slate-900">Rekening Transfer Bank</h3>
                            <span class="text-xs text-slate-500 font-medium">Manual Transfer</span>
                        </div>

                        <p class="text-xs text-slate-600 leading-relaxed">
                            Silakan transfer total tagihan sebesar <strong class="font-sans font-extrabold tracking-tight text-cyan-600">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</strong> ke salah satu rekening resmi CV Media Perkasa Batam:
                        </p>

                        <!-- Daftar Rekening Resmi -->
                        <div class="space-y-2 text-xs">
                            <div class="p-3 bg-slate-50 rounded-sm border border-slate-200 flex items-center justify-between">
                                <div>
                                    <span class="font-extrabold text-slate-900 block">Bank Mandiri</span>
                                    <span class="text-[11px] text-slate-500">a.n. CV MEDIA PERKASA</span>
                                </div>
                                <div class="text-right">
                                    <span class="font-mono font-bold text-sm text-slate-900 tracking-wider">109-00-1829384-1</span>
                                    <span class="block text-[10px] text-slate-400">Kantor Cabang Batam</span>
                                </div>
                            </div>

                            <div class="p-3 bg-slate-50 rounded-sm border border-slate-200 flex items-center justify-between">
                                <div>
                                    <span class="font-extrabold text-slate-900 block">Bank BCA</span>
                                    <span class="text-[11px] text-slate-500">a.n. CV MEDIA PERKASA</span>
                                </div>
                                <div class="text-right">
                                    <span class="font-mono font-bold text-sm text-slate-900 tracking-wider">821-092-4411</span>
                                    <span class="block text-[10px] text-slate-400">Kantor Cabang Batam</span>
                                </div>
                            </div>
                        </div>

                        <!-- ================================================= -->
                        <!-- FORM UNGGAH BUKTI TRANSFER                        -->
                        <!-- ================================================= -->
                        <div class="pt-2 border-t border-slate-200">
                            <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Unggah Bukti Transfer</h4>

                            @if($order->bukti_transfer)
                                @if(in_array($order->status, ['menunggu_pembayaran', 'menunggu']))
                                    <!-- Box Info Saat Bukti Transfer Ditolak -->
                                    <div class="mb-3 p-3 bg-rose-50 border border-rose-200 rounded-sm text-xs text-rose-800 space-y-2 shadow-xs">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-1.5 font-bold text-rose-900">
                                                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                <span>✕ Bukti Transfer Ditolak</span>
                                            </div>
                                            <a href="{{ asset('storage/' . $order->bukti_transfer) }}" target="_blank" class="text-[11px] font-bold text-rose-700 hover:underline">
                                                Lihat File Sebelumnya
                                            </a>
                                        </div>
                                        <p class="text-[11px] text-rose-800 leading-relaxed font-medium">
                                            Kasir tidak menemukan mutasi yang sesuai dengan struk sebelumnya. Silakan unggah kembali file struk/bukti transfer yang benar.
                                        </p>
                                    </div>
                                @else
                                    <!-- Box Info Normal Saat Bukti Transfer Tersimpan -->
                                    <div class="mb-3 p-3 bg-blue-50 border border-blue-200 rounded-sm text-xs text-blue-900 space-y-2">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center gap-1.5 font-bold">
                                                <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                <span>Bukti Transfer Tersimpan</span>
                                            </div>
                                            <a href="{{ asset('storage/' . $order->bukti_transfer) }}" target="_blank" class="text-[11px] font-bold text-cyan-700 hover:underline">
                                                Lihat File
                                            </a>
                                        </div>
                                        <p class="text-[11px] text-blue-700">
                                            Kasir CV Media Perkasa sedang mencocokkan mutasi bank. Anda dapat mengunggah ulang di bawah jika diperlukan bukti baru.
                                        </p>
                                    </div>
                                @endif
                            @endif

                            <form action="{{ route('member.order.upload-bukti', $order->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <div>
                                    <input type="file"
                                           name="bukti_transfer"
                                           id="bukti_transfer"
                                           required
                                           accept=".jpg,.jpeg,.png,.pdf"
                                           class="w-full px-3 py-2 bg-white border border-slate-300 rounded-sm text-xs text-slate-700 file:mr-3 file:py-1 file:px-2.5 file:rounded-xs file:border-0 file:text-xs file:font-bold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 cursor-pointer focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500">
                                    <p class="text-[10px] text-slate-400 mt-1">Format: JPG, PNG, atau PDF (Maks. 10MB).</p>
                                </div>

                                <button type="submit"
                                        class="w-full py-2.5 px-4 bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-xs uppercase tracking-wider rounded-sm border border-cyan-700 shadow-xs transition-colors flex items-center justify-center gap-2 cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    <span>{{ $order->bukti_transfer ? 'UNGGAH ULANG BUKTI TRANSFER' : 'KIRIM BUKTI PEMBAYARAN' }}</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Bantuan WhatsApp Kasir -->
                    <div class="bg-slate-50 border border-slate-200 rounded-md p-4 flex items-center justify-between gap-3 text-xs">
                        <div>
                            <span class="font-bold text-slate-900 block">Butuh bantuan cepat?</span>
                            <span class="text-slate-500 text-[11px]">Kasir Media Perkasa siap melayani via WA</span>
                        </div>
                        <a href="https://wa.me/628115452022?text={{ urlencode('Halo Kasir Media Perkasa, saya ingin konfirmasi pesanan #' . $order->nomor_resi . ' atas nama ' . $order->nama_pelanggan) }}"
                           target="_blank"
                           class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-sm border border-emerald-700 shadow-xs transition-colors shrink-0">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                            </svg>
                            <span>Chat Kasir</span>
                        </a>
                    </div>

                </div>

            </div>

        </main>
    </div>

</body>
</html>
