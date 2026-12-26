@extends('layouts.app')

@section('title', 'Media Perkasa - Layanan Percetakan & Digital Printing')

@section('content')
    <!-- ============================================================= -->
    <!-- 1. HERO BANNER (SOLID NAVY GELAP PRINTX STANDARDS)            -->
    <!-- ============================================================= -->
    <section id="hero" class="relative pt-16 pb-28 sm:pt-20 sm:pb-36 bg-slate-900">
        <div class="relative z-10 w-full max-w-[1800px] px-6 lg:px-12 mx-auto text-center">
            <!-- Badge Asli -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-sm bg-cyan-500/15 border border-cyan-400/30 text-cyan-300 text-xs font-bold uppercase tracking-wider mb-6">
                <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
                Solusi Percetakan Cepat & Berkualitas
            </div>

            <!-- Headline Asli Dinamis & Tegas (Cetak 1 Hari Jadi) -->
            <h1 class="text-4xl sm:text-6xl lg:text-7xl font-extrabold text-white tracking-tight leading-tight">
                Cetak <span class="text-cyan-400">1 Hari Jadi</span>
            </h1>

            <!-- Tombol CTA Flat Solid Sesuai Brand & Antislop -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 mt-8">
                <a href="{{ route('mulai-pesan') }}"
                   class="w-full sm:w-auto px-7 py-3.5 rounded-sm bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-sm border border-cyan-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    <span>Hitung & Pesan Sekarang</span>
                </a>
                <a href="https://wa.me/628115452022" target="_blank"
                   class="w-full sm:w-auto px-7 py-3.5 rounded-sm bg-slate-800 hover:bg-slate-700 text-white font-bold text-sm border border-slate-700 transition-colors flex items-center justify-center gap-2">
                    <svg class="w-4 h-4 text-emerald-400 fill-current" viewBox="0 0 24 24">
                        <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                    </svg>
                    <span>Konsultasi via WhatsApp</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================================= -->
    <!-- 2. 4 KARTU KEUNGGULAN (OVERLAPPING -MT-16, SUDUT ROUNDED-MD)  -->
    <!-- ============================================================= -->
    <section id="keunggulan" class="-mt-14 sm:-mt-16 relative z-20 w-full max-w-[1800px] px-6 lg:px-12 mx-auto">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <!-- Kartu 1 -->
            <a href="{{ route('keunggulan') }}" class="bg-white p-5 rounded-md border border-slate-200 shadow-md text-center flex flex-col items-center hover:border-cyan-500 hover:shadow-lg transition-all group">
                <div class="w-10 h-10 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-3 font-bold text-lg border border-cyan-100 group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                    ⚡
                </div>
                <h3 class="font-bold text-slate-900 text-sm mb-1 group-hover:text-cyan-600 transition-colors">Cepat & Tepat</h3>
                <p class="text-xs text-slate-500">Pengerjaan kilat 1 hari jadi</p>
            </a>

            <!-- Kartu 2 -->
            <a href="{{ route('keunggulan') }}" class="bg-white p-5 rounded-md border border-slate-200 shadow-md text-center flex flex-col items-center hover:border-cyan-500 hover:shadow-lg transition-all group">
                <div class="w-10 h-10 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-3 font-bold text-lg border border-cyan-100 group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                    ✨
                </div>
                <h3 class="font-bold text-slate-900 text-sm mb-1 group-hover:text-cyan-600 transition-colors">Hasil Tajam</h3>
                <p class="text-xs text-slate-500">Mesin cetak terbaru high-res</p>
            </a>

            <!-- Kartu 3 -->
            <a href="{{ route('keunggulan') }}" class="bg-white p-5 rounded-md border border-slate-200 shadow-md text-center flex flex-col items-center hover:border-cyan-500 hover:shadow-lg transition-all group">
                <div class="w-10 h-10 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-3 font-bold text-lg border border-cyan-100 group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                    🏷️
                </div>
                <h3 class="font-bold text-slate-900 text-sm mb-1 group-hover:text-cyan-600 transition-colors">Harga Murah</h3>
                <p class="text-xs text-slate-500">Penawaran harga terbaik</p>
            </a>

            <!-- Kartu 4 -->
            <a href="{{ route('keunggulan') }}" class="bg-white p-5 rounded-md border border-slate-200 shadow-md text-center flex flex-col items-center hover:border-cyan-500 hover:shadow-lg transition-all group">
                <div class="w-10 h-10 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-3 font-bold text-lg border border-cyan-100 group-hover:bg-cyan-600 group-hover:text-white transition-colors">
                    🚚
                </div>
                <h3 class="font-bold text-slate-900 text-sm mb-1 group-hover:text-cyan-600 transition-colors">Siap Kirim</h3>
                <p class="text-xs text-slate-500">Pengiriman area & luar kota</p>
            </a>
        </div>
    </section>

    <!-- ============================================================= -->
    <!-- 3. AREA LAYANAN (PADAT, BERSIH, BORDER TIPIS, ACCENT GRADASI)  -->
    <!-- ============================================================= -->
    <section id="layanan" class="py-20 bg-transparent relative overflow-hidden">
        <!-- Radial Glow Lembut di Belakang Heading -->
        <div class="absolute top-20 left-1/2 -translate-x-1/2 w-[500px] h-[300px] bg-cyan-200/25 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto">
            <!-- Section Header Asli -->
            <div class="text-center max-w-2xl mx-auto mb-14 relative">
                <span class="text-xs font-bold text-cyan-600 tracking-widest uppercase mb-2 block">Layanan Kami</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900">Produk Percetakan Unggulan</h2>
                <p class="text-slate-500 mt-2 text-sm sm:text-base">Media Perkasa melayani segala jenis kebutuhan promosi, bisnis, hingga kebutuhan personal Anda.</p>
            </div>

            <!-- Grid 4 Layanan Padat & Bersih dengan Sudut rounded-md -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Service 1: Digital Printing -->
                <div class="bg-white p-6 rounded-md border border-gray-200 hover:border-cyan-500 hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-4 font-bold text-xl border border-cyan-100">
                            🖨️
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Digital Printing</h3>
                        <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">Spanduk Flexi, X-Banner, Roll Up, Poster, Sticker Vinyl & Oneway dengan ketajaman warna tinggi.</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('mulai-pesan') }}" class="text-xs font-bold text-cyan-600 hover:text-cyan-700 flex items-center gap-1">
                            <span>Hitung Ukuran Spanduk</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Service 2: Cetak Offset -->
                <div class="bg-white p-6 rounded-md border border-gray-200 hover:border-cyan-500 hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-4 font-bold text-xl border border-cyan-100">
                            📄
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Cetak Offset</h3>
                        <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">Brosur, Katalog, Brosur Lipat, Nota NCR, Amplop, Majalah, dan Kartu Nama jumlah besar harga hemat.</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('layanan') }}" class="text-xs font-bold text-cyan-600 hover:text-cyan-700 flex items-center gap-1">
                            <span>Detail Produk Offset</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Service 3: Sablon Professional -->
                <div class="bg-white p-6 rounded-md border border-gray-200 hover:border-cyan-500 hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-4 font-bold text-xl border border-cyan-100">
                            👕
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Sablon Professional</h3>
                        <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">Sablon Kaos Komunitas, Plastik Packaging, Goodiebag / Paperbag dengan tinta sablon presisi & awet.</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('mulai-pesan') }}" class="text-xs font-bold text-cyan-600 hover:text-cyan-700 flex items-center gap-1">
                            <span>Pesan Sablon Sekarang</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- Service 4: Advertising -->
                <div class="bg-white p-6 rounded-md border border-gray-200 hover:border-cyan-500 hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-4 font-bold text-xl border border-cyan-100">
                            📣
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Advertising</h3>
                        <p class="text-slate-500 text-xs sm:text-sm leading-relaxed">Neonbox, Letter 3D Acrylic, Branding Toko/Mobil, dan Media Iklan Luar Ruang profesional.</p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <a href="{{ route('layanan') }}" class="text-xs font-bold text-cyan-600 hover:text-cyan-700 flex items-center gap-1">
                            <span>Detail Advertising</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Tombol Navigasi ke Halaman Layanan Lengkap -->
            <div class="text-center mt-10">
                <a href="{{ route('layanan') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-sm border border-slate-300 hover:border-cyan-600 bg-white hover:bg-slate-50 text-slate-700 hover:text-cyan-600 font-bold text-sm transition-all shadow-xs">
                    <span>Lihat Seluruh Katalog Layanan Kami</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </div>
    </section>

    <!-- ============================================================= -->
    <!-- 4. BANNER TEASER ORDER (MENGARAHKAN KE HALAMAN FORM)          -->
    <!-- ============================================================= -->
    <section class="py-16 bg-transparent border-t border-slate-200/60 relative">
        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto">
            <div class="bg-white border border-slate-200 rounded-md p-8 sm:p-12 shadow-sm text-center relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-cyan-600"></div>
                <span class="text-xs font-bold text-cyan-600 tracking-widest uppercase mb-2 block">Hitung Harga & Order Instan</span>
                <h2 class="text-3xl font-extrabold text-slate-900 mb-3">Mau Tahu Estimasi Biaya Cetak Anda?</h2>
                <p class="max-w-xl mx-auto text-slate-500 text-sm mb-8 leading-relaxed">
                    Hitung estimasi biaya cetak spanduk, stiker, banner, dan sablon secara otomatis sesuai kebutuhan Anda.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                    <a href="{{ route('mulai-pesan') }}"
                       class="w-full sm:w-auto px-8 py-3.5 rounded-sm bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-sm border border-cyan-700 transition-colors flex items-center justify-center gap-2">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                        </svg>
                        <span>Mulai Pesan Sekarang &rarr;</span>
                    </a>
                    <a href="{{ route('keunggulan') }}"
                       class="w-full sm:w-auto px-8 py-3.5 rounded-sm bg-white hover:bg-slate-50 text-slate-700 font-bold text-sm border border-slate-300 transition-colors">
                        Pelajari Keunggulan Kami
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
