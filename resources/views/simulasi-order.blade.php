@extends('layouts.app')

@section('title', 'Mulai Pesan & Estimasi Harga - Media Perkasa Batam')

@section('content')
    <!-- Header Halaman Mulai Pesan -->
    <section class="bg-slate-900 py-12 sm:py-16 border-b border-slate-800">
        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto text-center">
            <span class="inline-block px-3 py-1 bg-cyan-500/10 border border-cyan-400/30 text-cyan-300 rounded-sm text-xs font-bold uppercase tracking-wider mb-4">
                Formulir Pemesanan Real-Time
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">
                Mulai Pesan & <span class="text-cyan-400">Estimasi Harga</span>
            </h1>
            <p class="max-w-2xl mx-auto text-slate-300 text-sm sm:text-base mt-3 leading-relaxed">
                Pilih produk percetakan, tentukan kuantitas atau ukuran, dan kirim pesanan Anda langsung dalam 1 formulir praktis.
            </p>
        </div>
    </section>

    <!-- Section Form Simulasi Order Fungsional -->
    <section class="py-8 sm:py-12 bg-transparent relative overflow-hidden">
        <!-- Radial Glow Lembut di Belakang Form -->
        <div class="absolute top-1/4 right-10 w-[500px] h-[350px] bg-cyan-200/20 rounded-full blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute bottom-1/4 left-10 w-[500px] h-[350px] bg-cyan-200/15 rounded-full blur-3xl pointer-events-none -z-10"></div>

        <div class="w-full max-w-[1800px] px-6 lg:px-12 mx-auto">
            <!-- Card Form Simulasi Order -->
            <div class="bg-white border border-slate-200 rounded-md p-6 sm:p-10 shadow-sm relative overflow-hidden">
                <!-- Accent top border bar Biru/Cyan -->
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-cyan-600"></div>

                <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data" id="orderSimulationForm" onsubmit="return validateOrderForm()">
                    @csrf

                    <!-- Layout 2 Kolom: Kiri (Produk & Estimasi), Kanan (Data Pemesan & Pengiriman) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-start">

                        <!-- ======================================================= -->
                        <!-- KOLOM KIRI: PRODUK, FOTO BESAR, DIMENSI, & ESTIMASI      -->
                        <!-- ======================================================= -->
                        <div class="lg:col-span-6 space-y-6">
                            <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-600 block">Langkah 1</span>
                                    <h2 class="text-lg font-bold text-slate-900">Pilih Produk & Spesifikasi Cetak</h2>
                                </div>
                                <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-sm border border-slate-200">Katalog Online</span>
                            </div>

                            <!-- Komponen Livewire Pemilihan Produk Bergaya E-Commerce -->
                            <div>
                                @livewire('order-simulator')
                            </div>

                            <!-- Dimension Inputs (Panjang & Lebar) -->
                            <div id="dimensiContainer" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="panjang" class="block text-sm font-bold text-slate-700 mb-2">Panjang (cm) <span class="text-rose-500">*</span></label>
                                    <div class="relative">
                                        <input type="number" id="panjang" name="panjang" value="200" min="1" oninput="hitungHarga()" placeholder="Contoh: 200"
                                               class="w-full px-4 py-3 bg-white border border-slate-300 rounded-sm text-slate-800 font-medium focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all pl-4 pr-12">
                                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-xs font-semibold text-slate-400">cm</span>
                                    </div>
                                </div>

                                <div>
                                    <label for="lebar" class="block text-sm font-bold text-slate-700 mb-2">Lebar (cm) <span class="text-rose-500">*</span></label>
                                    <div class="relative">
                                        <input type="number" id="lebar" name="lebar" value="100" min="1" oninput="hitungHarga()" placeholder="Contoh: 100"
                                               class="w-full px-4 py-3 bg-white border border-slate-300 rounded-sm text-slate-800 font-medium focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all pl-4 pr-12">
                                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-xs font-semibold text-slate-400">cm</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Quantity Input & Live Preview Total Harga -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-center">
                                <div>
                                    <label for="jumlah" class="block text-sm font-bold text-slate-700 mb-2">Jumlah (Pcs / Lembar) <span class="text-rose-500">*</span></label>
                                    <input type="number" id="jumlah" name="jumlah" value="1" min="1" oninput="hitungHarga()" placeholder="1" required
                                           class="w-full px-4 py-3 bg-white border border-slate-300 rounded-sm text-slate-800 font-medium focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all">
                                </div>

                                <!-- Live Price Result Preview Box -->
                                <div class="p-4 rounded-sm bg-cyan-50 border border-cyan-200 flex flex-col justify-center">
                                    <span class="text-xs font-semibold text-cyan-800 uppercase tracking-wide">Estimasi Total Harga:</span>
                                    <span id="displayHarga" class="text-2xl font-sans font-extrabold tracking-tight text-cyan-600 mt-0.5">Rp 0</span>
                                    <span id="rincianLuas" class="text-[11px] text-cyan-900 font-medium mt-0.5">Pilih produk percetakan di atas</span>
                                </div>
                            </div>
                        </div>

                        <!-- ======================================================= -->
                        <!-- KOLOM KANAN: IDENTITAS PEMESAN, PENGIRIMAN, DESAIN & CTA -->
                        <!-- ======================================================= -->
                        <div class="lg:col-span-6 space-y-6 lg:border-l lg:border-slate-200 lg:pl-10">
                            <div class="border-b border-slate-200 pb-3 flex items-center justify-between">
                                <div>
                                    <span class="text-xs font-bold uppercase tracking-wider text-cyan-600 block">Langkah 2</span>
                                    <h2 class="text-lg font-bold text-slate-900">Data Pemesan & Pengiriman</h2>
                                </div>
                                <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-sm border border-slate-200">Checkout</span>
                            </div>

                            <!-- Notifikasi Jika User Sudah Login (Member) -->
                            @auth
                                @if(auth()->user()->role !== 'admin')
                                    <div class="p-3.5 rounded-sm bg-cyan-50 border border-cyan-200 text-xs text-cyan-950 flex flex-col gap-1.5">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-cyan-600"></span>
                                            <span>Tersambung: <strong>{{ auth()->user()->name }}</strong></span>
                                        </div>
                                        <p class="text-[11px] text-cyan-800">Pesanan ini akan otomatis masuk ke riwayat transaksi dasbor akun Anda.</p>
                                    </div>
                                @endif
                            @endauth

                            <!-- Pesan Error Validasi -->
                            @if (isset($errors) && $errors->any())
                                <div class="p-3.5 rounded-sm bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                                    <p class="font-bold mb-1">Mohon periksa data pesanan Anda:</p>
                                    <ul class="list-disc list-inside space-y-0.5 text-rose-700">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Input Nama Pelanggan & WhatsApp -->
                            <div class="space-y-4">
                                <div>
                                    <label for="nama_pelanggan" class="block text-sm font-bold text-slate-700 mb-2">Nama Pelanggan <span class="text-rose-500">*</span></label>
                                    <input type="text" id="nama_pelanggan" name="nama_pelanggan"
                                           value="{{ old('nama_pelanggan', (auth()->check() && auth()->user()->role !== 'admin') ? auth()->user()->name : '') }}"
                                           required placeholder="Contoh: Budi Santoso"
                                           class="w-full px-4 py-3 bg-white border border-slate-300 rounded-sm text-slate-800 font-medium focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all placeholder:text-slate-400">
                                </div>

                                <div>
                                    <label for="no_wa" class="block text-sm font-bold text-slate-700 mb-2">Nomor WhatsApp <span class="text-rose-500">*</span></label>
                                    <input type="tel" id="no_wa" name="no_wa"
                                           value="{{ old('no_wa', (auth()->check() && auth()->user()->role !== 'admin') ? auth()->user()->no_wa : '') }}"
                                           required placeholder="Contoh: 081234567890"
                                           class="w-full px-4 py-3 bg-white border border-slate-300 rounded-sm text-slate-800 font-medium focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all placeholder:text-slate-400">
                                </div>
                            </div>

                            <!-- Opsi Pengiriman (Radio Buttons) -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Opsi Pengiriman <span class="text-rose-500">*</span></label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <label class="flex items-start gap-3 p-3 bg-white border border-slate-300 rounded-sm cursor-pointer hover:border-cyan-500 transition-colors">
                                        <input type="radio" name="opsi_pengiriman" value="ambil_toko" onchange="togglePengiriman(this.value)"
                                               {{ old('opsi_pengiriman', 'ambil_toko') === 'ambil_toko' ? 'checked' : '' }}
                                               class="w-4 h-4 text-cyan-600 border-slate-300 focus:ring-cyan-500 mt-0.5">
                                        <div>
                                            <span class="block text-xs font-bold text-slate-800">🏪 Ambil di Toko</span>
                                            <span class="block text-[11px] text-slate-500 mt-0.5">Workshop Batam</span>
                                        </div>
                                    </label>

                                    <label class="flex items-start gap-3 p-3 bg-white border border-slate-300 rounded-sm cursor-pointer hover:border-cyan-500 transition-colors">
                                        <input type="radio" name="opsi_pengiriman" value="kurir_lokal" onchange="togglePengiriman(this.value)"
                                               {{ old('opsi_pengiriman') === 'kurir_lokal' ? 'checked' : '' }}
                                               class="w-4 h-4 text-cyan-600 border-slate-300 focus:ring-cyan-500 mt-0.5">
                                        <div>
                                            <span class="block text-xs font-bold text-slate-800">🛵 Kurir Lokal</span>
                                            <span class="block text-[11px] text-slate-500 mt-0.5">Khusus Batam</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Alamat Pengiriman (Muncul jika Opsi Kurir Lokal dipilih) -->
                            <div id="wrapperAlamat" class="{{ old('opsi_pengiriman', 'ambil_toko') === 'kurir_lokal' ? '' : 'hidden' }}">
                                <div class="flex items-center justify-between mb-2">
                                    <label for="alamat_pengiriman" class="block text-sm font-bold text-slate-700">Alamat Lengkap Pengiriman <span class="text-rose-500">*</span></label>
                                    <span class="text-xs font-semibold text-cyan-700 bg-cyan-50 px-2 py-0.5 rounded-sm border border-cyan-200">Area Batam</span>
                                </div>
                                <textarea id="alamat_pengiriman" name="alamat_pengiriman" rows="3" placeholder="Tuliskan alamat lengkap di Batam (Kecamatan, Kelurahan, Nama Jalan, Patokan)..."
                                          class="w-full px-4 py-3 bg-white border border-slate-300 rounded-sm text-slate-800 font-medium focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all placeholder:text-slate-400 text-sm">{{ old('alamat_pengiriman', auth()->user()->alamat ?? '') }}</textarea>
                            </div>

                            <!-- Opsi Desain (Radio Buttons) -->
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Opsi File / Desain <span class="text-rose-500">*</span></label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <label class="flex items-start gap-3 p-3 bg-white border border-slate-300 rounded-sm cursor-pointer hover:border-cyan-500 transition-colors">
                                        <input type="radio" name="opsi_desain" value="upload_sendiri" onchange="toggleDesain(this.value)"
                                               {{ old('opsi_desain', 'upload_sendiri') === 'upload_sendiri' ? 'checked' : '' }}
                                               class="w-4 h-4 text-cyan-600 border-slate-300 focus:ring-cyan-500 mt-0.5">
                                        <div>
                                            <span class="block text-xs font-bold text-slate-800">📁 Punya Desain</span>
                                            <span class="block text-[11px] text-slate-500 mt-0.5">PDF, JPG, CDR</span>
                                        </div>
                                    </label>

                                    <label class="flex items-start gap-3 p-3 bg-white border border-slate-300 rounded-sm cursor-pointer hover:border-cyan-500 transition-colors">
                                        <input type="radio" name="opsi_desain" value="bantuan_desain" onchange="toggleDesain(this.value)"
                                               {{ old('opsi_desain', 'upload_sendiri') === 'bantuan_desain' ? 'checked' : '' }}
                                               class="w-4 h-4 text-cyan-600 border-slate-300 focus:ring-cyan-500 mt-0.5">
                                        <div>
                                            <span class="block text-xs font-bold text-slate-800">✏️ Butuh Bantuan</span>
                                            <span class="block text-[11px] text-slate-500 mt-0.5">Bantuan Desainer</span>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Upload File Desain (Jika Sudah Punya Desain) -->
                            <div id="wrapperUploadDesain" class="{{ old('opsi_desain', 'upload_sendiri') === 'bantuan_desain' ? 'hidden' : '' }}">
                                <div class="flex items-center justify-between mb-2">
                                    <label for="file_desain" class="block text-sm font-bold text-slate-700">Unggah Desain Siap Cetak <span class="text-xs font-normal text-slate-400">(Opsional)</span></label>
                                    <span class="text-xs text-slate-500 font-medium">PDF, JPG, PNG, CDR</span>
                                </div>
                                <input type="file" id="file_desain" name="file_desain" accept=".pdf,.jpg,.jpeg,.png,.cdr"
                                       class="w-full px-4 py-2.5 bg-white border border-slate-300 rounded-sm text-slate-700 font-medium file:mr-3 file:py-1.5 file:px-3 file:rounded-sm file:border-0 file:text-xs file:font-semibold file:bg-cyan-50 file:text-cyan-700 hover:file:bg-cyan-100 cursor-pointer focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all text-xs">
                                <p class="text-[11px] text-slate-400 mt-1">*Maks 50MB. File juga bisa dikirimkan lewat WhatsApp.</p>
                            </div>

                            <!-- Deskripsi Bantuan Desain (Jika Butuh Bantuan Desain) -->
                            <div id="wrapperDeskripsiDesain" class="{{ old('opsi_desain', 'upload_sendiri') === 'bantuan_desain' ? '' : 'hidden' }}">
                                <div class="flex items-center justify-between mb-2">
                                    <label for="deskripsi_desain" class="block text-sm font-bold text-slate-700">Deskripsi / Konsep Desain <span class="text-rose-500">*</span></label>
                                    <span class="text-xs text-slate-500 font-medium">Instruksi</span>
                                </div>
                                <textarea id="deskripsi_desain" name="deskripsi_desain" rows="3" placeholder="Tuliskan teks, warna, tema, atau konsep desain yang Anda inginkan..."
                                          class="w-full px-4 py-3 bg-white border border-slate-300 rounded-sm text-slate-800 font-medium focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 transition-all placeholder:text-slate-400 text-sm">{{ old('deskripsi_desain') }}</textarea>
                            </div>

                            <!-- Tombol Submit (Flat Solid rounded-sm Cyan) -->
                            <div class="pt-2">
                                <button type="submit"
                                        class="w-full py-4 px-6 rounded-sm bg-cyan-600 hover:bg-cyan-700 text-white font-bold text-base border border-cyan-700 shadow-xs transition-colors flex items-center justify-center gap-3 cursor-pointer">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/>
                                    </svg>
                                    <span>Hitung Harga & Pesan Sekarang</span>
                                </button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Modal Lightbox Pratinjau Foto Produk Penuh (Flat Corporate, Zero AI Slop, No Backdrop Blur) -->
    <div id="imageLightboxModal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <!-- Solid dark backdrop bg-black/80 -->
        <div class="fixed inset-0 bg-black/80 transition-opacity" onclick="closeImageLightbox()"></div>
        
        <div class="flex min-h-full items-center justify-center p-4 text-center">
            <div class="relative transform overflow-hidden rounded-sm bg-white text-left shadow-2xl border border-slate-300 transition-all sm:my-8 max-w-4xl w-full">
                <!-- Header Lightbox -->
                <div class="flex items-center justify-between px-5 py-3.5 bg-slate-50 border-b border-slate-200">
                    <div class="flex items-center gap-2 truncate pr-4">
                        <span class="w-2.5 h-2.5 rounded-full bg-cyan-600 shrink-0"></span>
                        <h4 id="lightboxTitle" class="text-sm font-bold text-slate-900 truncate">Pratinjau Foto Produk</h4>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <span id="lightboxCounter" class="hidden text-xs font-mono font-bold text-slate-600 bg-slate-200 px-2 py-0.5 rounded-xs"></span>
                        <button type="button" onclick="closeImageLightbox()" class="text-slate-400 hover:text-slate-700 p-1.5 rounded-sm transition-colors cursor-pointer" title="Tutup Pratinjau (ESC)">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Area Tampilan Foto Full Resolution dengan Tombol Navigasi Prev/Next -->
                <div class="relative bg-slate-950 p-4 sm:p-6 flex items-center justify-center min-h-[350px] max-h-[75vh] select-none">
                    <!-- Tombol Prev -->
                    <button type="button" 
                            id="lightboxBtnPrev" 
                            onclick="lightboxPrev()" 
                            class="hidden absolute left-3 sm:left-4 z-10 p-2.5 rounded-sm bg-slate-900/80 hover:bg-cyan-600 text-white transition-colors cursor-pointer border border-slate-700 shadow-md"
                            title="Foto Sebelumnya (Panah Kiri)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <img id="lightboxImage" src="" alt="Pratinjau Foto Produk Penuh" class="max-w-full max-h-[70vh] object-contain rounded-xs shadow-md">

                    <!-- Tombol Next -->
                    <button type="button" 
                            id="lightboxBtnNext" 
                            onclick="lightboxNext()" 
                            class="hidden absolute right-3 sm:right-4 z-10 p-2.5 rounded-sm bg-slate-900/80 hover:bg-cyan-600 text-white transition-colors cursor-pointer border border-slate-700 shadow-md"
                            title="Foto Selanjutnya (Panah Kanan)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

                <!-- Footer Lightbox -->
                <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200">
                    <!-- Strip Thumbnail jika terdapat lebih dari 1 foto -->
                    <div id="lightboxThumbStrip" class="hidden flex items-center justify-center gap-2 mb-3 overflow-x-auto pb-1 scrollbar-none"></div>

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
                        <div class="flex items-center gap-2">
                            <span class="font-medium text-slate-600">CV Media Perkasa Batam &bull; Digital Printing & Advertising</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-[11px] text-slate-400 hidden sm:inline">Navigasi: &larr; &rarr; / ESC</span>
                            <button type="button" onclick="closeImageLightbox()" class="px-4 py-1.5 bg-white border border-slate-300 hover:bg-slate-100 rounded-sm text-slate-700 font-semibold transition-colors cursor-pointer text-xs">
                                Tutup Pratinjau
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function validateOrderForm() {
        const livewireIdInput = document.getElementById('produkSelectLivewire');
        if (!livewireIdInput || !livewireIdInput.value) {
            alert('Silakan pilih salah satu produk percetakan terlebih dahulu dari katalog.');
            const searchInput = document.getElementById('searchProdukInput');
            if (searchInput) searchInput.focus();
            return false;
        }
        return true;
    }

    function hitungHarga() {
        const livewireIdInput = document.getElementById('produkSelectLivewire');
        const hargaInput = document.getElementById('selectedProductHarga');
        const satuanInput = document.getElementById('selectedProductSatuan');
        const namaInput = document.getElementById('selectedProductNama');
        const dimensiContainer = document.getElementById('dimensiContainer');
        const inputPanjang = document.getElementById('panjang');
        const inputLebar = document.getElementById('lebar');

        if (!livewireIdInput || !livewireIdInput.value) {
            document.getElementById('displayHarga').innerText = 'Rp 0';
            document.getElementById('rincianLuas').innerText = 'Pilih produk percetakan di atas';
            if (dimensiContainer) dimensiContainer.classList.add('hidden');
            return;
        }

        const hargaSatuan = parseInt(hargaInput ? hargaInput.value : 0) || 0;
        const satuan = (satuanInput ? satuanInput.value : '').toLowerCase();
        const namaProduk = namaInput ? namaInput.value : '';

        // Tampilkan input dimensi jika satuan adalah meter / m2
        const isM2 = satuan === 'm2' || satuan === 'meter';
        if (dimensiContainer) {
            if (isM2) {
                dimensiContainer.classList.remove('hidden');
                if (inputPanjang) inputPanjang.required = true;
                if (inputLebar) inputLebar.required = true;
            } else {
                dimensiContainer.classList.add('hidden');
                if (inputPanjang) inputPanjang.required = false;
                if (inputLebar) inputLebar.required = false;
            }
        }

        const panjang = inputPanjang ? (parseFloat(inputPanjang.value) || 0) : 0;
        const lebar = inputLebar ? (parseFloat(inputLebar.value) || 0) : 0;
        const jumlah = parseInt(document.getElementById('jumlah').value) || 1;

        let total = 0;
        if (isM2) {
            // Kalkulasi Luas m2 (panjang x lebar / 10000), minimal 1 m2 per pcs
            const luasM2 = (panjang / 100) * (lebar / 100);
            const effectiveLuas = Math.max(luasM2, 1);
            total = Math.round(effectiveLuas * hargaSatuan * jumlah);
            document.getElementById('rincianLuas').innerText = `Luas: ${luasM2.toFixed(2)} m² (${panjang} x ${lebar} cm x ${jumlah} Pcs)`;
        } else {
            // Perhitungan harga per unit/pcs/box/rim
            total = Math.round(hargaSatuan * jumlah);
            const satuanLabel = satuan ? satuan.toUpperCase() : 'PCS';
            document.getElementById('rincianLuas').innerText = `Jumlah: ${jumlah} ${satuanLabel} @ Rp ${hargaSatuan.toLocaleString('id-ID')}`;
        }

        // Format Currency Rupiah
        const formattedTotal = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        }).format(total);

        document.getElementById('displayHarga').innerText = formattedTotal;

        return { namaProduk, panjang, lebar, jumlah, total: formattedTotal };
    }

    // Tangkap event saat produk dipilih atau diganti di Livewire
    window.addEventListener('product-selected', (event) => {
        setTimeout(hitungHarga, 50);
    });

    window.addEventListener('product-cleared', () => {
        setTimeout(hitungHarga, 50);
    });

    function togglePengiriman(val) {
        const wrapper = document.getElementById('wrapperAlamat');
        if (val === 'kurir_lokal') {
            wrapper.classList.remove('hidden');
        } else {
            wrapper.classList.add('hidden');
        }
    }

    function toggleDesain(val) {
        const wrapperUpload = document.getElementById('wrapperUploadDesain');
        const wrapperDeskripsi = document.getElementById('wrapperDeskripsiDesain');
        if (val === 'bantuan_desain') {
            wrapperUpload.classList.add('hidden');
            wrapperDeskripsi.classList.remove('hidden');
        } else {
            wrapperUpload.classList.remove('hidden');
            wrapperDeskripsi.classList.add('hidden');
        }
    }

    // State Lightbox Galeri Foto Produk
    window.galleryImages = [];
    window.galleryIndex = 0;
    window.galleryTitle = '';

    window.openImageGallery = function(urls, title, initialIndex = 0) {
        if (!urls || urls.length === 0) return;
        window.galleryImages = Array.isArray(urls) ? urls : [urls];
        window.galleryTitle = title || 'Pratinjau Foto Produk';
        window.galleryIndex = Math.max(0, Math.min(initialIndex, window.galleryImages.length - 1));

        renderLightboxState();

        const modal = document.getElementById('imageLightboxModal');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    };

    function renderLightboxState() {
        const lightboxImg = document.getElementById('lightboxImage');
        const lightboxTitle = document.getElementById('lightboxTitle');
        const lightboxCounter = document.getElementById('lightboxCounter');
        const btnPrev = document.getElementById('lightboxBtnPrev');
        const btnNext = document.getElementById('lightboxBtnNext');
        const thumbStrip = document.getElementById('lightboxThumbStrip');

        if (!lightboxImg || window.galleryImages.length === 0) return;

        lightboxImg.src = window.galleryImages[window.galleryIndex];
        if (lightboxTitle) lightboxTitle.textContent = window.galleryTitle;

        const count = window.galleryImages.length;
        if (count > 1) {
            if (lightboxCounter) {
                lightboxCounter.textContent = `Foto ${window.galleryIndex + 1} dari ${count}`;
                lightboxCounter.classList.remove('hidden');
            }
            if (btnPrev) btnPrev.classList.remove('hidden');
            if (btnNext) btnNext.classList.remove('hidden');

            if (thumbStrip) {
                thumbStrip.innerHTML = '';
                thumbStrip.classList.remove('hidden');
                window.galleryImages.forEach((url, i) => {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `w-11 h-11 rounded-xs border overflow-hidden shrink-0 transition-all cursor-pointer bg-white ${i === window.galleryIndex ? 'ring-2 ring-cyan-500 border-transparent' : 'border-slate-300 opacity-60 hover:opacity-100'}`;
                    btn.innerHTML = `<img src="${url}" alt="Thumbnail ${i + 1}" class="w-full h-full object-cover">`;
                    btn.onclick = () => {
                        window.galleryIndex = i;
                        renderLightboxState();
                    };
                    thumbStrip.appendChild(btn);
                });
            }
        } else {
            if (lightboxCounter) lightboxCounter.classList.add('hidden');
            if (btnPrev) btnPrev.classList.add('hidden');
            if (btnNext) btnNext.classList.add('hidden');
            if (thumbStrip) thumbStrip.classList.add('hidden');
        }
    }

    function lightboxNext() {
        if (window.galleryImages.length > 1) {
            window.galleryIndex = (window.galleryIndex + 1) % window.galleryImages.length;
            renderLightboxState();
        }
    }

    function lightboxPrev() {
        if (window.galleryImages.length > 1) {
            window.galleryIndex = (window.galleryIndex - 1 + window.galleryImages.length) % window.galleryImages.length;
            renderLightboxState();
        }
    }

    // Lightbox Preview Foto Produk (Fallback legacy handler)
    function openImageLightbox() {
        const imgEl = document.getElementById('productImage');
        const namaInput = document.getElementById('selectedProductNama');
        if (!imgEl || !imgEl.src) return;

        const productName = namaInput ? namaInput.value : 'Pratinjau Foto Produk';
        window.openImageGallery([imgEl.src], productName, 0);
    }

    function closeImageLightbox() {
        const modal = document.getElementById('imageLightboxModal');
        if (modal) {
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    document.addEventListener('keydown', function(e) {
        const modal = document.getElementById('imageLightboxModal');
        const isOpen = modal && !modal.classList.contains('hidden');
        if (!isOpen) return;

        if (e.key === 'Escape') {
            closeImageLightbox();
        } else if (e.key === 'ArrowRight') {
            lightboxNext();
        } else if (e.key === 'ArrowLeft') {
            lightboxPrev();
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        hitungHarga();
    });
</script>
@endpush
