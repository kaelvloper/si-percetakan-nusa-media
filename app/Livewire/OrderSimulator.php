<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class OrderSimulator extends Component
{
    use WithFileUploads;

    public $search = '';
    public $filterSatuan = 'semua';
    public $selectedProduct = null;
    public $produkList = [];

    public $product_id = null;
    public $produk_id = null;
    public $produk = null;

    public $panjang = 200;
    public $lebar = 100;
    public $jumlah = 1;
    public $nama_pelanggan = '';
    public $no_wa = '';
    public $opsi_pengiriman = 'ambil_toko';
    public $alamat_pengiriman = '';
    public $opsi_desain = 'upload_sendiri';
    public $deskripsi_desain = '';
    public $file_desain = null;
    public $total_harga = 0;

    /**
     * Inisialisasi data pemesan dari sesi user yang sedang login jika ada.
     */
    public function mount(): void
    {
        if (Auth::check() && Auth::user()->role !== 'admin') {
            $user = Auth::user();
            $this->nama_pelanggan = $user->name ?? '';
            $this->no_wa = $user->no_wa ?? '';
            $this->alamat_pengiriman = $user->alamat ?? '';
        }

        if (request()->has('product_id')) {
            $this->selectProduct(request('product_id'));
        }
    }

    /**
     * Memilih produk percetakan dan mengosongkan pencarian agar grid rapi kembali.
     */
    public function selectProduct($id = null): void
    {
        if ($id) {
            $this->selectedProduct = Product::with('images')->find($id);
            $this->product_id = $id;
            $this->produk_id = $id;
            $this->produk = $id;
            $this->hitungTotalHarga();

            $this->dispatch('product-selected', [
                'id' => $this->selectedProduct?->id,
                'harga' => $this->selectedProduct?->harga,
                'satuan' => $this->selectedProduct?->satuan,
                'nama' => $this->selectedProduct?->nama_produk,
                'deskripsi' => $this->selectedProduct?->deskripsi,
                'gambar' => $this->selectedProduct?->gambar ? asset('storage/' . $this->selectedProduct->gambar) : '',
            ]);
        } else {
            $this->clearProduct();
        }
    }

    /**
     * Membatalkan produk terpilih (Ganti Produk).
     */
    public function clearProduct(): void
    {
        $this->selectedProduct = null;
        $this->product_id = null;
        $this->produk_id = null;
        $this->produk = null;
        $this->search = '';
        $this->total_harga = 0;
        $this->dispatch('product-cleared');
    }

    /**
     * Menghitung total perkalian harga x jumlah (x luas m2 jika produk meteran).
     */
    public function hitungTotalHarga(): int
    {
        if (!$this->selectedProduct) {
            $this->total_harga = 0;
            return 0;
        }

        $harga = (int) ($this->selectedProduct->harga ?: $this->selectedProduct->harga_dasar);
        $jumlah = max(1, (int) $this->jumlah);

        $satuan = strtolower($this->selectedProduct->satuan ?? '');
        $isUnit = in_array($satuan, ['pcs', 'rim', 'box', 'lembar'])
                  || $this->selectedProduct->kategori_hitungan === 'pcs';

        if ($isUnit) {
            $this->total_harga = $harga * $jumlah;
        } else {
            $pMeter = max(0.01, ((float) ($this->panjang ?: 100)) / 100);
            $lMeter = max(0.01, ((float) ($this->lebar ?: 100)) / 100);
            $luasM2 = max($pMeter * $lMeter, 1.0);
            $this->total_harga = (int) round($luasM2 * $harga * $jumlah);
        }

        return $this->total_harga;
    }

    /**
     * Menangani submission form pemesanan via Livewire.
     */
    public function submitOrder()
    {
        // Sinkronisasi ID produk ke semua alias variabel yang mungkin digunakan
        $id = $this->product_id ?? $this->produk_id ?? $this->produk ?? $this->selectedProduct?->id;
        $this->product_id = $id;
        $this->produk_id = $id;
        $this->produk = $id;

        $rules = [
            'product_id'      => 'required|exists:products,id',
            'nama_pelanggan'  => 'required|string',
            'no_wa'           => 'required|string',
            'opsi_pengiriman' => 'required',
            'opsi_desain'     => 'required',
            'jumlah'          => 'required|numeric|min:1',
        ];

        if ($this->opsi_pengiriman === 'kurir_lokal') {
            $rules['alamat_pengiriman'] = 'required|string';
        }

        if ($this->opsi_desain === 'bantuan_desain') {
            $rules['deskripsi_desain'] = 'required|string';
        } else {
            $rules['file_desain'] = 'nullable|file|max:51200';
        }

        $this->validate($rules, [
            'product_id.required'        => 'Silakan pilih produk percetakan terlebih dahulu.',
            'product_id.exists'          => 'Produk yang dipilih tidak ditemukan.',
            'nama_pelanggan.required'    => 'Nama pelanggan wajib diisi.',
            'no_wa.required'             => 'Nomor WhatsApp wajib diisi.',
            'opsi_pengiriman.required'   => 'Opsi pengiriman wajib dipilih.',
            'opsi_desain.required'       => 'Opsi desain wajib dipilih.',
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi jika memilih opsi Kurir Lokal Batam.',
            'deskripsi_desain.required'  => 'Mohon sertakan catatan/konsep desain jika memilih opsi Bantuan Desain.',
            'jumlah.required'            => 'Jumlah pesanan wajib diisi.',
            'jumlah.min'                 => 'Jumlah pesanan minimal 1.',
            'file_desain.file'           => 'Berkas desain harus berupa file yang valid.',
            'file_desain.max'            => 'Ukuran berkas desain maksimal 50MB.',
        ]);

        if (!$this->selectedProduct && $this->product_id) {
            $this->selectedProduct = Product::find($this->product_id);
        }

        if (!$this->selectedProduct) {
            $this->selectedProduct = Product::first();
        }

        $this->hitungTotalHarga();

        // Handle penyimpanan file desain jika diunggah
        $fileDesainPath = null;
        if ($this->file_desain) {
            $fileDesainPath = $this->file_desain->store('desain_pesanan', 'public');
        }

        // Generate Nomor Resi Unik format INV-YYYYMMDD-XXXX
        do {
            $randomSuffix = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $nomorResi = 'INV-' . date('Ymd') . '-' . $randomSuffix;
        } while (Order::where('nomor_resi', $nomorResi)->exists());

        $userId = Auth::check() ? Auth::id() : null;
        if (Auth::check() && Auth::user()->role == 'admin') {
            $userId = null;
        }

        $alamatFinal = $this->opsi_pengiriman === 'kurir_lokal'
            ? $this->alamat_pengiriman
            : ($this->alamat_pengiriman ?: 'Ambil di Toko CV Media Perkasa Batam');

        // Simpan data pesanan ke database
        $order = Order::create([
            'user_id'           => $userId,
            'nomor_resi'        => $nomorResi,
            'nama_pelanggan'    => $this->nama_pelanggan,
            'no_wa'             => $this->no_wa,
            'alamat_pengiriman' => $alamatFinal,
            'opsi_pengiriman'   => $this->opsi_pengiriman,
            'product_id'        => $this->selectedProduct->id,
            'panjang'           => $this->panjang,
            'lebar'             => $this->lebar,
            'jumlah'            => $this->jumlah,
            'total_harga'       => $this->total_harga,
            'opsi_desain'       => $this->opsi_desain,
            'deskripsi_desain'  => $this->deskripsi_desain,
            'file_desain'       => $fileDesainPath,
            'status'            => 'menunggu_pembayaran',
        ]);

        // JALUR 3: Pengguna Login Admin (Kasir / Offline) -> Redirect ke Detail Pesanan Admin
        if (Auth::check() && Auth::user()->role == 'admin') {
            return redirect()->route('admin.orders.show', $order->id)
                ->with('success', "Pesanan kasir/offline dengan nomor resi {$order->nomor_resi} berhasil dicatat!");
        }

        // JALUR 2: Pengguna Login (Member) -> Redirect ke Halaman Detail Invoice
        if (Auth::check()) {
            return redirect()->route('member.order.detail', $order->id)
                ->with('success', "Pesanan Anda dengan nomor resi {$order->nomor_resi} berhasil dibuat! Silakan lakukan pembayaran dan unggah bukti transfer.");
        }

        // JALUR 1: Pengguna Tamu (Guest) -> Redirect ke WhatsApp Kasir
        $namaProduk = $this->selectedProduct->nama_produk ?? 'Percetakan';
        $hargaFormatted = 'Rp ' . number_format($this->total_harga, 0, ',', '.');
        $labelPengiriman = $this->opsi_pengiriman === 'kurir_lokal' ? 'Kirim Kurir Lokal Batam' : 'Ambil di Toko';
        $labelDesain = $this->opsi_desain === 'bantuan_desain' ? 'Butuh Bantuan Desain' : 'Sudah Punya Desain Sendiri';

        $satuan = strtolower($this->selectedProduct->satuan ?? '');
        $isUnit = in_array($satuan, ['pcs', 'rim', 'box', 'lembar']) || $this->selectedProduct->kategori_hitungan === 'pcs';

        $pesan = "Halo Media Perkasa, saya ingin memesan:\n\n"
               . "📄 *Nomor Resi:* {$order->nomor_resi}\n"
               . "👤 *Nama Pelanggan:* {$order->nama_pelanggan}\n"
               . "📱 *No. WhatsApp:* {$order->no_wa}\n"
               . "🏷️ *Produk:* {$namaProduk}\n";

        if ($isUnit) {
            $satuanLabel = $this->selectedProduct->satuan ? ucfirst($this->selectedProduct->satuan) : 'Pcs';
            $pesan .= "📦 *Jumlah:* {$this->jumlah} {$satuanLabel}\n";
        } else {
            $pesan .= "📐 *Ukuran:* {$this->panjang} cm x {$this->lebar} cm\n"
                   . "📦 *Jumlah:* {$this->jumlah} Pcs\n";
        }

        $pesan .= "💰 *Total Bayar:* {$hargaFormatted}\n"
               . "🚚 *Pengiriman:* {$labelPengiriman}\n"
               . "📍 *Alamat:* {$alamatFinal}\n"
               . "🎨 *Opsi Desain:* {$labelDesain}\n";

        if ($this->opsi_desain === 'bantuan_desain' && $this->deskripsi_desain) {
            $pesan .= "📝 *Catatan Desain:* {$this->deskripsi_desain}\n";
        } elseif ($fileDesainPath) {
            $pesan .= "📎 *File Desain:* Sudah diunggah ke sistem\n";
        } else {
            $pesan .= "📎 *File Desain:* Belum ada (konsultasi via WA)\n";
        }

        $pesan .= "\nMohon konfirmasi pesanan saya. Terima kasih!";

        $waUrl = 'https://wa.me/628115452022?text=' . urlencode($pesan);

        return redirect()->away($waUrl);
    }

    /**
     * Mengatur filter kategori satuan percetakan.
     */
    public function setFilterSatuan(string $satuan = 'semua'): void
    {
        $this->filterSatuan = $satuan;
    }

    public function render()
    {
        $query = Product::with('images');

        if (!empty($this->search)) {
            $query->where('nama_produk', 'like', '%' . trim($this->search) . '%');
        }

        if ($this->filterSatuan !== 'semua') {
            if ($this->filterSatuan === 'm2') {
                $query->whereIn('satuan', ['m2', 'meter']);
            } else {
                $query->where('satuan', $this->filterSatuan);
            }
        }

        $this->produkList = $query->orderBy('id', 'asc')->get();

        return view('livewire.order-simulator', [
            'selectedProduct' => $this->selectedProduct,
            'filterSatuan'    => $this->filterSatuan,
            'produkList'      => $this->produkList,
            'search'          => $this->search,
        ]);
    }
}
