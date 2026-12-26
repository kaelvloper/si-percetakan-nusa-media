@extends('layouts.app')

@section('title', 'Katalog Harga & Layanan - CV Media Perkasa Batam')

@section('content')
    <!-- Header Halaman Layanan -->
    <section class="bg-slate-900 py-12 sm:py-16 border-b border-slate-800">
        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto text-center">
            <span class="inline-block px-3 py-1 bg-cyan-500/10 border border-cyan-400/30 text-cyan-300 rounded-sm text-xs font-bold uppercase tracking-wider mb-4">
                Katalog Harga Resmi
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                Daftar Harga & <span class="text-cyan-400">Layanan Percetakan</span>
            </h1>
            <p class="max-w-2xl mx-auto text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                Transparansi harga cetak berkualitas untuk kebutuhan perorangan, bisnis, UMKM, hingga instansi di Batam.
            </p>
        </div>
    </section>

    <!-- Kontainer Katalog Harga Produk -->
    <section class="py-12 sm:py-16 bg-transparent relative overflow-hidden">
        <!-- Radial Glow Lembut di Belakang Heading -->
        <div class="absolute top-10 left-1/3 -translate-x-1/2 w-[600px] h-[350px] bg-cyan-200/20 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto">
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-200 pb-4">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">Daftar Produk & Estimasi Biaya</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Daftar harga dasar percetakan Media Perkasa Batam per satuan luas atau kuantitas.</p>
                </div>
                <a href="{{ route('mulai-pesan') }}" class="inline-flex items-center gap-2 px-5 py-2.5 bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-xs rounded-sm transition-colors shadow-xs">
                    <span>Mulai Pesan Sekarang</span>
                    <span>&rarr;</span>
                </a>
            </div>

            <!-- Katalog Produk & Filter Satuan (Komponen Livewire) -->
            @livewire('layanan-catalog')

            <!-- Banner Ajakan Pesan -->
            <div class="mt-14 bg-slate-900 rounded-md p-8 sm:p-10 text-center text-white border border-slate-800">
                <h3 class="text-2xl font-extrabold mb-2">Butuh Ukuran & Spesifikasi Khusus?</h3>
                <p class="max-w-xl mx-auto text-slate-300 text-sm mb-6 leading-relaxed">
                    Tentukan dimensi panjang, lebar, dan jumlah cetak secara otomatis langsung di form pemesanan.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                    <a href="{{ route('mulai-pesan') }}" class="w-full sm:w-auto px-6 py-3 rounded-sm bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-sm transition-colors">
                        Mulai Pesan Sekarang &rarr;
                    </a>
                    <a href="https://wa.me/628115452022" target="_blank" class="w-full sm:w-auto px-6 py-3 rounded-sm bg-slate-800 hover:bg-slate-700 text-white font-bold text-sm border border-slate-700 transition-colors">
                        Tanya CS via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
