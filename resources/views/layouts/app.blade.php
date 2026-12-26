<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Media Perkasa - Layanan Percetakan & Digital Printing')</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Vite Directives -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Livewire Directives -->
    @livewireStyles

    <style>
        [x-cloak] { display: none !important; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        @keyframes pulseSubtle {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.96; transform: scale(1.02); }
        }
        .animate-pulse-subtle {
            animation: pulseSubtle 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased min-h-screen flex flex-col selection:bg-cyan-500 selection:text-white relative">

    <!-- ================================================================= -->
    <!-- NAVBAR UTAMA FULL WIDTH (FLUID SCREEN)                            -->
    <!-- ================================================================= -->
    <header class="w-full bg-white border-b border-slate-200 sticky top-0 z-50">
        <div class="w-full px-6 lg:px-12 py-4 flex items-center justify-between">
            <!-- Logo Media Perkasa di Ujung Kiri -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="flex items-center gap-3.5 group">
                    <img src="{{ asset('images/Logo.png') }}" alt="Logo Media Perkasa" class="h-11 sm:h-12 w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                    <div>
                        <span class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight block">MEDIA PERKASA</span>
                        <span class="block text-xs tracking-widest font-bold text-cyan-600 uppercase -mt-0.5">Digital Printing & Advertising</span>
                    </div>
                </a>
            </div>

            <!-- Menu Navigasi Tengah -->
            <div class="hidden md:flex items-center gap-8 lg:gap-10 font-semibold text-base text-slate-700">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-cyan-600 font-bold' : 'hover:text-cyan-600' }} transition-colors">Beranda</a>
                <a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan') ? 'text-cyan-600 font-bold' : 'hover:text-cyan-600' }} transition-colors">Layanan</a>
                <a href="{{ route('cek-resi') }}" class="{{ request()->routeIs('cek-resi*') ? 'text-cyan-600 font-bold' : 'hover:text-cyan-600' }} transition-colors">Cek Resi</a>
                <a href="{{ route('mulai-pesan') }}" class="px-6 py-2 text-base font-bold text-cyan-700 bg-white rounded-full border-x-2 border-y-0 border-cyan-500 hover:border-cyan-600 hover:text-cyan-800 hover:bg-cyan-50/40 transition-all inline-flex items-center justify-center">
                    Mulai Pesan
                </a>
                <a href="{{ route('keunggulan') }}" class="{{ request()->routeIs('keunggulan') ? 'text-cyan-600 font-bold' : 'hover:text-cyan-600' }} transition-colors">Keunggulan</a>
                <a href="{{ route('info-lokasi') }}" class="{{ request()->routeIs('info-lokasi') ? 'text-cyan-600 font-bold' : 'hover:text-cyan-600' }} transition-colors">Info & Lokasi</a>
            </div>

            <!-- Tombol Akses di Ujung Kanan & Hamburger Mobile -->
            <div class="flex items-center gap-3 sm:gap-4">
                <div class="hidden md:flex items-center">
                    @auth
                        <!-- Dropdown Avatar Pengguna Bulat (Alpine.js) -->
                        <div class="relative" x-data="{ open: false }">
                            <button type="button" 
                                    @click="open = !open" 
                                    @click.outside="open = false"
                                    class="flex items-center gap-2.5 focus:outline-none cursor-pointer group"
                                    title="Menu Akun">
                                <img src="{{ auth()->user()->avatar_url }}" 
                                     alt="{{ auth()->user()->name }}" 
                                     class="w-10 h-10 rounded-full object-cover border border-slate-300 shadow-sm group-hover:border-cyan-500 transition-colors bg-white">
                                <svg class="w-4 h-4 text-slate-500 group-hover:text-cyan-600 transition-transform duration-200" 
                                     :class="open ? 'rotate-180' : ''" 
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- Menu Dropdown Melayang (Floating Card Flat Corporate) -->
                            <div x-show="open" 
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-2.5 w-60 bg-white rounded-sm border border-slate-200 shadow-lg py-1.5 z-50 text-slate-800">
                                
                                <!-- Info Singkat User -->
                                <div class="px-4 py-3 border-b border-slate-100 flex items-center gap-3">
                                    <img src="{{ auth()->user()->avatar_url }}" 
                                         alt="{{ auth()->user()->name }}" 
                                         class="w-9 h-9 rounded-full object-cover border border-slate-200 shrink-0">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                                        <p class="text-[11px] text-slate-500 truncate">{{ auth()->user()->email }}</p>
                                        <span class="inline-block mt-0.5 px-1.5 py-0.2 text-[9px] font-bold uppercase rounded-xs {{ auth()->user()->role === 'admin' ? 'bg-cyan-100 text-cyan-800' : 'bg-slate-100 text-slate-700' }}">
                                            {{ auth()->user()->role === 'admin' ? 'Admin' : 'Member' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Opsi Menu Navigasi -->
                                <div class="py-1">
                                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'pemilik')
                                        <a href="{{ route('admin.dashboard') }}" 
                                           class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-cyan-700 transition-colors">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                                            </svg>
                                            <span>Dasbor Admin</span>
                                        </a>
                                    @else
                                        <a href="{{ route('member.dashboard') }}" 
                                           class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-cyan-700 transition-colors">
                                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                            </svg>
                                            <span>Dasbor Saya</span>
                                        </a>
                                    @endif

                                    <!-- Cek Profil -->
                                    <a href="{{ route('member.profile') }}" 
                                       class="flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 hover:text-cyan-700 transition-colors">
                                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        <span>Cek Profil</span>
                                    </a>
                                </div>

                                <!-- Log Out / Keluar (Form POST) -->
                                <div class="border-t border-slate-100 pt-1">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" 
                                                class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 hover:text-rose-700 transition-colors text-left cursor-pointer">
                                            <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                            </svg>
                                            <span>Log Out / Keluar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-6 py-2.5 text-base font-bold text-white bg-cyan-600 rounded-sm hover:bg-cyan-700 transition-colors shadow-xs">Masuk Member</a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex items-center md:hidden">
                    <button type="button" onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" aria-label="Toggle Menu"
                            class="p-2.5 rounded-sm border border-slate-300 text-slate-700 hover:text-cyan-600 hover:border-cyan-500 focus:outline-hidden">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 bg-white px-6 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block py-2 text-base font-semibold {{ request()->routeIs('home') ? 'text-cyan-600 font-bold' : 'text-slate-700 hover:text-cyan-600' }}">Beranda</a>
            <a href="{{ route('layanan') }}" class="block py-2 text-base font-semibold {{ request()->routeIs('layanan') ? 'text-cyan-600 font-bold' : 'text-slate-700 hover:text-cyan-600' }}">Layanan</a>
            <a href="{{ route('cek-resi') }}" class="block py-2 text-base font-semibold {{ request()->routeIs('cek-resi*') ? 'text-cyan-600 font-bold' : 'text-slate-700 hover:text-cyan-600' }}">Cek Resi</a>
            <a href="{{ route('mulai-pesan') }}" class="px-6 py-2 text-base font-bold text-cyan-700 bg-white rounded-full border-x-2 border-y-0 border-cyan-500 hover:border-cyan-600 hover:text-cyan-800 hover:bg-cyan-50/40 transition-all flex items-center justify-center text-center">
                Mulai Pesan
            </a>
            <a href="{{ route('keunggulan') }}" class="block py-2 text-base font-semibold {{ request()->routeIs('keunggulan') ? 'text-cyan-600 font-bold' : 'text-slate-700 hover:text-cyan-600' }}">Keunggulan</a>
            <a href="{{ route('info-lokasi') }}" class="block py-2 text-base font-semibold {{ request()->routeIs('info-lokasi') ? 'text-cyan-600 font-bold' : 'text-slate-700 hover:text-cyan-600' }}">Info & Lokasi</a>
            <div class="pt-3 border-t border-slate-100">
                @auth
                    <div class="flex items-center gap-3 p-2 bg-slate-50 rounded-sm border border-slate-200 mb-3">
                        <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-300">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                        </div>
                    </div>
                    <div class="space-y-1.5">
                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'pemilik')
                            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 rounded-sm">Dasbor Admin</a>
                        @else
                            <a href="{{ route('member.dashboard') }}" class="block px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 rounded-sm">Dasbor Saya</a>
                        @endif
                        <a href="{{ route('member.profile') }}" class="block px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 rounded-sm">Cek Profil</a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50 rounded-sm">
                                Keluar dari Akun
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="block text-center px-6 py-2.5 text-base font-bold text-white bg-cyan-600 rounded-sm hover:bg-cyan-700 transition-colors shadow-xs">Masuk Member</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Konten Halaman Dinamis -->
    <main class="min-h-screen flex-grow bg-gradient-to-b from-slate-100 via-cyan-50/30 to-slate-100 text-slate-800">
        @yield('content')
    </main>

    <!-- ================================================================= -->
    <!-- FOOTER ELEGAN (NAVY PEKAT BG-SLATE-950 + TEKS GRAY-300)           -->
    <!-- ================================================================= -->
    <footer class="bg-slate-950 text-gray-300 pt-16 pb-12 border-t border-slate-800">
        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 pb-12 border-b border-slate-800">
                <!-- Kolom 1: Tentang Media Perkasa -->
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ asset('images/Logo.png') }}" alt="Logo Media Perkasa" class="h-10 w-auto object-contain">
                        <span class="text-xl font-extrabold text-white tracking-wide">MEDIA PERKASA</span>
                    </div>
                    <p class="text-gray-300 text-sm leading-relaxed mb-3">
                        Mitra terpercaya untuk seluruh kebutuhan digital printing, offset, sablon, & media promosi advertising. Cepat, berkualitas, dan bergaransi.
                    </p>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-block px-3 py-1 bg-slate-800 text-slate-300 rounded-sm text-xs font-medium border border-slate-700">
                            Layanan Order Kilat 1 Hari Jadi
                        </span>
                        <a href="{{ route('cek-resi') }}" class="inline-flex items-center gap-1.5 px-3 py-1 bg-cyan-950/80 hover:bg-cyan-900 text-cyan-300 hover:text-white rounded-sm text-xs font-bold border border-cyan-700/60 transition-colors">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <span>Cek Resi Pesanan</span>
                        </a>
                    </div>
                </div>

                <!-- Kolom 2: Kontak Kami -->
                <div>
                    <h4 class="text-white font-bold text-base mb-4 border-b border-slate-800 pb-2">Kontak Kami</h4>
                    @php
                        $waRaw = \App\Models\StoreSetting::get('whatsapp_number', '0811-5452-022');
                        $waClean = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $waRaw));
                        $igHandle = \App\Models\StoreSetting::get('instagram_handle', '@mediaperkasaprinting');
                        $igClean = ltrim($igHandle, '@');
                    @endphp
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-3">
                            <img src="{{ asset('images/WhatsApp.png') }}" alt="WhatsApp" class="w-8 h-8 object-contain shrink-0">
                            <div>
                                <span class="block text-xs text-gray-400 font-medium">Telepon / WhatsApp</span>
                                <a href="https://wa.me/{{ $waClean }}" target="_blank" class="font-semibold text-white hover:text-cyan-400 transition-colors">
                                    {{ $waRaw }}
                                </a>
                            </div>
                        </li>
                        <li class="flex items-center gap-3">
                            <img src="{{ asset('images/Instagram.png') }}" alt="Instagram" class="w-8 h-8 object-contain shrink-0">
                            <div>
                                <span class="block text-xs text-gray-400 font-medium">Instagram</span>
                                <a href="https://instagram.com/{{ $igClean }}" target="_blank" class="font-semibold text-white hover:text-cyan-400 transition-colors">
                                    {{ $igHandle }}
                                </a>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Kolom 3: Jam Operasional -->
                <div>
                    <h4 class="text-white font-bold text-base mb-4 border-b border-slate-800 pb-2">Jam Operasional</h4>
                    <p class="text-gray-300 text-sm leading-relaxed mb-2">
                        <strong class="text-white">Senin - Sabtu:</strong> {{ \App\Models\StoreSetting::get('operational_weekday', '09.00 - 19.00 WIB') }}<br>
                        <strong class="text-white">Minggu:</strong> {{ \App\Models\StoreSetting::get('operational_weekend', '10.00 - 17.00 WIB') }}
                    </p>
                    <div class="mt-3">
                        <a href="{{ route('info-lokasi') }}" class="text-xs text-cyan-400 hover:text-cyan-300 font-semibold underline">
                            Lihat Lokasi Workshop di Google Maps &rarr;
                        </a>
                    </div>
                </div>
            </div>

            <!-- Copyright -->
            <div class="pt-8 text-center text-xs text-gray-400">
                <p>&copy; {{ date('Y') }} Media Perkasa Digital Printing & Advertising. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- ================================================================= -->
    <!-- FLOATING WHATSAPP WIDGET (POJOK KANAN BAWAH)                       -->
    <!-- ================================================================= -->
    @php
        $floatingWa = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', \App\Models\StoreSetting::get('whatsapp_number', '08115452022')));
    @endphp
    <a href="https://wa.me/{{ $floatingWa }}" target="_blank" class="fixed bottom-6 right-6 z-50 flex items-center justify-center w-14 h-14 bg-green-500 rounded-full shadow-lg hover:bg-green-600 transition-all hover:scale-110" aria-label="WhatsApp CS">
        <img src="{{ asset('images/WhatsApp.png') }}" alt="WhatsApp CS" class="w-8 h-8">
    </a>

    @stack('scripts')
    @livewireScripts
</body>
</html>
