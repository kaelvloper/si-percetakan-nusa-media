@extends('layouts.app')

@section('title', 'Lacak & Cek Resi Pesanan - CV Media Perkasa Batam')

@section('content')
<div class="bg-transparent min-h-[calc(100vh-5rem)] py-12 sm:py-16 selection:bg-cyan-500 selection:text-white relative overflow-hidden">
    <!-- Radial Glow Lembut di Belakang Heading -->
    <div class="absolute top-10 left-1/2 -translate-x-1/2 w-[500px] h-[300px] bg-cyan-200/25 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto space-y-8">

        <!-- ============================================================= -->
        <!-- HEADER PENCARIAN RESI                                         -->
        <!-- ============================================================= -->
        <div class="text-center space-y-3">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-sm bg-cyan-50 text-cyan-800 border border-cyan-200 text-xs font-bold uppercase tracking-wider">
                <svg class="w-3.5 h-3.5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <span>Pelacakan Status Publik</span>
            </span>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                Lacak Status Pesanan Percetakan
            </h1>
            <p class="text-sm text-slate-600 max-w-xl mx-auto leading-relaxed">
                Pelanggan Tamu (Guest) maupun Member dapat memantau progres cetak pesanan secara langsung dan transparan tanpa perlu login.
            </p>
        </div>

        <!-- ============================================================= -->
        <!-- FORM PENCARIAN NOMOR RESI                                     -->
        <!-- ============================================================= -->
        <div class="bg-white border border-slate-200 rounded-sm p-6 sm:p-8 shadow-xs">
            <form action="{{ route('cek-resi.search') }}" method="POST" class="space-y-4">
                @csrf
                <div class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <input type="text"
                               name="nomor_resi"
                               value="{{ old('nomor_resi', $nomorResi ?? '') }}"
                               required
                               placeholder="Masukkan Nomor Resi / Invoice (Contoh: INV-20261029-XXXX)"
                               class="w-full pl-11 pr-4 py-3 bg-white border @error('nomor_resi') border-rose-400 @else border-slate-300 @enderror rounded-sm text-sm font-mono text-slate-900 placeholder-slate-400 focus:outline-none focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 transition-colors uppercase">
                    </div>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-sm rounded-sm border border-cyan-700 shadow-xs transition-colors shrink-0 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Lacak Pesanan</span>
                    </button>
                </div>

                @error('nomor_resi')
                    <p class="text-xs text-rose-500 font-medium">{{ $message }}</p>
                @enderror

                <div class="flex items-center justify-between text-xs text-slate-500 pt-1">
                    <span>*Nomor resi tercantum pada bukti pemesanan atau invoice WhatsApp kasir.</span>
                    <a href="https://wa.me/628115452022" target="_blank" class="text-cyan-700 hover:underline font-semibold">
                        Lupa Nomor Resi?
                    </a>
                </div>
            </form>
        </div>

        <!-- ============================================================= -->
        <!-- HASIL PENCARIAN: RESI TIDAK DITEMUKAN (PERINGATAN MERAH)      -->
        <!-- ============================================================= -->
        @if($searched && !$order)
            <div class="bg-rose-50 border border-rose-200 rounded-sm p-6 text-rose-900 shadow-xs space-y-3">
                <div class="flex items-start gap-3">
                    <div class="p-2 bg-rose-100 rounded-sm text-rose-600 shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="space-y-1">
                        <h3 class="text-sm font-bold text-rose-900">
                            Nomor Resi Tidak Ditemukan
                        </h3>
                        <p class="text-xs text-rose-700 leading-relaxed font-medium">
                            Pesanan dengan nomor resi <strong class="font-mono text-rose-900 font-bold">'{{ $nomorResi }}'</strong> tidak ditemukan di database sistem CV Media Perkasa.
                        </p>
                        <p class="text-xs text-rose-600 mt-1">
                            Pastikan format resi yang Anda masukkan sudah benar (misal: <code class="font-mono bg-rose-100/60 px-1 py-0.5 rounded-xs font-bold">INV-YYYYMMDD-XXXX</code>) atau konfirmasikan ke kasir WhatsApp kami.
                        </p>
                    </div>
                </div>

                <div class="pt-3 border-t border-rose-200 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <span class="text-rose-700">Perlu bantuan mencari pesanan Anda?</span>
                    <a href="https://wa.me/628115452022?text={{ urlencode('Halo Kasir CV Media Perkasa, saya ingin menanyakan status pesanan saya dengan nomor resi: ' . $nomorResi) }}"
                       target="_blank"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-sm border border-emerald-700 transition-colors shadow-xs">
                        <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                        </svg>
                        <span>Konfirmasi via WhatsApp</span>
                    </a>
                </div>
            </div>
        @endif

        <!-- ============================================================= -->
        <!-- HASIL PENCARIAN: RESI DITEMUKAN                               -->
        <!-- ============================================================= -->
        @if($order)
            @php
                $status = $order->status;
                $step = 1; // 1 = Menunggu Pembayaran, 2 = Diproses, 3 = Selesai/Siap Diambil

                if (in_array($status, ['menunggu_pembayaran', 'menunggu', 'menunggu_validasi_bayar', 'verifikasi'])) {
                    $step = 1;
                } elseif (in_array($status, ['diproses', 'proses_cetak', 'menunggu_acc_desain'])) {
                    $step = 2;
                } elseif (in_array($status, ['siap_diambil', 'selesai', 'sedang_dikirim'])) {
                    $step = 3;
                }

                $badgeClass = 'bg-amber-50 text-amber-800 border-amber-300';
                $statusLabel = 'Menunggu Pembayaran';

                if ($status === 'menunggu_pembayaran' || $status === 'menunggu') {
                    $badgeClass = 'bg-amber-50 text-amber-800 border-amber-300';
                    $statusLabel = 'Menunggu Pembayaran';
                } elseif ($status === 'menunggu_validasi_bayar' || $status === 'menunggu_validasi' || $status === 'verifikasi') {
                    $badgeClass = 'bg-blue-50 text-blue-800 border-blue-300';
                    $statusLabel = 'Validasi Pembayaran';
                } elseif ($status === 'menunggu_acc_desain') {
                    $badgeClass = 'bg-purple-50 text-purple-800 border-purple-300';
                    $statusLabel = 'Menunggu ACC Desain';
                } elseif ($status === 'diproses' || $status === 'proses_cetak') {
                    $badgeClass = 'bg-cyan-50 text-cyan-800 border-cyan-300';
                    $statusLabel = 'Sedang Diproses Cetak';
                } elseif ($status === 'siap_diambil') {
                    $badgeClass = 'bg-teal-50 text-teal-800 border-teal-300';
                    $statusLabel = 'Siap Diambil di Workshop';
                } elseif ($status === 'selesai' || $status === 'sedang_dikirim') {
                    $badgeClass = 'bg-emerald-50 text-emerald-800 border-emerald-300';
                    $statusLabel = 'Pesanan Selesai';
                } elseif ($status === 'dibatalkan') {
                    $badgeClass = 'bg-rose-50 text-rose-800 border-rose-300';
                    $statusLabel = 'Pesanan Dibatalkan';
                }
            @endphp

            <div class="space-y-6">

                <!-- STEPPER TIMELINE STATUS (3 TAHAP UTAMA) -->
                <div class="bg-white border border-slate-200 rounded-sm p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block">Progres Pengerjaan</span>
                            <h3 class="text-base font-extrabold text-slate-900">Alur Status Pesanan</h3>
                        </div>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-sm border text-xs font-bold uppercase tracking-wider {{ $badgeClass }}">
                            <span class="w-2 h-2 rounded-full bg-current"></span>
                            <span>{{ $statusLabel }}</span>
                        </span>
                    </div>

                    <!-- Visual Stepper Progress Bar -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Step 1: Menunggu Pembayaran -->
                        <div class="p-4 rounded-sm border {{ $step >= 1 ? 'border-cyan-500 bg-cyan-50/40' : 'border-slate-200 bg-slate-50' }} space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-7 h-7 rounded-sm {{ $step >= 1 ? 'bg-cyan-600 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-bold text-xs">
                                    @if($step > 1)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        1
                                    @endif
                                </div>
                                <span class="text-[10px] font-mono font-bold uppercase {{ $step >= 1 ? 'text-cyan-700' : 'text-slate-400' }}">
                                    {{ $step > 1 ? 'Selesai' : ($step === 1 ? 'Tahap Saat Ini' : 'Menunggu') }}
                                </span>
                            </div>
                            <h4 class="text-xs font-bold {{ $step >= 1 ? 'text-slate-900' : 'text-slate-500' }}">Menunggu Pembayaran</h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Pesanan terdaftar di sistem. Konfirmasi pembayaran manual kasir atau upload bukti transfer.
                            </p>
                        </div>

                        <!-- Step 2: Sedang Diproses Cetak -->
                        <div class="p-4 rounded-sm border {{ $step >= 2 ? 'border-cyan-500 bg-cyan-50/40' : 'border-slate-200 bg-slate-50' }} space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-7 h-7 rounded-sm {{ $step >= 2 ? 'bg-cyan-600 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-bold text-xs">
                                    @if($step > 2)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        2
                                    @endif
                                </div>
                                <span class="text-[10px] font-mono font-bold uppercase {{ $step >= 2 ? 'text-cyan-700' : 'text-slate-400' }}">
                                    {{ $step > 2 ? 'Selesai' : ($step === 2 ? 'Tahap Saat Ini' : 'Menunggu') }}
                                </span>
                            </div>
                            <h4 class="text-xs font-bold {{ $step >= 2 ? 'text-slate-900' : 'text-slate-500' }}">Diproses & Dicetak</h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Pembayaran terverifikasi. File desain disiapkan dan dicetak oleh mesin workshop Media Perkasa.
                            </p>
                        </div>

                        <!-- Step 3: Selesai / Siap Diambil -->
                        <div class="p-4 rounded-sm border {{ $step >= 3 ? 'border-emerald-500 bg-emerald-50/40' : 'border-slate-200 bg-slate-50' }} space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="w-7 h-7 rounded-sm {{ $step >= 3 ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-500' }} flex items-center justify-center font-bold text-xs">
                                    @if($step >= 3)
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @else
                                        3
                                    @endif
                                </div>
                                <span class="text-[10px] font-mono font-bold uppercase {{ $step >= 3 ? 'text-emerald-700' : 'text-slate-400' }}">
                                    {{ $step >= 3 ? 'Siap / Selesai' : 'Tahap Akhir' }}
                                </span>
                            </div>
                            <h4 class="text-xs font-bold {{ $step >= 3 ? 'text-slate-900' : 'text-slate-500' }}">
                                {{ $order->opsi_pengiriman === 'kurir_lokal' ? 'Dikirim Kurir' : 'Siap Diambil di Workshop' }}
                            </h4>
                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Cetakan telah melalui quality control dan siap diambil di toko atau dikirimkan ke alamat Anda.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- KARTU RINGKASAN DETAIL PESANAN -->
                <div class="bg-white border border-slate-200 rounded-sm p-6 sm:p-8 shadow-xs space-y-6">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider block">Faktur Transaksi Pelanggan</span>
                            <h3 class="text-xl sm:text-2xl font-black text-slate-900 font-mono tracking-tight">{{ $order->nomor_resi }}</h3>
                        </div>
                        <div class="text-xs text-slate-500 sm:text-right font-medium">
                            <span>Waktu Pesan:</span>
                            <p class="font-mono text-slate-800 font-bold mt-0.5">{{ $order->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                        </div>
                    </div>

                    <!-- Grid Detail Spesifikasi -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-sm">
                            <span class="text-slate-400 font-semibold uppercase tracking-wider block">Nama Pemesan</span>
                            <p class="text-sm font-bold text-slate-900 mt-1">{{ $order->nama_pelanggan }}</p>
                            <p class="text-[11px] text-slate-500 font-mono mt-0.5">{{ $order->no_wa }}</p>
                        </div>

                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-sm">
                            <span class="text-slate-400 font-semibold uppercase tracking-wider block">Produk Percetakan</span>
                            <p class="text-sm font-bold text-slate-900 mt-1 truncate">{{ $order->product->nama_produk ?? 'Percetakan' }}</p>
                            <p class="text-[11px] text-slate-500 font-mono mt-0.5">
                                {{ $order->jumlah }} {{ $order->product->satuan ?? 'Pcs' }}
                                @if($order->panjang && $order->lebar)
                                    ({{ $order->panjang }}x{{ $order->lebar }} cm)
                                @endif
                            </p>
                        </div>

                        <div class="p-3.5 bg-slate-50 border border-slate-200 rounded-sm">
                            <span class="text-slate-400 font-semibold uppercase tracking-wider block">Metode Pengiriman</span>
                            <p class="text-sm font-bold text-slate-900 mt-1">
                                {{ $order->opsi_pengiriman === 'kurir_lokal' ? '🛵 Kurir Lokal Batam' : '🏪 Ambil Langsung di Toko' }}
                            </p>
                            <p class="text-[11px] text-slate-500 mt-0.5 truncate">
                                {{ $order->alamat_pengiriman ?: 'Workshop CV Media Perkasa Batam Centre' }}
                            </p>
                        </div>

                        <div class="p-3.5 bg-cyan-50 border border-cyan-200 rounded-sm">
                            <span class="text-cyan-800 font-semibold uppercase tracking-wider block">Total Tagihan Bayar</span>
                            <p class="text-base font-sans font-extrabold tracking-tight text-cyan-600 mt-1">
                                Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </p>
                            <p class="text-[11px] text-cyan-700 font-medium mt-0.5">
                                Status: {{ $order->bukti_transfer ? 'Terverifikasi' : 'Menunggu Bayar' }}
                            </p>
                        </div>
                    </div>

                    <!-- Informasi Aksi Lanjutan Pelanggan -->
                    <div class="p-4 bg-slate-900 text-white rounded-sm border border-slate-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="space-y-1 text-xs">
                            <h4 class="font-bold text-white text-sm">Butuh Konfirmasi Cepat dengan Kasir?</h4>
                            <p class="text-slate-300 leading-relaxed">
                                Anda dapat mengonfirmasi berkas desain, transfer pembayaran, atau menanyakan perkiraan waktu selesai cetak langsung ke kasir workshop.
                            </p>
                        </div>

                        <a href="https://wa.me/628115452022?text={{ urlencode('Halo Kasir CV Media Perkasa, saya ingin menanyakan pesanan saya #' . $order->nomor_resi . ' atas nama ' . $order->nama_pelanggan . '.') }}"
                           target="_blank"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-sm border border-emerald-700 shadow-xs transition-colors shrink-0">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                            </svg>
                            <span>Chat Kasir WhatsApp</span>
                        </a>
                    </div>
                </div>

            </div>
        @endif

    </div>
</div>
@endsection
