@extends('layouts.admin')

@section('title', 'Pengaturan Toko - CV Media Perkasa')
@section('page_title', 'Pengaturan Informasi Toko')
@section('page_subtitle', 'Kelola data kontak WhatsApp kasir, alamat workshop, jam operasional, dan akun media sosial resmi.')

@section('content')
<div class="max-w-4xl space-y-6">

    <!-- Flash Message Berhasil -->
    @if(session('success'))
        <div class="p-4 rounded-sm bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-start gap-3 shadow-xs">
            <svg class="w-5 h-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <span class="font-bold">Berhasil:</span> {{ session('success') }}
            </div>
        </div>
    @endif

    <div class="bg-white border border-gray-200 rounded-sm p-6 sm:p-8 shadow-xs">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf

            <!-- ========================================================= -->
            <!-- BAGIAN 1: KONTAK & WHATSAPP                              -->
            <!-- ========================================================= -->
            <div class="space-y-4">
                <div class="border-b border-gray-200 pb-2">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide">1. Kontak Utama Kasir & Email</h3>
                    <p class="text-xs text-slate-500">Nomor dan email ini digunakan pada widget kontak, invoice, dan tautan chat WhatsApp otomatis.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label for="whatsapp_number" class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Nomor WhatsApp Kasir <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 font-mono text-xs font-bold">
                                📞
                            </span>
                            <input type="text"
                                   id="whatsapp_number"
                                   name="whatsapp_number"
                                   value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '0811-5452-022') }}"
                                   required
                                   class="w-full pl-9 pr-3 py-2.5 bg-white border border-slate-300 rounded-sm font-mono text-xs text-slate-800 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500"
                                   placeholder="Contoh: 0811-5452-022">
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Nomor ini menjadi tujuan pengalihan pesanan Tamu dan tombol WhatsApp CS.</p>
                    </div>

                    <div>
                        <label for="email" class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Alamat Email Resmi
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 font-mono text-xs font-bold">
                                ✉️
                            </span>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $settings['email'] ?? 'mediaperkasaprinting@gmail.com') }}"
                                   class="w-full pl-9 pr-3 py-2.5 bg-white border border-slate-300 rounded-sm text-xs text-slate-800 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500"
                                   placeholder="Contoh: info@mediaperkasa.id">
                        </div>
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- BAGIAN 2: JAM OPERASIONAL WORKSHOP                        -->
            <!-- ========================================================= -->
            <div class="space-y-4 pt-4 border-t border-gray-100">
                <div class="border-b border-gray-200 pb-2">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide">2. Jam Operasional Workshop</h3>
                    <p class="text-xs text-slate-500">Jadwal buka workshop yang ditampilkan pada footer dan halaman Info & Lokasi.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label for="operational_weekday" class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Senin - Sabtu (Hari Kerja)
                        </label>
                        <input type="text"
                               id="operational_weekday"
                               name="operational_weekday"
                               value="{{ old('operational_weekday', $settings['operational_weekday'] ?? '09.00 - 19.00 WIB') }}"
                               class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-sm text-xs text-slate-800 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500"
                               placeholder="Contoh: 09.00 - 19.00 WIB">
                    </div>

                    <div>
                        <label for="operational_weekend" class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Minggu (Akhir Pekan)
                        </label>
                        <input type="text"
                               id="operational_weekend"
                               name="operational_weekend"
                               value="{{ old('operational_weekend', $settings['operational_weekend'] ?? '10.00 - 17.00 WIB') }}"
                               class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-sm text-xs text-slate-800 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500"
                               placeholder="Contoh: 10.00 - 17.00 WIB">
                    </div>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- BAGIAN 3: ALAMAT WORKSHOP                                 -->
            <!-- ========================================================= -->
            <div class="space-y-4 pt-4 border-t border-gray-100">
                <div class="border-b border-gray-200 pb-2">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide">3. Alamat Fisik Workshop Percetakan</h3>
                    <p class="text-xs text-slate-500">Alamat lengkap workshop untuk petunjuk ambil di toko dan pengiriman lokal Batam.</p>
                </div>

                <div class="text-xs">
                    <label for="address" class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Alamat Lengkap Workshop
                    </label>
                    <textarea id="address"
                              name="address"
                              rows="3"
                              class="w-full px-3.5 py-2.5 bg-white border border-slate-300 rounded-sm text-xs text-slate-800 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 leading-relaxed"
                              placeholder="Tuliskan nama jalan, kompleks ruko, blok, nomor, dan kecamatan di Batam...">{{ old('address', $settings['address'] ?? '') }}</textarea>
                </div>
            </div>

            <!-- ========================================================= -->
            <!-- BAGIAN 4: MEDIA SOSIAL RESMI                              -->
            <!-- ========================================================= -->
            <div class="space-y-4 pt-4 border-t border-gray-100">
                <div class="border-b border-gray-200 pb-2">
                    <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wide">4. Akun Media Sosial</h3>
                    <p class="text-xs text-slate-500">Tautan profil resmi yang ditampilkan pada seluruh halaman website.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <label for="instagram_handle" class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Username Instagram
                        </label>
                        <input type="text"
                               id="instagram_handle"
                               name="instagram_handle"
                               value="{{ old('instagram_handle', $settings['instagram_handle'] ?? '@mediaperkasaprinting') }}"
                               class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-sm text-xs text-slate-800 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 font-mono"
                               placeholder="Contoh: @mediaperkasaprinting">
                    </div>

                    <div>
                        <label for="facebook_url" class="block font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            URL Halaman Facebook
                        </label>
                        <input type="text"
                               id="facebook_url"
                               name="facebook_url"
                               value="{{ old('facebook_url', $settings['facebook_url'] ?? 'https://facebook.com/mediaperkasaprinting') }}"
                               class="w-full px-3 py-2.5 bg-white border border-slate-300 rounded-sm text-xs text-slate-800 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 font-mono"
                               placeholder="Contoh: https://facebook.com/mediaperkasaprinting">
                    </div>
                </div>
            </div>

            <!-- Tombol Simpan -->
            <div class="pt-4 border-t border-gray-200 flex items-center justify-end">
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-xs uppercase tracking-wider rounded-sm border border-cyan-700 shadow-xs transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Simpan Pengaturan Toko</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
