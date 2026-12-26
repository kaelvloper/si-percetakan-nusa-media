<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Profil Member - CV Media Perkasa Batam</title>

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
                <!-- Riwayat Pesanan -->
                <a href="{{ route('member.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md text-slate-400 hover:text-slate-200 hover:bg-slate-800/70 transition-all">
                    <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                <!-- Pengaturan Profil (Aktif) -->
                <a href="{{ route('member.profile') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-md bg-cyan-500/10 text-cyan-400 font-semibold border border-cyan-500/20 shadow-xs transition-all">
                    <svg class="w-5 h-5 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    <span class="text-cyan-600">Pengaturan Profil</span>
                </div>
                <h2 class="text-lg font-extrabold text-slate-900 tracking-tight">Pengaturan Profil & Akun</h2>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('member.dashboard') }}"
                   class="inline-flex items-center gap-2 px-3.5 py-2 bg-slate-50 hover:bg-slate-100 text-slate-700 font-semibold text-xs rounded-sm border border-slate-300 shadow-xs transition-all">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali ke Dasbor</span>
                </a>
            </div>
        </header>

        <!-- Main Body Content -->
        <main class="p-6 sm:p-8 space-y-6">

            <!-- Flash Message Berhasil -->
            @if (session('success'))
                <div class="p-4 rounded-sm bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-3 shadow-xs">
                    <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <span class="font-bold">Berhasil:</span> {{ session('success') }}
                    </div>
                </div>
            @endif

            <!-- Banner Ringkas Identitas Member -->
            <div class="bg-slate-900 text-white p-5 rounded-sm border border-slate-800 shadow-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="w-12 h-12 rounded-full object-cover border-2 border-cyan-500 shadow-sm flex-shrink-0 bg-slate-800">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-bold text-white">{{ $user->name }}</h3>
                            <span class="px-2 py-0.5 rounded-sm bg-cyan-500/20 text-cyan-300 border border-cyan-500/30 text-[10px] font-bold uppercase tracking-wider">
                                Member
                            </span>
                        </div>
                        <p class="text-xs text-slate-300 mt-0.5">{{ $user->email }} • Terdaftar sejak {{ $user->created_at ? $user->created_at->translatedFormat('d F Y') : '-' }}</p>
                    </div>
                </div>
                <div class="text-xs text-slate-400">
                    CV Media Perkasa Workshop • Batam Centre
                </div>
            </div>

            <!-- Grid Dua Kolom (Data Diri & Keamanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

                <!-- ============================================================= -->
                <!-- KOLOM KIRI: DATA DIRI & ALAMAT PENGIRIMAN                     -->
                <!-- ============================================================= -->
                <div class="bg-white rounded-sm border border-slate-200 shadow-xs p-6 space-y-6">
                    <div class="border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center border border-cyan-100">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Data Diri & Alamat Pengiriman</h3>
                                <p class="text-xs text-slate-500">Kelola identitas kontak dan lokasi tujuan pengiriman kurir lokal Batam.</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('member.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="hidden" name="action_type" value="profile">

                        <!-- Komponen Kelola Foto Profil -->
                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-sm">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">
                                Foto Profil
                            </label>
                            
                            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-4">
                                <!-- Pratinjau Foto Profil Bulat -->
                                <div class="relative shrink-0">
                                    <img id="avatarPreview" 
                                         src="{{ $user->avatar_url }}" 
                                         alt="{{ $user->name }}" 
                                         class="w-20 h-20 rounded-full object-cover border-2 border-cyan-600 shadow-sm bg-white">
                                    @if($user->avatar)
                                        <span class="absolute bottom-0 right-0 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full" title="Foto profil kustom aktif"></span>
                                    @endif
                                </div>

                                <!-- Kontrol Upload & Tombol Hapus -->
                                <div class="flex-1 w-full space-y-2 text-center sm:text-left">
                                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                        <label for="avatarInput" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-white hover:bg-slate-100 text-slate-700 text-xs font-bold rounded-sm border border-slate-300 shadow-xs cursor-pointer transition-colors">
                                            <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                            <span>Ganti Foto Profil</span>
                                        </label>
                                        <input type="file" 
                                               id="avatarInput" 
                                               name="avatar" 
                                               accept="image/jpeg,image/png,image/jpg,image/webp" 
                                               class="hidden">

                                        @if($user->avatar)
                                            <button type="submit" 
                                                    form="deleteAvatarForm" 
                                                    onclick="return confirm('Apakah Anda yakin ingin menghapus foto profil dan kembali ke avatar inisial?')" 
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-rose-50 text-rose-600 hover:text-rose-700 text-xs font-bold rounded-sm border border-rose-200 shadow-xs transition-colors cursor-pointer">
                                                <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                <span>Hapus Foto</span>
                                            </button>
                                        @endif
                                    </div>

                                    <p class="text-[11px] text-slate-500 leading-normal">
                                        Format JPG, PNG, atau WEBP (maks. 2MB). Foto akan dipotong menjadi lingkaran rasio 1:1.
                                    </p>
                                    @error('avatar')
                                        <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Nama Lengkap -->
                        <div>
                            <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $user->name) }}"
                                   required
                                   class="w-full text-xs font-medium px-3.5 py-2.5 bg-white border @error('name') border-rose-400 @else border-slate-300 @enderror rounded-sm focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-slate-900 transition-colors"
                                   placeholder="Contoh: Budi Santoso">
                            @error('name')
                                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alamat Email (Read-Only) -->
                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Alamat Email Akun
                            </label>
                            <input type="email"
                                   id="email"
                                   value="{{ $user->email }}"
                                   disabled
                                   class="w-full text-xs font-medium px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-sm text-slate-500 cursor-not-allowed">
                            <p class="text-[11px] text-slate-400 mt-1">Alamat email terdaftar digunakan sebagai identitas login utama akun Anda.</p>
                        </div>

                        <!-- Nomor WhatsApp -->
                        <div>
                            <label for="no_wa" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Nomor WhatsApp Aktif
                            </label>
                            <input type="text"
                                   id="no_wa"
                                   name="no_wa"
                                   value="{{ old('no_wa', $user->no_wa) }}"
                                   class="w-full text-xs font-mono font-medium px-3.5 py-2.5 bg-white border @error('no_wa') border-rose-400 @else border-slate-300 @enderror rounded-sm focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-slate-900 transition-colors"
                                   placeholder="Contoh: 081234567890">
                            <p class="text-[11px] text-slate-500 mt-1">Nomor ini digunakan kasir untuk notifikasi invoice dan koordinasi draf cetak.</p>
                            @error('no_wa')
                                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Alamat Utama Pengiriman Area Batam -->
                        <div>
                            <label for="alamat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Alamat Pengiriman Utama (Area Batam)
                            </label>
                            <textarea id="alamat"
                                      name="alamat"
                                      rows="4"
                                      class="w-full text-xs font-medium px-3.5 py-2.5 bg-white border @error('alamat') border-rose-400 @else border-slate-300 @enderror rounded-sm focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-slate-900 transition-colors"
                                      placeholder="Tuliskan nama jalan, nama kompleks perumahan / ruko, blok, nomor bangunan, RT/RW, kelurahan, dan kecamatan di Kota Batam...">{{ old('alamat', $user->alamat) }}</textarea>
                            <p class="text-[11px] text-slate-500 mt-1">Alamat ini akan otomatis dicantumkan saat Anda memilih opsi pengiriman via kurir lokal Batam.</p>
                            @error('alamat')
                                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tombol Simpan -->
                        <div class="pt-2">
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-xs rounded-sm border border-cyan-700 shadow-xs transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Simpan Perubahan Data</span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ============================================================= -->
                <!-- KOLOM KANAN: KEAMANAN & GANTI KATA SANDI                      -->
                <!-- ============================================================= -->
                <div class="bg-white rounded-sm border border-slate-200 shadow-xs p-6 space-y-6">
                    <div class="border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-sm bg-slate-100 text-slate-700 flex items-center justify-center border border-slate-200">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-900">Keamanan Akun</h3>
                                <p class="text-xs text-slate-500">Ganti kata sandi secara berkala untuk menjaga keamanan akses portal pesanan Anda.</p>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('member.profile.update') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="action_type" value="password">

                        <!-- Kata Sandi Saat Ini -->
                        <div>
                            <label for="current_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Kata Sandi Saat Ini <span class="text-rose-500">*</span>
                            </label>
                            <input type="password"
                                   id="current_password"
                                   name="current_password"
                                   required
                                   class="w-full text-xs font-medium px-3.5 py-2.5 bg-white border @error('current_password') border-rose-400 @else border-slate-300 @enderror rounded-sm focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-slate-900 transition-colors"
                                   placeholder="Masukkan kata sandi lama Anda">
                            @error('current_password')
                                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kata Sandi Baru -->
                        <div>
                            <label for="new_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Kata Sandi Baru <span class="text-rose-500">*</span>
                            </label>
                            <input type="password"
                                   id="new_password"
                                   name="new_password"
                                   required
                                   class="w-full text-xs font-medium px-3.5 py-2.5 bg-white border @error('new_password') border-rose-400 @else border-slate-300 @enderror rounded-sm focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-slate-900 transition-colors"
                                   placeholder="Minimal 8 karakter">
                            @error('new_password')
                                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Konfirmasi Kata Sandi Baru -->
                        <div>
                            <label for="new_password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Ulangi Kata Sandi Baru <span class="text-rose-500">*</span>
                            </label>
                            <input type="password"
                                   id="new_password_confirmation"
                                   name="new_password_confirmation"
                                   required
                                   class="w-full text-xs font-medium px-3.5 py-2.5 bg-white border border-slate-300 rounded-sm focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 text-slate-900 transition-colors"
                                   placeholder="Ketik ulang kata sandi baru">
                        </div>

                        <!-- Kotak Informasi Standar Keamanan -->
                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-sm text-xs text-slate-600 flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-slate-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div class="space-y-0.5 text-[11px] leading-relaxed">
                                <span class="font-bold text-slate-800">Petunjuk Kata Sandi:</span>
                                <p>Gunakan kombinasi minimal 8 karakter dengan huruf kapital, huruf kecil, dan angka untuk menjaga privasi transaksi pemesanan percetakan Anda.</p>
                            </div>
                        </div>

                        <!-- Tombol Perbarui Kata Sandi -->
                        <div class="pt-2">
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-sm border border-slate-900 shadow-xs transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                                <span>Perbarui Kata Sandi</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </main>
    </div>

    <!-- Form Hapus Foto Profil (Ditempatkan di luar form utama untuk mencegah nested form) -->
    @if($user->avatar)
        <form id="deleteAvatarForm" action="{{ route('member.profile.avatar.delete') }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const avatarInput = document.getElementById('avatarInput');
            const avatarPreview = document.getElementById('avatarPreview');

            if (avatarInput && avatarPreview) {
                avatarInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            avatarPreview.src = event.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
</body>
</html>
