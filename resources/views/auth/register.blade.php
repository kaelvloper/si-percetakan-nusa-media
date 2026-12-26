<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Member Baru - CV Media Perkasa</title>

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
        <!-- PANEL KIRI: FORM REGISTRASI (PUTIH BERSIH TANPA SHADOW TEBAL) -->
        <!-- ============================================================= -->
        <div class="w-full md:w-1/2 lg:w-6/12 xl:w-5/12 flex flex-col justify-between p-6 sm:p-10 lg:p-12 bg-white overflow-y-auto">
            
            <!-- Topbar / Logo & Link Kembali -->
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
            <div class="my-auto py-6 max-w-md w-full mx-auto">
                <div class="mb-6">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Daftar Akun Member</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1.5 leading-relaxed">
                        Lengkapi formulir di bawah ini untuk membuat akun member dan memudahkan pemesanan cetak Anda.
                    </p>
                </div>

                <!-- Notifikasi Error Validasi -->
                @if (isset($errors) && $errors->any())
                    <div class="mb-5 p-3.5 rounded-sm bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                        <div class="flex items-center gap-2 font-bold mb-1">
                            <svg class="w-4 h-4 text-rose-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Mohon lengkapi formulir dengan benar:</span>
                        </div>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Formulir Pendaftaran -->
                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nama Lengkap <span class="text-rose-500">*</span>
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               required
                               placeholder="Nama lengkap Anda"
                               class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-sm text-slate-900 placeholder-slate-400 focus:outline-hidden focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                    </div>

                    <!-- Alamat Email -->
                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat Email <span class="text-rose-500">*</span>
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               placeholder="nama@email.com"
                               class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-sm text-slate-900 placeholder-slate-400 focus:outline-hidden focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                    </div>

                    <!-- Nomor WhatsApp -->
                    <div>
                        <label for="no_wa" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nomor WhatsApp <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-bold text-slate-500 pointer-events-none">
                                +62
                            </span>
                            <input type="text"
                                   id="no_wa"
                                   name="no_wa"
                                   value="{{ old('no_wa') }}"
                                   required
                                   placeholder="81234567890"
                                   class="w-full pl-11 pr-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-sm text-slate-900 placeholder-slate-400 focus:outline-hidden focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1">Untuk koordinasi pesanan dan konfirmasi draf desain.</p>
                    </div>

                    <!-- Alamat Pengiriman -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="alamat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                Alamat Pengiriman (Area Batam)
                            </label>
                            <span class="text-[11px] text-slate-400 font-medium">Opsional</span>
                        </div>
                        <textarea id="alamat"
                                  name="alamat"
                                  rows="2"
                                  placeholder="Contoh: Ruko Botania 2 Blok B No. 12, Batam Kota"
                                  class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-300 rounded-sm text-slate-900 placeholder-slate-400 focus:outline-hidden focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">{{ old('alamat') }}</textarea>
                    </div>

                    <!-- Password & Konfirmasi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Kata Sandi <span class="text-rose-500">*</span>
                            </label>
                            <input type="password"
                                   id="password"
                                   name="password"
                                   required
                                   placeholder="Min. 6 karakter"
                                   class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-sm text-slate-900 placeholder-slate-400 focus:outline-hidden focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                Ulangi Sandi <span class="text-rose-500">*</span>
                            </label>
                            <input type="password"
                                   id="password_confirmation"
                                   name="password_confirmation"
                                   required
                                   placeholder="Ulangi kata sandi"
                                   class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-300 rounded-sm text-slate-900 placeholder-slate-400 focus:outline-hidden focus:bg-white focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                        </div>
                    </div>

                    <!-- Tombol Daftar -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 bg-cyan-500 hover:bg-cyan-600 text-white font-bold text-sm rounded-sm border border-cyan-600 shadow-xs transition-all active:scale-[0.99]">
                            <span>Daftar Akun Member</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Link Masuk -->
                <div class="mt-5 pt-5 border-t border-slate-200 text-center">
                    <p class="text-xs text-slate-600">
                        Sudah memiliki akun member?
                        <a href="{{ route('login') }}" class="font-bold text-cyan-600 hover:text-cyan-700 hover:underline ml-1">
                            Masuk di sini
                        </a>
                    </p>
                </div>
            </div>

            <!-- Footer Kiri -->
            <div class="text-center text-[11px] text-slate-400 pt-3">
                &copy; {{ date('Y') }} CV Media Perkasa Batam.
            </div>
        </div>

        <!-- ============================================================= -->
        <!-- PANEL KANAN: SOLID NAVY (BG-SLATE-900) DENGAN LOGO DI TENGAH  -->
        <!-- ============================================================= -->
        <div class="hidden md:flex md:w-1/2 lg:w-6/12 xl:w-7/12 bg-slate-900 p-10 lg:p-14 text-white flex-col justify-between border-l border-slate-800">
            
            <!-- Header Panel Kanan -->
            <div class="flex items-center justify-between text-xs text-slate-400">
                <span class="uppercase tracking-widest font-bold text-cyan-400 text-[10px]">Portal Member CV Media Perkasa</span>
                <span>Batam, Kepulauan Riau</span>
            </div>

            <!-- Konten Tengah: Logo Media Perkasa & Manfaat Member -->
            <div class="text-center max-w-md mx-auto my-auto py-8">
                <div class="inline-block p-4 rounded-md bg-slate-800 border border-slate-700 mb-6">
                    <img src="{{ asset('images/Logo.png') }}" alt="Logo Media Perkasa" class="h-16 w-auto object-contain mx-auto">
                </div>

                <h2 class="text-2xl lg:text-3xl font-extrabold text-white tracking-tight leading-snug">
                    Kemudahan Pemesanan Cetak untuk Pelanggan
                </h2>

                <p class="text-sm text-slate-300 mt-3 leading-relaxed">
                    Daftar sebagai member untuk mempercepat proses order percetakan, menyimpan alamat pengiriman, dan memantau status pesanan kapan saja.
                </p>

                <!-- Poin Manfaat Member (Solid & Tegas) -->
                <div class="grid grid-cols-1 gap-2.5 mt-8 text-left text-xs text-slate-200">
                    <div class="flex items-center gap-3 p-3 rounded-sm bg-slate-800/80 border border-slate-700">
                        <div class="w-5 h-5 rounded-sm bg-cyan-500/20 text-cyan-400 flex items-center justify-center flex-shrink-0 font-bold">✓</div>
                        <span>Auto-fill form checkout pesanan cetak</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-sm bg-slate-800/80 border border-slate-700">
                        <div class="w-5 h-5 rounded-sm bg-cyan-500/20 text-cyan-400 flex items-center justify-center flex-shrink-0 font-bold">✓</div>
                        <span>Unggah bukti pembayaran transfer bank secara mandiri</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 rounded-sm bg-slate-800/80 border border-slate-700">
                        <div class="w-5 h-5 rounded-sm bg-cyan-500/20 text-cyan-400 flex items-center justify-center flex-shrink-0 font-bold">✓</div>
                        <span>Pantau tahapan validasi, desain, hingga pesanan selesai</span>
                    </div>
                </div>
            </div>

            <!-- Footer Bawah -->
            <div class="pt-6 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                <span>Layanan Cetak Digital, Spanduk & Sablon</span>
                <span class="text-cyan-400 font-semibold">CS: 0811-5452-022</span>
            </div>
        </div>

    </div>

</body>
</html>
