<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Admin - CV Media Perkasa</title>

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

        /* CSS Khusus Cetak / Ekspor Laporan */
        @media print {
            aside, header, .print-hide, .print\:hidden {
                display: none !important;
            }
            body, html {
                background-color: #ffffff !important;
                color: #0f172a !important;
                height: auto !important;
            }
            .print-container {
                padding: 0 !important;
                margin: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            .print-header {
                display: block !important;
                margin-bottom: 24px !important;
                padding-bottom: 16px !important;
                border-bottom: 2px solid #0f172a !important;
            }
            table {
                width: 100% !important;
                border-collapse: collapse !important;
            }
            th, td {
                border: 1px solid #cbd5e1 !important;
                padding: 6px 10px !important;
                font-size: 10px !important;
            }
            th {
                background-color: #f1f5f9 !important;
                color: #0f172a !important;
            }
            .action-col {
                display: none !important;
            }
        }
        .print-header {
            display: none;
        }
    </style>
</head>
<body class="h-full text-slate-800 antialiased flex">

    <!-- Sidebar Gelap (Kiri) -->
    <aside class="w-64 bg-slate-900 text-slate-300 flex-shrink-0 flex flex-col justify-between border-r border-slate-800 min-h-screen print:hidden">
        <div>
            <!-- Brand Header -->
            <div class="h-20 flex items-center gap-3 px-6 border-b border-slate-800">
                <img src="{{ asset('images/Logo.png') }}" alt="Logo Media Perkasa" class="w-9 h-9 object-contain">
                <div>
                    <h1 class="text-base font-extrabold text-white tracking-wide">MEDIA PERKASA</h1>
                    <span class="text-[10px] uppercase tracking-wider font-semibold text-cyan-400">Portal Admin</span>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1.5 font-medium text-sm">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md bg-cyan-500/10 text-cyan-400 font-semibold border border-cyan-500/20 transition-colors">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M3 14h18m-9-4v8m-7 4h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>Daftar Pesanan</span>
                </a>

                <a href="{{ route('produk.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-slate-400 hover:text-slate-200 hover:bg-slate-800/70 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span>Manajemen Produk</span>
                </a>

                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-slate-400 hover:text-slate-200 hover:bg-slate-800/70 transition-colors">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Pengaturan Toko</span>
                </a>

                <a href="{{ url('/') }}" target="_blank" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-slate-400 hover:text-slate-200 hover:bg-slate-800/70 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span>Lihat Web Pemesan</span>
                </a>
            </nav>
        </div>

        <!-- User Profile Card di Bawah Sidebar -->
        <div class="p-4 border-t border-slate-800 m-3 bg-slate-800/40 rounded-sm border border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-sm bg-cyan-600 text-white flex items-center justify-center font-bold text-sm">
                    MP
                </div>
                <div class="overflow-hidden">
                    <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name ?? 'Media Perkasa' }}</p>
                    <span class="inline-flex items-center gap-1.5 text-[11px] text-cyan-400 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        Admin / Pemilik
                    </span>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="w-full mt-4">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm font-medium text-red-400 bg-slate-800/50 rounded-sm hover:bg-slate-800 hover:text-red-300 transition-colors border border-slate-700 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar dari Akun
                </button>
            </form>
        </div>
    </aside>

    <!-- Area Konten (Kanan) -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto print-container">
        <!-- Topbar Header -->
        <header class="bg-white border-b border-gray-200 sticky top-0 z-30 px-6 sm:px-8 py-4 flex items-center justify-between shadow-xs print:hidden">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Dasbor Pengelolaan Pesanan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola seluruh pesanan pelanggan yang masuk dari website CV Media Perkasa.</p>
            </div>

            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 rounded-sm text-xs font-semibold text-slate-600 border border-gray-200">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    {{ now()->translatedFormat('l, d F Y') }}
                </span>
            </div>
        </header>

        <!-- Main Body Content -->
        <main class="p-6 sm:p-8 space-y-6">

            <!-- Kop Cetak Laporan (Hanya Tampil Saat Print) -->
            <div class="print-header">
                <div class="flex items-center justify-between pb-3">
                    <div>
                        <h1 class="text-xl font-black text-slate-900 tracking-wider">CV MEDIA PERKASA BATAM</h1>
                        <p class="text-xs text-slate-600 font-medium">Layanan Digital Printing, Sablon & Advertising Outdoor/Indoor</p>
                        <p class="text-[11px] text-slate-500">Workshop: Kota Batam, Kepulauan Riau | Telp/WA: 0811-5452-022</p>
                    </div>
                    <div class="text-right">
                        <span class="px-2.5 py-1 bg-slate-100 text-slate-800 text-xs font-bold uppercase rounded-sm border border-slate-300">
                            Rekapitulasi Penjualan
                        </span>
                        <p class="text-[11px] text-slate-500 font-mono mt-1">Dicetak: {{ now()->translatedFormat('d F Y, H:i') }} WIB</p>
                    </div>
                </div>
                <div class="grid grid-cols-4 gap-2 pt-2 text-[11px] text-slate-700 bg-slate-50 p-2 border border-slate-200">
                    <div>Total Pesanan: <strong>{{ $totalPesanan }}</strong></div>
                    <div>Menunggu Bayar: <strong>{{ $menunggu }}</strong></div>
                    <div>Sedang Diproses: <strong>{{ $sedangDiproses }}</strong></div>
                    <div>Total Transaksi: <strong>Rp {{ number_format($nilaiTransaksi, 0, ',', '.') }}</strong></div>
                </div>
            </div>

            <!-- 1. METRIC STATS OVERVIEW DINAMIS -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 print:hidden">
                <!-- Card 1: Total Pesanan -->
                <div class="bg-white p-5 rounded-md border border-gray-200 shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Pesanan</p>
                        <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($totalPesanan) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-700 border border-cyan-100 flex items-center justify-center font-bold text-xl">
                        📦
                    </div>
                </div>

                <!-- Card 2: Menunggu Konfirmasi -->
                <div class="bg-white p-5 rounded-md border border-gray-200 shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-amber-700 uppercase tracking-wider">Menunggu</p>
                        <h3 class="text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($menunggu) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-sm bg-amber-50 text-amber-700 border border-amber-100 flex items-center justify-center font-bold text-xl">
                        ⏳
                    </div>
                </div>

                <!-- Card 3: Proses Cetak -->
                <div class="bg-white p-5 rounded-md border border-gray-200 shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-sky-700 uppercase tracking-wider">Sedang Diproses</p>
                        <h3 class="text-2xl font-extrabold text-slate-900 mt-1">
                            {{ number_format($sedangDiproses) }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-sm bg-sky-50 text-sky-700 border border-sky-100 flex items-center justify-center font-bold text-xl">
                        ⚙️
                    </div>
                </div>

                <!-- Card 4: Total Nilai Transaksi -->
                <div class="bg-white p-5 rounded-md border border-gray-200 shadow-xs flex items-center justify-between">
                    <div>
                        <p class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Nilai Transaksi</p>
                        <h3 class="text-xl font-sans font-extrabold tracking-tight text-cyan-600 mt-1">
                            Rp {{ number_format($nilaiTransaksi, 0, ',', '.') }}
                        </h3>
                    </div>
                    <div class="w-12 h-12 rounded-sm bg-emerald-50 text-emerald-700 border border-emerald-100 flex items-center justify-center font-bold text-xl">
                        💰
                    </div>
                </div>
            </div>

            <!-- 2 & 3. TABEL DATA PESANAN + FITUR FILTER & CETAK LAPORAN -->
            <div class="bg-white border border-gray-200 rounded-md shadow-xs overflow-hidden">
                <!-- Card Header -->
                <div class="px-6 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50/50 print:hidden">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Daftar Seluruh Pesanan</h3>
                        <p class="text-xs text-slate-500">Menampilkan pesanan yang masuk melalui website CV Media Perkasa.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <!-- Tombol Cetak Laporan Penjualan -->
                        <button type="button"
                                onclick="window.print()"
                                class="inline-flex items-center gap-2 px-3.5 py-2 bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs rounded-sm border border-slate-300 shadow-xs transition-colors cursor-pointer">
                            <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            <span>Cetak Laporan</span>
                        </button>

                        <span class="px-3 py-2 rounded-sm bg-cyan-50 text-cyan-800 text-xs font-bold border border-cyan-200">
                            {{ $orders->count() }} Data Ditemukan
                        </span>
                    </div>
                </div>

                <!-- Form Filter & Pencarian Pesanan -->
                <div class="p-4 sm:p-5 border-b border-gray-200 bg-white print:hidden">
                    <form action="{{ route('admin.dashboard') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <!-- Input Pencarian Resi / Nama -->
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </span>
                            <input type="text"
                                   name="search"
                                   value="{{ request('search') }}"
                                   placeholder="Cari berdasarkan No. Resi atau Nama Pelanggan..."
                                   class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-300 rounded-sm text-xs font-medium text-slate-800 placeholder-slate-400 focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                        </div>

                        <!-- Dropdown Filter Status -->
                        <div class="w-full sm:w-60">
                            <select name="status"
                                    class="w-full px-3 py-2.5 bg-slate-50 border border-slate-300 rounded-sm text-xs font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                                <option value="semua" {{ request('status') === 'semua' || !request('status') ? 'selected' : '' }}>
                                    Semua Status Pesanan
                                </option>
                                <option value="menunggu_pembayaran" {{ request('status') === 'menunggu_pembayaran' ? 'selected' : '' }}>
                                    ⏳ Menunggu Pembayaran
                                </option>
                                <option value="menunggu_validasi_bayar" {{ request('status') === 'menunggu_validasi_bayar' ? 'selected' : '' }}>
                                    🔍 Menunggu Validasi Kasir
                                </option>
                                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>
                                    🖨️ Sedang Diproses Cetak
                                </option>
                                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>
                                    ✅ Selesai
                                </option>
                            </select>
                        </div>

                        <!-- Tombol Filter & Reset -->
                        <div class="flex items-center gap-2">
                            <button type="submit"
                                    class="px-4 py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-xs rounded-sm border border-cyan-700 shadow-xs transition-colors flex items-center justify-center gap-1.5 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                                </svg>
                                <span>Filter</span>
                            </button>

                            @if(request()->filled('search') || (request()->filled('status') && request('status') !== 'semua'))
                                <a href="{{ route('admin.dashboard') }}"
                                   class="px-3 py-2.5 bg-white hover:bg-slate-100 text-slate-600 font-semibold text-xs rounded-sm border border-slate-300 transition-colors">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                <!-- Table Wrapper -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 text-xs font-bold uppercase tracking-wider border-b border-gray-200">
                            <tr>
                                <th scope="col" class="px-6 py-4">Tanggal</th>
                                <th scope="col" class="px-6 py-4">Nomor Resi</th>
                                <th scope="col" class="px-6 py-4">Nama Pelanggan</th>
                                <th scope="col" class="px-6 py-4">No WA</th>
                                <th scope="col" class="px-6 py-4">Total Harga</th>
                                <th scope="col" class="px-6 py-4">Status</th>
                                <th scope="col" class="px-6 py-4 text-right action-col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($orders as $order)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <!-- Tanggal -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="font-semibold text-slate-800">{{ $order->created_at->format('d M Y') }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">{{ $order->created_at->format('H:i') }} WIB</div>
                                    </td>

                                    <!-- Nomor Resi -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="font-mono text-xs font-bold bg-slate-100 text-slate-700 px-2.5 py-1 rounded-sm border border-gray-200">
                                            {{ $order->nomor_resi }}
                                        </span>
                                    </td>

                                    <!-- Nama Pelanggan & Alamat -->
                                    <td class="px-6 py-4">
                                        <div class="font-bold text-slate-900">{{ $order->nama_pelanggan }}</div>
                                        <div class="text-xs text-slate-500 truncate max-w-xs" title="{{ $order->alamat_pengiriman }}">
                                            📍 {{ $order->alamat_pengiriman }}
                                        </div>
                                    </td>

                                    <!-- No WA -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $order->no_wa)) }}" target="_blank"
                                           class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-800 bg-emerald-50 hover:bg-emerald-100 px-2.5 py-1 rounded-sm border border-emerald-200 transition-colors">
                                            <svg class="w-3.5 h-3.5 text-emerald-600 fill-current" viewBox="0 0 24 24">
                                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                            </svg>
                                            <span class="font-mono">{{ $order->no_wa }}</span>
                                        </a>
                                    </td>

                                    <!-- Total Harga -->
                                    <td class="px-6 py-4 whitespace-nowrap font-sans font-extrabold tracking-tight text-cyan-600">
                                        Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                    </td>

                                    <!-- Status Badge (Solid Bersih, Sesuai Standar Antislop) -->
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($order->status === 'menunggu_pembayaran' || $order->status === 'menunggu')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                                Menunggu Bayar
                                            </span>
                                        @elseif($order->status === 'menunggu_validasi_bayar' || $order->status === 'menunggu_validasi' || $order->status === 'verifikasi')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-200">
                                                Validasi Bayar
                                            </span>
                                        @elseif($order->status === 'menunggu_acc_desain')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-semibold bg-purple-100 text-purple-800 border border-purple-200">
                                                Menunggu ACC
                                            </span>
                                        @elseif($order->status === 'diproses' || $order->status === 'proses_cetak')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-semibold bg-cyan-100 text-cyan-800 border border-cyan-200">
                                                Diproses Cetak
                                            </span>
                                        @elseif($order->status === 'siap_diambil')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-semibold bg-teal-100 text-teal-800 border border-teal-200">
                                                Siap Diambil
                                            </span>
                                        @elseif($order->status === 'selesai' || $order->status === 'sedang_dikirim')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                Selesai
                                            </span>
                                        @elseif($order->status === 'dibatalkan')
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                                Dibatalkan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-sm text-xs font-semibold bg-gray-100 text-gray-800 border border-gray-200">
                                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Kolom Aksi -->
                                    <td class="px-6 py-4 whitespace-nowrap text-right action-col">
                                        <a href="{{ route('admin.orders.show', $order->id) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-sm bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-xs shadow-xs border border-cyan-700 transition-colors">
                                            <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            <span>Kelola Pesanan</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-12 text-center">
                                        <div class="max-w-xs mx-auto flex flex-col items-center">
                                            <div class="w-14 h-14 rounded-md bg-gray-100 text-gray-400 flex items-center justify-center text-2xl mb-3">
                                                📭
                                            </div>
                                            <h4 class="text-base font-bold text-slate-800">Tidak Ada Pesanan Ditemukan</h4>
                                            <p class="text-xs text-slate-500 mt-1">Coba sesuaikan kata kunci pencarian atau ubah opsi status filter di atas.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
