<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Member - CV Media Perkasa Batam</title>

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
                <!-- Riwayat Pesanan (Aktif) -->
                <a href="{{ route('member.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md bg-cyan-500/10 text-cyan-400 font-semibold border border-cyan-500/20 shadow-xs transition-all">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    <span>Riwayat Pesanan</span>
                </a>

                <!-- Buat Pesanan Baru -->
                <a href="{{ url('/#simulasi') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-slate-400 hover:text-slate-200 hover:bg-slate-800/70 transition-all">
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
                <a href="https://wa.me/628115452022" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-slate-400 hover:text-cyan-400 hover:bg-slate-800/70 transition-all">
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
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-700 shadow-sm flex-shrink-0 bg-slate-800">
                <div class="min-w-0 flex-1">
                    <p class="text-sm font-bold text-white truncate">{{ $user->name }}</p>
                    <p class="text-xs text-cyan-400 font-medium truncate">{{ $user->no_wa ?? $user->email }}</p>
                </div>
            </div>

            <!-- Tombol Keluar (POST Form) -->
            <form action="{{ route('logout') }}" method="POST" class="mt-3">
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold text-rose-300 hover:text-white bg-rose-500/10 hover:bg-rose-600 border border-rose-500/20 rounded-md transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar dari Akun</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- ================================================================= -->
    <!-- KONTEN UTAMA (KANAN)                                              -->
    <!-- ================================================================= -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <!-- Topbar Sederhana -->
        <header class="h-20 bg-white border-b border-slate-200 px-6 sm:px-8 flex items-center justify-between flex-shrink-0 shadow-xs">
            <div>
                <div class="flex items-center gap-2 text-xs font-semibold text-slate-400">
                    <span>Portal Pelanggan</span>
                    <span>/</span>
                    <span class="text-cyan-600">Riwayat Pesanan</span>
                </div>
                <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Dasbor Pesanan Saya</h2>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ url('/#simulasi') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-cyan-500 hover:bg-cyan-600 text-white font-bold text-xs rounded-md border border-cyan-600 shadow-xs transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span class="hidden sm:inline">Pesan Cetak Baru</span>
                    <span class="sm:hidden">Pesan Baru</span>
                </a>
            </div>
        </header>

        <main class="p-6 sm:p-8 space-y-6">

            <!-- Flash Message -->
            @if (session('success'))
                <div class="p-4 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-3 shadow-xs">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <span class="font-bold">Berhasil:</span> {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Banner Sambutan Pelanggan (Gaya UMKM Lokal) -->
            <div class="bg-gradient-to-r from-slate-900 via-slate-900 to-slate-800 text-white p-6 sm:p-7 rounded-lg border border-slate-800 shadow-sm relative overflow-hidden">
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-sm bg-cyan-500/20 text-cyan-300 border border-cyan-500/40 text-[11px] font-bold uppercase tracking-wider mb-2">
                        Member Terdaftar Media Perkasa
                    </span>
                    <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight">
                        Halo, {{ $user->name }}!
                    </h3>
                    <p class="text-xs sm:text-sm text-slate-300 mt-1.5 leading-relaxed">
                        Selamat datang di portal pelanggan CV Media Perkasa. Di sini Anda dapat memantau status antrean cetak, melihat detail invoice, dan mengonfirmasi bukti transfer pembayaran pesanan Anda.
                    </p>

                    @if ($user->alamat)
                        <div class="mt-4 pt-3 border-t border-slate-800/80 flex items-center gap-2 text-xs text-slate-300">
                            <svg class="w-4 h-4 text-cyan-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="truncate"><strong class="text-white">Alamat Pengiriman Tersimpan:</strong> {{ $user->alamat }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Kartu Statistik Ringkas -->
            @php
                $totalPesanan = $orders->count();
                $pesananProses = $orders->whereIn('status', ['menunggu', 'menunggu_pembayaran', 'verifikasi', 'menunggu_validasi', 'menunggu_acc_desain', 'proses_cetak'])->count();
                $pesananSelesai = $orders->whereIn('status', ['selesai', 'siap_diambil', 'sedang_dikirim'])->count();
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pesanan Saya</p>
                        <p class="text-2xl font-black text-slate-900 mt-1">{{ $totalPesanan }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-md bg-slate-100 flex items-center justify-center text-slate-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">Dalam Proses / Bayar</p>
                        <p class="text-2xl font-black text-amber-600 mt-1">{{ $pesananProses }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-md bg-amber-50 flex items-center justify-center text-amber-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-lg border border-slate-200 shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider">Pesanan Selesai</p>
                        <p class="text-2xl font-black text-emerald-600 mt-1">{{ $pesananSelesai }}</p>
                    </div>
                    <div class="w-11 h-11 rounded-md bg-emerald-50 flex items-center justify-center text-emerald-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Tabel Riwayat Pesanan -->
            <div class="bg-white rounded-lg border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-900 tracking-tight">Daftar Riwayat Pesanan</h4>
                        <p class="text-xs text-slate-500">Seluruh riwayat pemesanan cetak yang Anda ajukan</p>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-sm bg-slate-100 text-slate-600 border border-slate-200">
                        {{ $orders->count() }} Data Ditemukan
                    </span>
                </div>

                @if ($orders->isEmpty())
                    <!-- Empty State -->
                    <div class="py-16 px-6 text-center">
                        <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 flex items-center justify-center text-slate-400 mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                            </svg>
                        </div>
                        <h5 class="text-base font-bold text-slate-800">Belum Ada Riwayat Pesanan</h5>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1 leading-relaxed">
                            Anda belum pernah melakukan pemesanan cetak di portal ini. Mulai hitung simulasi harga dan ajukan pesanan pertama Anda.
                        </p>
                        <div class="mt-5">
                            <a href="{{ url('/#simulasi') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 bg-cyan-500 hover:bg-cyan-600 text-white font-bold text-xs rounded-md border border-cyan-600 shadow-xs transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                <span>Pesan Cetak Sekarang</span>
                            </a>
                        </div>
                    </div>
                @else
                    <!-- Tabel Data -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs text-slate-700">
                            <thead class="bg-slate-50 text-[11px] font-bold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                                <tr>
                                    <th class="px-5 py-3.5">No. Resi</th>
                                    <th class="px-5 py-3.5">Tanggal</th>
                                    <th class="px-5 py-3.5">Produk & Spesifikasi</th>
                                    <th class="px-5 py-3.5">Total Harga</th>
                                    <th class="px-5 py-3.5">Status Pesanan</th>
                                    <th class="px-5 py-3.5 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 font-medium">
                                @foreach ($orders as $order)
                                    <tr class="hover:bg-slate-50/80 transition-colors">
                                        <!-- No Resi -->
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <span class="font-mono font-bold text-xs text-slate-900 bg-slate-100 px-2.5 py-1 rounded-sm border border-slate-300">
                                                {{ $order->nomor_resi }}
                                            </span>
                                            @if ($order->opsi_pengiriman === 'kurir_lokal')
                                                <span class="block text-[10px] text-slate-500 mt-1 font-medium">🛵 Kurir Lokal Batam</span>
                                            @else
                                                <span class="block text-[10px] text-slate-500 mt-1 font-medium">🏪 Ambil di Toko</span>
                                            @endif
                                        </td>

                                        <!-- Tanggal -->
                                        <td class="px-5 py-4 whitespace-nowrap text-slate-600">
                                            <span class="block font-semibold text-slate-800">{{ $order->created_at->format('d M Y') }}</span>
                                            <span class="text-[11px] text-slate-400">{{ $order->created_at->format('H:i') }} WIB</span>
                                        </td>

                                        <!-- Produk & Spesifikasi -->
                                        <td class="px-5 py-4">
                                            <div class="font-bold text-slate-900">
                                                {{ $order->product->nama_produk ?? 'Cetak Custom' }}
                                            </div>
                                            <div class="text-[11px] text-slate-500 mt-0.5 space-x-2">
                                                @if ($order->panjang && $order->lebar)
                                                    <span>📐 {{ $order->panjang }} x {{ $order->lebar }} cm</span>
                                                @endif
                                                <span>📦 {{ $order->jumlah }} Pcs</span>
                                                @if ($order->opsi_desain === 'bantuan_desain')
                                                    <span class="inline-block text-[10px] font-semibold text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded-xs border border-indigo-200">
                                                        Bantuan Desain
                                                    </span>
                                                @endif
                                            </div>
                                        </td>

                                        <!-- Total Harga -->
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            <span class="font-sans font-extrabold tracking-tight text-cyan-600 text-sm">
                                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        <!-- Status Pesanan -->
                                        <td class="px-5 py-4 whitespace-nowrap">
                                            @php
                                                $status = $order->status;
                                                $badgeStyle = 'bg-slate-100 text-slate-700 border-slate-300';
                                                $label = ucfirst($status);

                                                if (in_array($status, ['menunggu', 'menunggu_pembayaran'])) {
                                                    $badgeStyle = 'bg-amber-50 text-amber-800 border-amber-300';
                                                    $label = 'Menunggu Pembayaran';
                                                } elseif (in_array($status, ['verifikasi', 'menunggu_validasi'])) {
                                                    $badgeStyle = 'bg-sky-50 text-sky-800 border-sky-300';
                                                    $label = 'Menunggu Validasi Kasir';
                                                } elseif ($status === 'menunggu_acc_desain') {
                                                    $badgeStyle = 'bg-indigo-50 text-indigo-800 border-indigo-300';
                                                    $label = 'Menunggu ACC Desain';
                                                } elseif ($status === 'proses_cetak') {
                                                    $badgeStyle = 'bg-blue-50 text-blue-800 border-blue-300';
                                                    $label = 'Sedang Dicetak';
                                                } elseif (in_array($status, ['selesai', 'siap_diambil'])) {
                                                    $badgeStyle = 'bg-emerald-50 text-emerald-800 border-emerald-300';
                                                    $label = 'Siap Diambil / Selesai';
                                                } elseif ($status === 'sedang_dikirim') {
                                                    $badgeStyle = 'bg-cyan-50 text-cyan-800 border-cyan-300';
                                                    $label = 'Sedang Dikirim Kurir';
                                                } elseif ($status === 'dibatalkan') {
                                                    $badgeStyle = 'bg-rose-50 text-rose-800 border-rose-300';
                                                    $label = 'Dibatalkan';
                                                }
                                            @endphp

                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-sm text-[11px] font-bold border {{ $badgeStyle }}">
                                                <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                                {{ $label }}
                                            </span>
                                        </td>

                                        <!-- Tombol Aksi Detail / Bayar -->
                                        <td class="px-5 py-4 whitespace-nowrap text-center">
                                            <a href="{{ route('member.order.detail', $order->id) }}"
                                               class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-cyan-50 text-cyan-700 hover:text-cyan-800 text-xs font-bold rounded-sm border border-cyan-300 shadow-2xs transition-all">
                                                <span>Detail / Bayar</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7m0 0l-7 7m7-7H3"/>
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Petunjuk Pembayaran & Bantuan -->
            <div class="bg-white p-6 rounded-lg border border-slate-200 shadow-xs">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-900">Petunjuk Pembayaran Transfer Manual</h4>
                        <p class="text-xs text-slate-500 mt-1 max-w-2xl leading-relaxed">
                            Pembayaran pesanan dilakukan melalui transfer bank ke rekening resmi CV Media Perkasa. Setelah transfer, kirimkan bukti bayar ke WhatsApp Kasir (0811-5452-022) dengan mencantumkan Nomor Resi Anda agar kasir dapat memverifikasi mutasi bank dan langsung memproses cetak.
                        </p>
                    </div>
                    <a href="https://wa.me/628115452022" target="_blank"
                       class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-md border border-emerald-700 shadow-xs transition-all flex-shrink-0">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        <span>Konfirmasi ke Kasir</span>
                    </a>
                </div>
            </div>

        </main>
    </div>

    <!-- ================================================================= -->
    <!-- MODAL DETAIL & PETUNJUK BAYAR PESANAN                             -->
    <!-- ================================================================= -->
    <div id="modalDetail" class="fixed inset-0 z-50 hidden bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-lg shadow-xl border border-slate-200 overflow-hidden transform transition-all">
            <!-- Header Modal -->
            <div class="bg-slate-900 px-6 py-4 flex items-center justify-between border-b border-slate-800">
                <div>
                    <h3 class="text-sm font-bold text-white tracking-wide">Rincian Pembayaran & Pesanan</h3>
                    <p class="text-[11px] text-cyan-400 font-mono mt-0.5" id="modalResi">INV-XXXX</p>
                </div>
                <button type="button" onclick="tutupDetailModal()" class="text-slate-400 hover:text-white p-1 rounded-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Isi Modal -->
            <div class="p-6 space-y-4">
                <!-- Info Ringkas -->
                <div class="bg-slate-50 p-4 rounded-md border border-slate-200 space-y-2">
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-500 font-medium">Produk:</span>
                        <span class="font-bold text-slate-800" id="modalProduk">-</span>
                    </div>
                    <div class="flex justify-between text-xs">
                        <span class="text-slate-500 font-medium">Status Saat Ini:</span>
                        <span class="font-bold text-cyan-700" id="modalStatus">-</span>
                    </div>
                    <div class="flex justify-between text-xs pt-2 border-t border-slate-200">
                        <span class="text-slate-700 font-bold">Total Tagihan:</span>
                        <span class="font-black text-base text-cyan-600" id="modalTotal">-</span>
                    </div>
                </div>

                <!-- Info Rekening Bank -->
                <div class="border border-slate-200 rounded-md p-4 bg-white">
                    <p class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">Rekening Resmi CV Media Perkasa Batam:</p>
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-sm border border-slate-200">
                            <div>
                                <span class="font-bold text-slate-900 block">Bank Mandiri</span>
                                <span class="text-[11px] text-slate-500">a.n. CV MEDIA PERKASA</span>
                            </div>
                            <span class="font-mono font-bold text-sm text-slate-900 tracking-wider">109-00-1829384-1</span>
                        </div>
                        <div class="flex items-center justify-between p-2.5 bg-slate-50 rounded-sm border border-slate-200">
                            <div>
                                <span class="font-bold text-slate-900 block">Bank BCA</span>
                                <span class="text-[11px] text-slate-500">a.n. CV MEDIA PERKASA</span>
                            </div>
                            <span class="font-mono font-bold text-sm text-slate-900 tracking-wider">821-092-4411</span>
                        </div>
                    </div>
                </div>

                <div class="p-3 bg-amber-50 border border-amber-200 rounded-md text-[11px] text-amber-800">
                    💡 <strong>Tips Cepat:</strong> Setelah transfer, klik tombol di bawah untuk membuka WhatsApp Kasir. Sertakan tangkapan layar (screenshot) bukti transfer Anda.
                </div>
            </div>

            <!-- Footer Modal -->
            <div class="bg-slate-50 px-6 py-3.5 border-t border-slate-200 flex items-center justify-end gap-2.5">
                <button type="button"
                        onclick="tutupDetailModal()"
                        class="px-4 py-2 text-xs font-bold text-slate-600 hover:text-slate-800 bg-white border border-slate-300 rounded-sm">
                    Tutup
                </button>
                <a id="btnKonfirmasiWA"
                   href="#"
                   target="_blank"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-sm shadow-xs transition-all">
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>Kirim Bukti ke WhatsApp</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Script Modal -->
    <script>
        function bukaDetailModal(resi, produk, total, status, bukti) {
            document.getElementById('modalResi').innerText = resi;
            document.getElementById('modalProduk').innerText = produk;
            document.getElementById('modalTotal').innerText = total;
            document.getElementById('modalStatus').innerText = status;

            const pesanWA = "Halo Kasir Media Perkasa, saya ingin konfirmasi pembayaran untuk pesanan:\n"
                          + "Nomor Resi: " + resi + "\n"
                          + "Produk: " + produk + "\n"
                          + "Total: " + total + "\n\n"
                          + "Berikut saya lampirkan bukti transfernya. Mohon dicek. Terima kasih!";
            
            document.getElementById('btnKonfirmasiWA').href = "https://wa.me/628115452022?text=" + encodeURIComponent(pesanWA);

            document.getElementById('modalDetail').classList.remove('hidden');
        }

        function tutupDetailModal() {
            document.getElementById('modalDetail').classList.add('hidden');
        }

        // Close on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                tutupDetailModal();
            }
        });
    </script>

</body>
</html>
