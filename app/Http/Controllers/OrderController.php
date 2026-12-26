<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Menyimpan data pesanan (Mendukung Jalur Hybrid: Member & Guest).
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'produk'            => 'required',
            'panjang'           => 'nullable|numeric|min:1',
            'lebar'             => 'nullable|numeric|min:1',
            'jumlah'            => 'required|integer|min:1',
            'nama_pelanggan'    => 'required|string|max:255',
            'no_wa'             => 'required|string|max:25',
            'opsi_pengiriman'   => 'required|in:ambil_toko,kurir_lokal',
            'alamat_pengiriman' => 'required_if:opsi_pengiriman,kurir_lokal|nullable|string',
            'opsi_desain'       => 'required|in:upload_sendiri,bantuan_desain',
            'deskripsi_desain'  => 'required_if:opsi_desain,bantuan_desain|nullable|string',
            'file_desain'       => 'nullable|file|max:51200', // Max 50MB (PDF, JPG, PNG, CDR, dll)
        ], [
            'nama_pelanggan.required'             => 'Nama pelanggan wajib diisi.',
            'no_wa.required'                      => 'Nomor WhatsApp wajib diisi.',
            'alamat_pengiriman.required_if'       => 'Alamat pengiriman wajib diisi jika memilih opsi Kirim Kurir Lokal Batam.',
            'deskripsi_desain.required_if'        => 'Mohon sertakan catatan/deskripsi konsep desain jika memilih bantuan desain.',
        ]);

        $produkInput = $request->input('produk_id', $request->input('produk'));
        $product = null;

        // Pencocokan produk berdasarkan ID atau slug/nama
        if (is_numeric($produkInput)) {
            $product = Product::find($produkInput);
        } else {
            $slugMap = [
                'spanduk' => 'Cetak Spanduk / Banner (Outdoor)',
                'sticker' => 'Sticker Oneway',
                'rollup'  => 'Roll Up Banner',
                'sablon'  => 'Sablon Professional',
            ];

            if (isset($slugMap[$produkInput])) {
                $product = Product::where('nama_produk', $slugMap[$produkInput])->first();
            }

            if (!$product) {
                $product = Product::where('nama_produk', 'LIKE', '%' . $produkInput . '%')->first();
            }
        }

        // Fallback default jika produk tidak ditemukan
        if (!$product) {
            $product = Product::first();
        }

        $panjang = $request->filled('panjang') ? (float) $request->input('panjang') : null;
        $lebar = $request->filled('lebar') ? (float) $request->input('lebar') : null;
        $jumlah = max(1, (int) $request->input('jumlah', 1));

        // Kalkulasi Total Harga
        $isUnit = ($product && in_array($product->satuan, ['pcs', 'rim', 'box', 'lembar'])) 
                  || ($product && $product->kategori_hitungan === 'pcs');

        if ($product && $isUnit) {
            $harga = $product->harga ?: $product->harga_dasar;
            $totalHarga = (int) ($harga * $jumlah);
        } else {
            // Hitungan meteran: konversi cm ke meter, minimal luas 1 m2
            $pMeter = ($panjang ?? 100) / 100;
            $lMeter = ($lebar ?? 100) / 100;
            $luasM2 = max($pMeter * $lMeter, 1.0);
            $hargaDasar = $product ? ($product->harga ?: $product->harga_dasar) : 25000;
            $totalHarga = (int) round($luasM2 * $hargaDasar * $jumlah);
        }

        // Penanganan upload file desain
        $fileDesainPath = null;
        if ($request->hasFile('file_desain')) {
            $fileDesainPath = $request->file('file_desain')->store('desain_pesanan', 'public');
        }

        // Generate nomor resi unik (format: INV-YYYYMMDD-XXXX)
        do {
            $randomSuffix = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $nomorResi = 'INV-' . date('Ymd') . '-' . $randomSuffix;
        } while (Order::where('nomor_resi', $nomorResi)->exists());

        // Ambil data opsi pengiriman & alamat
        $opsiPengiriman = $request->input('opsi_pengiriman', 'ambil_toko');
        $alamatPengiriman = $request->input('alamat_pengiriman');
        if ($opsiPengiriman === 'ambil_toko' && empty($alamatPengiriman)) {
            $alamatPengiriman = 'Ambil di Toko CV Media Perkasa Batam';
        }

        $opsiDesain = $request->input('opsi_desain', 'upload_sendiri');
        $deskripsiDesain = $request->input('deskripsi_desain');

        // Cek apakah pengguna sedang login (Member / Admin)
        $userId = Auth::check() ? Auth::id() : null;
        if (Auth::check() && Auth::user()->role == 'admin') {
            $userId = null;
        }

        // Simpan data pesanan ke database
        $order = Order::create([
            'user_id'           => $userId,
            'nomor_resi'        => $nomorResi,
            'nama_pelanggan'    => $request->input('nama_pelanggan'),
            'no_wa'             => $request->input('no_wa'),
            'alamat_pengiriman' => $alamatPengiriman,
            'opsi_pengiriman'   => $opsiPengiriman,
            'product_id'        => $product->id,
            'panjang'           => $panjang,
            'lebar'             => $lebar,
            'jumlah'            => $jumlah,
            'total_harga'       => $totalHarga,
            'opsi_desain'       => $opsiDesain,
            'deskripsi_desain'  => $deskripsiDesain,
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
        $namaProduk = $product->nama_produk ?? 'Percetakan';
        $hargaFormatted = 'Rp ' . number_format($totalHarga, 0, ',', '.');
        $labelPengiriman = $opsiPengiriman === 'kurir_lokal' ? 'Kirim Kurir Lokal Batam' : 'Ambil di Toko';
        $labelDesain = $opsiDesain === 'bantuan_desain' ? 'Butuh Bantuan Desain' : 'Sudah Punya Desain Sendiri';

        $pesan = "Halo Media Perkasa, saya ingin memesan:\n\n"
               . "📄 *Nomor Resi:* {$order->nomor_resi}\n"
               . "👤 *Nama Pelanggan:* {$order->nama_pelanggan}\n"
               . "📱 *No. WhatsApp:* {$order->no_wa}\n"
               . "🏷️ *Produk:* {$namaProduk}\n";

        if ($isUnit) {
            $satuanLabel = $product && $product->satuan ? ucfirst($product->satuan) : 'Pcs';
            $pesan .= "📦 *Jumlah:* {$jumlah} {$satuanLabel}\n";
        } else {
            $pesan .= "📐 *Ukuran:* {$panjang} cm x {$lebar} cm\n"
                   . "📦 *Jumlah:* {$jumlah} Pcs\n";
        }

        $pesan .= "💰 *Estimasi Total:* {$hargaFormatted}\n"
               . "🚚 *Pengiriman:* {$labelPengiriman}\n"
               . "📍 *Alamat:* {$order->alamat_pengiriman}\n"
               . "🎨 *Opsi Desain:* {$labelDesain}\n";

        if ($opsiDesain === 'bantuan_desain' && $deskripsiDesain) {
            $pesan .= "📝 *Catatan Desain:* {$deskripsiDesain}\n";
        } elseif ($fileDesainPath) {
            $pesan .= "📎 *File Desain:* Sudah diunggah ke sistem\n";
        } else {
            $pesan .= "📎 *File Desain:* Belum ada (konsultasi via WA)\n";
        }

        $pesan .= "\nMohon konfirmasi dan proses pesanan saya. Terima kasih!";

        $waUrl = 'https://wa.me/628115452022?text=' . urlencode($pesan);

        return redirect()->away($waUrl);
    }
}
