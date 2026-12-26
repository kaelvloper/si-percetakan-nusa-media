@extends('layouts.app')

@section('title', 'Info Workshop & Lokasi - CV Media Perkasa Batam')

@section('content')
    <!-- Header Halaman Info & Lokasi -->
    <section class="bg-slate-900 py-12 sm:py-16 border-b border-slate-800">
        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto text-center">
            <span class="inline-block px-3 py-1 bg-cyan-500/10 border border-cyan-400/30 text-cyan-300 rounded-sm text-xs font-bold uppercase tracking-wider mb-4">
                Workshop & Layanan Pelanggan
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                Info Workshop & <span class="text-cyan-400">Lokasi Percetakan</span>
            </h1>
            <p class="max-w-2xl mx-auto text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                Kunjungi workshop Media Perkasa Printing untuk konsultasi langsung, pengecekan sampel bahan cetak, atau pengambilan pesanan Anda di Batam.
            </p>
        </div>
    </section>

    <!-- Konten Utama: 2 Kolom Grid Responsif -->
    <section class="py-12 sm:py-16 bg-transparent relative overflow-hidden">
        <!-- Radial Glow Lembut di Belakang Konten -->
        <div class="absolute top-10 left-1/3 w-[600px] h-[350px] bg-cyan-200/20 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-stretch">
                
                <!-- Kolom Kiri (Kontak & Operasional): 1 Bagian -->
                <div class="lg:col-span-1 space-y-6 flex flex-col justify-between">
                    <!-- Blok Alamat & Kontak -->
                    <div class="bg-white p-6 sm:p-7 rounded-md border border-slate-200 shadow-sm relative overflow-hidden">
                        <div class="absolute top-0 left-0 right-0 h-1.5 bg-cyan-600"></div>
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center font-bold text-lg border border-cyan-100">
                                📍
                            </div>
                            <h2 class="text-lg font-bold text-slate-900">Alamat & Kontak</h2>
                        </div>
                        <div class="space-y-4 text-sm text-slate-600">
                            @php
                                $waRaw = \App\Models\StoreSetting::get('whatsapp_number', '0811-5452-022');
                                $waClean = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $waRaw));
                                $igHandle = \App\Models\StoreSetting::get('instagram_handle', '@mediaperkasaprinting');
                                $igClean = ltrim($igHandle, '@');
                                $fbUrl = \App\Models\StoreSetting::get('facebook_url', 'https://facebook.com/mediaperkasaprinting');
                                $emailToko = \App\Models\StoreSetting::get('email', 'mediaperkasaprinting@gmail.com');
                                $alamatToko = \App\Models\StoreSetting::get('address', 'Media Perkasa Printing, Kota Batam, Kepulauan Riau.');
                            @endphp
                            <div>
                                <strong class="block text-slate-900 font-semibold mb-1">Workshop Percetakan:</strong>
                                <p class="leading-relaxed text-slate-600">
                                    {{ $alamatToko }}
                                </p>
                            </div>
                            <!-- WhatsApp -->
                            <div class="flex items-center gap-3 mt-4 pt-3 border-t border-slate-100">
                                <div class="flex items-center justify-center w-6 h-6 shrink-0">
                                    <img src="{{ asset('images/WhatsApp.png') }}" alt="WhatsApp" class="w-full h-full object-contain">
                                </div>
                                <div>
                                    <span class="block text-xs text-slate-400 font-medium">WhatsApp CS:</span>
                                    <a href="https://wa.me/{{ $waClean }}" target="_blank" class="text-sm font-medium text-cyan-700 hover:text-cyan-800 transition-colors">
                                        {{ $waRaw }}
                                    </a>
                                </div>
                            </div>

                            <!-- Instagram -->
                            <div class="flex items-center gap-3 mt-4">
                                <div class="flex items-center justify-center w-6 h-6 shrink-0">
                                    <img src="{{ asset('images/Instagram.png') }}" alt="Instagram" class="w-full h-full object-contain">
                                </div>
                                <div>
                                    <span class="block text-xs text-slate-400 font-medium">Instagram:</span>
                                    <a href="https://instagram.com/{{ $igClean }}" target="_blank" class="text-sm font-medium text-cyan-700 hover:text-cyan-800 transition-colors">
                                        {{ $igHandle }}
                                    </a>
                                </div>
                            </div>

                            <!-- Facebook -->
                            <div class="flex items-center gap-3 mt-4">
                                <div class="flex items-center justify-center w-6 h-6 shrink-0">
                                    <img src="{{ asset('images/Facebook.png') }}" alt="Facebook" class="w-full h-full object-contain">
                                </div>
                                <div>
                                    <span class="block text-xs text-slate-400 font-medium">Facebook:</span>
                                    <a href="{{ $fbUrl }}" target="_blank" class="text-sm font-medium text-cyan-700 hover:text-cyan-800 transition-colors">
                                        MEDIA PERKASA PRINTING
                                    </a>
                                </div>
                            </div>

                            <!-- Gmail -->
                            <div class="flex items-center gap-3 mt-4">
                                <div class="flex items-center justify-center w-6 h-6 shrink-0">
                                    <img src="{{ asset('images/Gmail.png') }}" alt="Email" class="w-full h-full object-contain">
                                </div>
                                <div>
                                    <span class="block text-xs text-slate-400 font-medium">Email Toko:</span>
                                    <a href="mailto:{{ $emailToko }}" class="text-sm font-medium text-slate-700 hover:text-cyan-700 transition-colors">
                                        {{ $emailToko }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100">
                            <a href="https://wa.me/{{ $waClean }}" target="_blank"
                               class="w-full py-2.5 px-4 rounded-sm bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-xs flex items-center justify-center gap-2 transition-colors">
                                <span>Hubungi via WhatsApp</span>
                                <span>&rarr;</span>
                            </a>
                        </div>
                    </div>

                    <!-- Blok Jam Operasional -->
                    <div class="bg-white p-6 sm:p-7 rounded-md border border-slate-200 shadow-sm">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="w-10 h-10 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center font-bold text-lg border border-cyan-100">
                                🕒
                            </div>
                            <h2 class="text-lg font-bold text-slate-900">Jam Operasional</h2>
                        </div>
                        <div class="space-y-3 text-sm text-slate-600">
                            <div class="p-3.5 bg-slate-50 rounded-sm border border-slate-200">
                                <span class="block font-bold text-slate-800 mb-0.5">Senin - Sabtu:</span>
                                <span class="text-cyan-700 font-bold text-sm">{{ \App\Models\StoreSetting::get('operational_weekday', '09.00 - 19.00 WIB') }}</span>
                            </div>
                            <div class="p-3.5 bg-slate-50 rounded-sm border border-slate-200">
                                <span class="block font-bold text-slate-800 mb-0.5">Minggu:</span>
                                <span class="text-cyan-700 font-bold text-sm">{{ \App\Models\StoreSetting::get('operational_weekend', '10.00 - 17.00 WIB') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan (Peta Google Maps): 2 Bagian -->
                <div class="lg:col-span-2 flex flex-col h-full">
                    <div class="bg-white p-6 sm:p-8 rounded-md border border-slate-200 shadow-sm flex flex-col h-full">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
                            <div>
                                <span class="text-xs font-bold text-cyan-600 tracking-wider uppercase block">Peta Petunjuk Arah</span>
                                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Google Maps Workshop Media Perkasa</h2>
                            </div>
                            <a href="https://maps.app.goo.gl/94d5a2ea5c5f660e" target="_blank"
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-cyan-600 hover:text-cyan-700 hover:underline">
                                <span>Buka di Aplikasi Google Maps</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>

                        <!-- Container Peta: w-full h-full min-h-[400px] -->
                        <div class="w-full h-full min-h-[400px] rounded-sm overflow-hidden border border-slate-200 shadow-xs bg-slate-100 flex-grow">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3796.968597012599!2d103.97065227718114!3d1.045244459783503!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d98dd2a04167eb%3A0x94d5a2ea5c5f660e!2sNusa%20Media%20Printing!5e1!3m2!1sen!2sid!4v1793101982643!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>

                        <!-- Informasi Pengambilan -->
                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div class="p-3 bg-slate-50 border border-slate-200 rounded-sm">
                                <span class="font-bold text-xs text-slate-800 uppercase block mb-0.5">🏪 Ambil di Toko</span>
                                <p class="text-[11px] text-slate-500 leading-relaxed">
                                    Pesanan selesai dapat diambil langsung di workshop sesuai jam operasional.
                                </p>
                            </div>
                            <div class="p-3 bg-slate-50 border border-slate-200 rounded-sm">
                                <span class="font-bold text-xs text-slate-800 uppercase block mb-0.5">🛵 Antar Kurir Lokal</span>
                                <p class="text-[11px] text-slate-500 leading-relaxed">
                                    Layanan pengantaran kurir langsung ke tempat Anda di Batam.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
