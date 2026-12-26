# AI UI/UX & ANTI-SLOP RULES UNTUK CV NUSA MEDIA

File ini adalah pedoman mutlak untuk setiap pembuatan atau modifikasi antarmuka (Frontend) menggunakan Tailwind CSS di proyek ini. Baca dan patuhi aturan ini sebelum meng-generate kode HTML/Blade.

## 1. ATURAN ANTI-AI SLOP (COPYWRITING & BAHASA)
- **WAJIB** menggunakan Bahasa Indonesia yang natural, kasual, tapi profesional (gaya UMKM lokal).
- **DILARANG KERAS** mengubah copywriting yang sudah ada menjadi bahasa Inggris kaku (misal: jangan ubah "Cetak 1 Hari Jadi" menjadi "Fast Printing Solutions", jangan gunakan "Explore Now", "Discover More", "Elevate your business").
- **DILARANG** menggunakan teks *placeholder* seperti *Lorem Ipsum*. Gunakan teks dummy yang relevan dengan konteks percetakan di Batam.
- Pertahankan seluruh atribut fungsional (ID, name, class JavaScript seperti `oninput="hitungHarga()"`) yang sudah ada. Jangan sampai hilang saat mendesain ulang.

## 2. PALET WARNA (BRANDING LOGO NUSA MEDIA)
- **Primary / Background Gelap:** Gunakan variasi Navy / Slate gelap (`bg-slate-900`, `bg-slate-950`).
- **Accent / Call to Action:** Gunakan warna Biru Terang atau Cyan (misal: `bg-cyan-500`, `bg-blue-600`, `text-cyan-400`). 
- **DILARANG** menggunakan warna kuning/emas atau warna mencolok lain yang tidak sesuai dengan identitas logo, kecuali untuk badge status tertentu (peringatan/error).

## 3. GAYA ELEMEN (TAILWIND CSS STANDARDS)
- **Bentuk (Shapes):** Gunakan sudut yang tegas atau sedikit melengkung (`rounded-sm` atau `rounded-md`). Hindari lengkungan penuh (`rounded-full` atau `rounded-3xl`) untuk kartu/tombol utama agar kesan korporat tetap terjaga.
- **Bayangan (Shadows):** Hindari bayangan yang terlalu tebal. Gunakan bayangan halus (`shadow-sm`) dipadukan dengan border tipis (`border border-gray-200`) pada *card* putih (bg-white).
- **Layout:** Buat struktur yang padat, rapi, dan modern (seperti referensi PrintX). Bedakan area *Hero Banner*, *Layanan*, dan *Footer* dengan kontras warna background yang jelas (Gelap - Terang - Gelap).
## LARANGAN VISUAL (STRICT UI PROHIBITIONS)
DILARANG KERAS menggunakan gaya desain "AI Slop" berikut dalam komponen Tailwind CSS apa pun:
1. **NO Glassmorphism:** Jangan gunakan `backdrop-blur`, `bg-opacity`, atau latar belakang tembus pandang.
2. **NO Glow/Neon:** Jangan gunakan shadow berwarna terang (misal: `shadow-cyan-500/50` atau `ring-cyan-400`). Gunakan shadow netral (`shadow-sm` atau `shadow`).
3. **NO Excessive Border Radius:** Jangan gunakan `rounded-2xl`, `rounded-3xl`, atau `rounded-full` pada kartu dan kontainer utama. Gunakan sudut tegas dan korporat seperti `rounded-sm` atau `rounded-md`.
4. **NO Floating Cards:** Jangan membuat kartu form yang melayang di tengah layar kosong. Gunakan layout *split-screen* atau struktur *grid* yang padat.
5. Gunakan desain *Flat*, bersih, dengan garis pembatas tipis (`border-gray-200`).