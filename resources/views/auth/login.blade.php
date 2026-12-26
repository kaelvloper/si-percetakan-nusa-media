<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Member - CV Media Perkasa</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/Logo.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/Logo.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Directives -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>
<body class="h-full text-slate-800 antialiased selection:bg-cyan-500 selection:text-white">

    <div class="min-h-screen flex flex-col md:flex-row">

        <!-- ============================================================= -->
        <!-- PANEL KIRI: FORM LOGIN (PUTIH BERSIH TANPA BORDER TEBAL)      -->
        <!-- ============================================================= -->
        <div class="w-full md:w-1/2 lg:w-5/12 flex flex-col justify-between p-6 sm:p-10 lg:p-14 bg-white">
            
            <!-- Topbar / Logo Mobile & Link Kembali -->
            <div class="flex items-center justify-between">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 group">
                    <img src="{{ asset('images/Logo.png') }}" alt="Logo Media Perkasa" class="h-9 w-auto object-contain transition-transform duration-200 group-hover:scale-105">
                    <div>
                        <span class="text-base font-extrabold text-slate-900 tracking-tight block">MEDIA PERKASA</span>
                        <span class="block text-[9px] tracking-widest font-bold text-cyan-600 uppercase -mt-0.5">Percetakan Batam</span>
                    </div>
                </a>

                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-cyan-600 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Beranda</span>
                </a>
            </div>

            <!-- Form Wrapper Tengah -->
            <div class="my-auto py-8 max-w-sm w-full mx-auto">
                <div class="mb-8">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Masuk ke Akun</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-2 leading-relaxed">
                        Masukkan email dan kata sandi Anda untuk mengakses dasbor member dan memantau status pesanan cetak.
                    </p>
                </div>

                <!-- Notifikasi Flash Sukses / Info -->
                @if (session('success'))
                    <div class="mb-5 p-3.5 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-emerald-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('info'))
                    <div class="mb-5 p-3.5 rounded-md bg-sky-50 border border-sky-200 text-sky-800 text-xs flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-sky-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('info') }}</span>
                    </div>
                @endif

                <!-- Notifikasi Error Validasi -->
                @if (isset($errors) && $errors->any())
                    <div class="mb-5 p-3.5 rounded-md bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Gagal Masuk:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulir Login -->
                <form action="{{ route('login') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Input Alamat Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat Email
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               placeholder="nama@email.com"
                               class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-md text-slate-900 placeholder-slate-400 focus:outline-hidden focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                    </div>

                    <!-- Input Kata Sandi -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Kata Sandi
                            </label>
                        </div>
                        <input type="password"
                               id="password"
                               name="password"
                               required
                               placeholder="••••••••"
                               class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-md text-slate-900 placeholder-slate-400 focus:outline-hidden focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                    </div>

                    <!-- Ingat Saya -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox"
                                   name="remember"
                                   id="remember"
                                   {{ old('remember') ? 'checked' : '' }}
                                   class="w-4 h-4 text-cyan-600 border-slate-300 rounded-sm focus:ring-cyan-500">
                            <span class="text-xs text-slate-600 font-medium">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Tombol Masuk -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-cyan-500 hover:bg-cyan-600 text-white font-bold text-sm rounded-md border border-cyan-600 shadow-xs hover:shadow-sm transition-all active:scale-[0.99]">
                            <span>Masuk</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Pendaftaran & Pesan Cepat -->
                <div class="mt-6 pt-6 border-t border-slate-200 space-y-3">
                    <p class="text-xs text-slate-600 text-center">
                        Belum punya akun member?
                        <a href="{{ route('register') }}" class="font-bold text-cyan-600 hover:text-cyan-700 hover:underline ml-1">
                            Daftar sekarang
                        </a>
                    </p>

                    <p class="text-xs text-slate-500 text-center">
                        Ingin pesan cepat tanpa akun?
                        <a href="{{ url('/#simulasi') }}" class="font-semibold text-slate-700 hover:text-cyan-600 hover:underline ml-1">
                            Pesan via WhatsApp
                        </a>
                    </p>
                </div>
            </div>

            <!-- Footer Kiri -->
            <div class="text-center text-[11px] text-slate-400 pt-4">
                &copy; {{ date('Y') }} CV Media Perkasa Batam.
            </div>
        </div>

        <!-- ============================================================= -->
        <!-- PANEL KANAN: BRANDING PERCETAKAN DENGAN LOGO DI TENGAH        -->
        <!-- ============================================================= -->
        <div class="hidden md:flex md:w-1/2 lg:w-7/12 bg-gradient-to-br from-slate-900 via-slate-950 to-cyan-950 p-10 lg:p-16 text-white flex-col justify-between relative overflow-hidden">
            
            <!-- Aksen Garis Halus Khas Brand -->
            <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full border border-cyan-500/10 pointer-events-none"></div>
            <div class="absolute -right-10 -bottom-10 w-96 h-96 rounded-full border border-slate-800 pointer-events-none"></div>

            <!-- Header Panel Kanan -->
            <div class="relative z-10 flex items-center justify-between text-xs text-slate-400">
                <span class="uppercase tracking-widest font-bold text-cyan-400 text-[10px]">Portal Pelanggan Resmi</span>
                <span>Area Batam, Kepulauan Riau</span>
            </div>

            <!-- Center Content: Logo Media Perkasa di Tengah -->
            <div class="relative z-10 text-center max-w-md mx-auto my-auto py-8">
                <div class="inline-block p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-xs mb-6 shadow-xl">
                    <img src="{{ asset('images/Logo.png') }}" alt="Logo Media Perkasa" class="h-20 w-auto object-contain mx-auto">
                </div>

                <h2 class="text-2xl lg:text-3xl font-extrabold text-white tracking-tight leading-snug">
                    Percetakan Cepat, Tepat, dan Berkualitas
                </h2>
                
                <p class="text-sm text-slate-300 mt-3 leading-relaxed">
                    CV Media Perkasa melayani cetak spanduk outdoor, sticker oneway, roll up banner, hingga sablon profesional untuk kebutuhan promosi dan bisnis Anda di Batam.
                </p>

                <!-- 3 Poin Nilai Layanan -->
                <div class="grid grid-cols-1 gap-2.5 mt-8 text-left text-xs text-slate-200">
                    <div class="flex items-center gap-3 p-3 rounded-md bg-slate-900/60 border border-slate-800">
                        <div class="w-6 h-6 rounded-sm bg-cyan-500/20 text-cyan-400 flex items-center justify-center flex-shrink-0 font-bold">✓</div>
                        <span>Pengerjaan cepat dengan opsi cetak 1 hari jadi</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-md bg-slate-900/60 border border-slate-800">
                        <div class="w-6 h-6 rounded-sm bg-cyan-500/20 text-cyan-400 flex items-center justify-center flex-shrink-0 font-bold">✓</div>
                        <span>Auto-fill form checkout pesanan untuk member</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-md bg-slate-900/60 border border-slate-800">
                        <div class="w-6 h-6 rounded-sm bg-cyan-500/20 text-cyan-400 flex items-center justify-center flex-shrink-0 font-bold">✓</div>
                        <span>Pilihan ambil di toko atau pengiriman kurir lokal Batam</span>
                    </div>
                </div>
            </div>

            <!-- Kontak Operasional Bawah -->
            <div class="relative z-10 pt-6 border-t border-slate-800/80 flex items-center justify-between text-xs text-slate-400">
                <span>Operasional: Senin - Sabtu (08.00 - 21.00 WIB)</span>
                <span class="text-cyan-400 font-semibold">CS: 0811-5452-022</span>
            </div>
        </div>

    </div>

</body>
</html>
