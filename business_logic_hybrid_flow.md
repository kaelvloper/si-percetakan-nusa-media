# ALUR BISNIS HYBRID: NUSA MEDIA ORDER MANAGEMENT SYSTEM

Sistem ini menggunakan pendekatan *Hybrid* untuk proses pemesanan. Pahami dua jalur ini sebelum membuat logika Controller atau modifikasi Database.

## JALUR 1: GUEST CHECKOUT (PEMESANAN CEPAT)
- **Target:** Pengguna tanpa akun.
- **Alur:** Halaman Depan -> Kalkulator Harga -> Isi Form Singkat (tanpa alamat/profil lengkap) -> **Redirect Otomatis ke WhatsApp Kasir** membawa detail pesanan.
- **Pelacakan:** Menggunakan fitur "Cek Resi Publik" di halaman depan (input nomor resi).

## JALUR 2: REGISTERED MEMBER (PORTAL PELANGGAN)
- **Target:** Pelanggan yang sudah login.
- **Alur Utama:** Login -> Dasbor -> Auto-fill Form Checkout -> Submit Pesanan -> Halaman Invoice Web -> Unggah Bukti Bayar -> Admin ACC Pembayaran -> Proses ACC Desain (opsional) -> Cetak.
- **Fitur Khusus Jalur Ini:**
  1. **Opsi Pengiriman:** Wajib ada pilihan "Ambil di Toko" atau "Kirim Kurir Lokal" (Alamat dibatasi wajib area Batam).
  2. **Opsi Desain:** Pilihan "Unggah Desain Sendiri" ATAU "Minta Bantuan Desain" (Tulis deskripsi).
  3. **Pembayaran Manual:** Tidak ada Payment Gateway. Pembayaran via transfer manual, lalu pelanggan mengunggah foto struk/screenshot ke sistem.
  4. **Validasi Kasir:** Kasir mengecek unggahan bukti transfer dengan mencocokkannya melalui cek mutasi bank secara manual.

## STATUS PESANAN (ORDER STATUSES)
Gunakan enum atau string status ini secara konsisten:
- `menunggu_pembayaran`
- `menunggu_validasi` (setelah user upload bukti)
- `menunggu_acc_desain` (jika user minta bantuan desain)
- `proses_cetak`
- `selesai` / `siap_diambil` / `sedang_dikirim`
- `dibatalkan`