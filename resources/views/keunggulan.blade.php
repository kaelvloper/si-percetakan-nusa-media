@extends('layouts.app')

@section('title', 'Keunggulan Layanan - CV Media Perkasa Batam')

@section('content')
    <!-- Header Halaman Keunggulan -->
    <section class="bg-slate-900 py-12 sm:py-16 border-b border-slate-800">
        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto text-center">
            <span class="inline-block px-3 py-1 bg-cyan-500/10 border border-cyan-400/30 text-cyan-300 rounded-sm text-xs font-bold uppercase tracking-wider mb-4">
                Standar Kualitas & Profesionalisme
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                Mengapa Memilih <span class="text-cyan-400">CV Media Perkasa?</span>
            </h1>
            <p class="max-w-2xl mx-auto text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                Kami menggabungkan mesin cetak berkecepatan tinggi, operator handal, dan sistem digital transparan untuk memberikan pengalaman cetak terbaik di Batam.
            </p>
        </div>
    </section>

    <!-- Grid Keunggulan Utama -->
    <section class="py-14 sm:py-20 bg-transparent relative overflow-hidden">
        <!-- Radial Glow Lembut di Belakang Heading & Kartu -->
        <div class="absolute top-10 left-1/4 w-[600px] h-[350px] bg-cyan-200/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute bottom-1/4 right-10 w-[500px] h-[350px] bg-cyan-200/15 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                <!-- Keunggulan 1: Cepat & Tepat -->
                <div class="bg-white p-7 rounded-md border border-slate-200 shadow-sm hover:border-cyan-500 transition-all">
                    <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-5 font-bold text-2xl border border-cyan-100">
                        ⚡
                    </div>
                    <h2 class="text-lg font-bold text-slate-900 mb-2">Pengerjaan Kilat 1 Hari Jadi</h2>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Kami memahami pentingnya deadline acara atau promosi Anda. Untuk file siap cetak, produk spanduk dan banner kami selesaikan dalam waktu 24 jam kerja.
                    </p>
                </div>

                <!-- Keunggulan 2: Hasil Tajam & Presisi -->
                <div class="bg-white p-7 rounded-md border border-slate-200 shadow-sm hover:border-cyan-500 transition-all">
                    <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-5 font-bold text-2xl border border-cyan-100">
                        ✨
                    </div>
                    <h2 class="text-lg font-bold text-slate-900 mb-2">Resolusi Tinggi & Tinta Awet</h2>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Didukung mesin cetak generasi terbaru dengan tinta tahan sinar UV dan cuaca terbuka. Warna hasil cetak tidak mudah pudar atau pecah.
                    </p>
                </div>

                <!-- Keunggulan 3: Harga Terbuka & Real-time -->
                <div class="bg-white p-7 rounded-md border border-slate-200 shadow-sm hover:border-cyan-500 transition-all">
                    <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-5 font-bold text-2xl border border-cyan-100">
                        🏷️
                    </div>
                    <h2 class="text-lg font-bold text-slate-900 mb-2">Estimasi Harga Transparan</h2>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Tanpa biaya tersembunyi. Anda dapat langsung menghitung simulasi biaya cetak berdasarkan dimensi panjang, lebar, dan jumlah sebelum melakukan pemesanan.
                    </p>
                </div>

                <!-- Keunggulan 4: Kemudahan Pengiriman -->
                <div class="bg-white p-7 rounded-md border border-slate-200 shadow-sm hover:border-cyan-500 transition-all">
                    <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-5 font-bold text-2xl border border-cyan-100">
                        🚚
                    </div>
                    <h2 class="text-lg font-bold text-slate-900 mb-2">Pengiriman Kurir Lokal Batam</h2>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Pilih opsi ambil langsung di workshop Media Perkasa atau gunakan layanan pengantaran kurir lokal yang siap mengantar pesanan langsung ke lokasi Anda.
                    </p>
                </div>

                <!-- Keunggulan 5: Bantuan Desain -->
                <div class="bg-white p-7 rounded-md border border-slate-200 shadow-sm hover:border-cyan-500 transition-all">
                    <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-5 font-bold text-2xl border border-cyan-100">
                        ✏️
                    </div>
                    <h2 class="text-lg font-bold text-slate-900 mb-2">Dukungan Konsep & Desain Grafis</h2>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Belum memiliki file siap cetak? Cukup tuliskan ide dan konsep yang diinginkan, tim desainer kreatif kami siap merancang draf desain terbaik untuk Anda.
                    </p>
                </div>

                <!-- Keunggulan 6: Sistem Member Praktis -->
                <div class="bg-white p-7 rounded-md border border-slate-200 shadow-sm hover:border-cyan-500 transition-all">
                    <div class="w-12 h-12 rounded-sm bg-cyan-50 text-cyan-600 flex items-center justify-center mb-5 font-bold text-2xl border border-cyan-100">
                        👤
                    </div>
                    <h2 class="text-lg font-bold text-slate-900 mb-2">Dasbor Riwayat & Pelacakan Order</h2>
                    <p class="text-slate-600 text-sm leading-relaxed">
                        Member dapat memantau status pengerjaan pesanan secara online, melihat nota invoice, serta mengunduh draf desain revisi langsung di akun masing-masing.
                    </p>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="mt-14 bg-slate-900 rounded-md p-8 sm:p-12 text-center text-white border border-slate-800">
                <h3 class="text-2xl sm:text-3xl font-extrabold mb-3">Siap Mewujudkan Kebutuhan Cetak Anda?</h3>
                <p class="max-w-xl mx-auto text-slate-300 text-sm mb-6">
                    Mulai hitung simulasi pesanan Anda sekarang dan nikmati layanan percetakan profesional dari CV Media Perkasa Batam.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                    <a href="{{ route('mulai-pesan') }}" class="w-full sm:w-auto px-6 py-3 rounded-sm bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-sm transition-colors">
                        Mulai Pesan Sekarang
                    </a>
                    <a href="{{ route('layanan') }}" class="w-full sm:w-auto px-6 py-3 rounded-sm bg-slate-800 hover:bg-slate-700 text-white font-bold text-sm border border-slate-700 transition-colors">
                        Lihat Katalog Lengkap
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
