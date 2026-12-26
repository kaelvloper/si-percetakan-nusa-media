<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use App\Models\Product;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // =====================================================================
        // 1. SEEDER PENGGUNA (ADMIN & MEMBER)
        // =====================================================================
        
        // Akun Administrator
        User::updateOrCreate(
            ['email' => 'admin@nusamedia.com'],
            [
                'name'     => 'Administrator Media Perkasa',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
                'no_wa'    => '08115452022',
                'alamat'   => 'Workshop CV Media Perkasa, Kompleks Pertokoan Batam Centre, Kota Batam, Kepulauan Riau.',
            ]
        );

        // Akun Pelanggan Member
        User::updateOrCreate(
            ['email' => 'member@gmail.com'],
            [
                'name'     => 'Budi Santoso (Member)',
                'password' => Hash::make('password123'),
                'role'     => 'member',
                'no_wa'    => '081234567890',
                'alamat'   => 'Kompleks Permata Baloi Blok C No. 15, Lubuk Baja, Kota Batam, Kepulauan Riau.',
            ]
        );

        // =====================================================================
        // 2. SEEDER STORE SETTING (INFORMASI CMS TOKO)
        // =====================================================================
        $defaultSettings = [
            'whatsapp_number'     => '0811-5452-022',
            'operational_weekday' => '09.00 - 19.00 WIB',
            'operational_weekend' => '10.00 - 17.00 WIB',
            'address'             => 'Media Perkasa Printing, Kompleks Pertokoan Batam Centre, Kota Batam, Kepulauan Riau.',
            'facebook_url'        => 'https://facebook.com/mediaperkasaprinting',
            'instagram_handle'    => '@mediaperkasaprinting',
            'email'               => 'mediaperkasaprinting@gmail.com',
        ];

        foreach ($defaultSettings as $key => $val) {
            StoreSetting::set($key, $val);
        }

        // =====================================================================
        // 3. SEEDER 24 PRODUK PERCETAKAN ASLI CV MEDIA PERKASA BATAM
        // =====================================================================
        $products = [
            [
                'nama_produk'       => 'Spanduk / Banner Flexi Standard (Outdoor)',
                'harga'             => 30000,
                'satuan'            => 'm2',
                'kategori_hitungan' => 'meter',
                'harga_dasar'       => 30000,
                'deskripsi'         => 'Bahan Flexi China 280gr standar outdoor, cetak tajam tahan cuaca panas dan hujan tropis Batam. Cocok untuk spanduk toko, perumahan, dan event.',
            ],
            [
                'nama_produk'       => 'Spanduk / Banner Flexi Korin (High Resolution)',
                'harga'             => 45000,
                'satuan'            => 'm2',
                'kategori_hitungan' => 'meter',
                'harga_dasar'       => 45000,
                'deskripsi'         => 'Bahan Flexi Korea 440gr serat halus tebal, hasil cetak super pekat dan tidak mudah sobek terkena terpaan angin kencang.',
            ],
            [
                'nama_produk'       => 'Stiker Oneway Vision (Kaca Mobil & Ruko)',
                'harga'             => 150000,
                'satuan'            => 'm2',
                'kategori_hitungan' => 'meter',
                'harga_dasar'       => 150000,
                'deskripsi'         => 'Stiker berpori mikro untuk kaca ruko atau kaca belakang mobil. Gambar promosi terlihat jelas dari luar namun tetap tembus pandang dari dalam.',
            ],
            [
                'nama_produk'       => 'Stiker Vinyl Ritrama Outdoor + Laminasi',
                'harga'             => 95000,
                'satuan'            => 'm2',
                'kategori_hitungan' => 'meter',
                'harga_dasar'       => 95000,
                'deskripsi'         => 'Stiker vinyl anti air & cuaca dengan daya rekat ekstra kuat, sudah dilapisi laminasi doff/glossy untuk perlindungan maksimal dari goresan.',
            ],
            [
                'nama_produk'       => 'Stiker Transparan UV Cetak Putih (Clear)',
                'harga'             => 110000,
                'satuan'            => 'm2',
                'kategori_hitungan' => 'meter',
                'harga_dasar'       => 110000,
                'deskripsi'         => 'Stiker bening transparan dengan teknologi cetak UV White Ink, menghasilkan warna kontras pada botol kemasan, kaca etalase, dan merchandise.',
            ],
            [
                'nama_produk'       => 'Roll Up Banner 60x160 cm (Stand Alumunium)',
                'harga'             => 280000,
                'satuan'            => 'pcs',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 280000,
                'deskripsi'         => 'Satu set rangka roll up kokoh berbahan alumunium portable + cetak visual bahan albatros anti-melengkung dengan tas pembungkus kanvas.',
            ],
            [
                'nama_produk'       => 'Roll Up Banner 85x200 cm (Stand Alumunium)',
                'harga'             => 350000,
                'satuan'            => 'pcs',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 350000,
                'deskripsi'         => 'Standing banner ukuran besar 85x200 cm rangka alumunium tebal, pilihan tepat untuk pameran dagang, lobby kantor, seminar, dan expo hotel.',
            ],
            [
                'nama_produk'       => 'X Banner 60x160 cm (Rangka Fiber Hitam)',
                'harga'             => 140000,
                'satuan'            => 'pcs',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 140000,
                'deskripsi'         => 'Display promosi praktis rangka X fiber elastis berkualitas, cetak visual albatros halus lengkap dengan mata ayam di setiap sudutnya.',
            ],
            [
                'nama_produk'       => 'Y Banner 60x160 cm (Heavy Duty)',
                'harga'             => 165000,
                'satuan'            => 'pcs',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 165000,
                'deskripsi'         => 'Rangka standing model Y dengan tiang tengah berbobot lebih stabil, tidak mudah bergeser saat dipasang di koridor mall atau ruangan ber-AC.',
            ],
            [
                'nama_produk'       => 'Sablon Kaos DTF & Manual Premium',
                'harga'             => 110000,
                'satuan'            => 'pcs',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 110000,
                'deskripsi'         => 'Cetak sablon DTF high density presisi tinggi pada kaos bahan Cotton Combed 30s/24s original 100% katun adem, lembut, dan tidak luntur dicuci.',
            ],
            [
                'nama_produk'       => 'Sablon Totebag Kanvas / Blacu Custom',
                'harga'             => 35000,
                'satuan'            => 'pcs',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 35000,
                'deskripsi'         => 'Tas totebag bahan kanvas tebal atau blacu ramah lingkungan dengan sablon desain full color, ideal untuk souvenir seminar, expo, dan komunitas.',
            ],
            [
                'nama_produk'       => 'Neon Box Akrilik LED 2 Sisi (Outdoor)',
                'harga'             => 1000000,
                'satuan'            => 'm2',
                'kategori_hitungan' => 'meter',
                'harga_dasar'       => 1000000,
                'deskripsi'         => 'Plang nama toko neon box rangka besi hollow plat alumunium, visual akrilik susu stiker vinyl tembus cahaya, modul LED hemat listrik dan awet.',
            ],
            [
                'nama_produk'       => 'Huruf Timbul Stainless / Akrilik 3D',
                'harga'             => 1200000,
                'satuan'            => 'm2',
                'kategori_hitungan' => 'meter',
                'harga_dasar'       => 1200000,
                'deskripsi'         => 'Signage lettering 3 dimensi bahan stainless steel mirror/hairline atau akrilik potong laser presisi, memberikan citra eksklusif dan mewah pada fasad kantor.',
            ],
            [
                'nama_produk'       => 'Brosur Full Color A4 Art Paper 150gr (1 Rim)',
                'harga'             => 1200000,
                'satuan'            => 'rim',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 1200000,
                'deskripsi'         => 'Cetak brosur promosi offset full color 2 sisi bolak-balik isi 500 lembar per rim pada kertas Art Paper 150gr mengkilap. Warna tajam standar percetakan komersial.',
            ],
            [
                'nama_produk'       => 'Brosur / Flyer Promosi A5 Art Paper 120gr',
                'harga'             => 650000,
                'satuan'            => 'rim',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 650000,
                'deskripsi'         => 'Flyer ukuran praktis A5 cetak 2 sisi full color isi 1000 lembar (setara 1 rim A4), efisien untuk disebarkan pada event bazar, perumahan, dan grand opening toko.',
            ],
            [
                'nama_produk'       => 'Nota / Kwitansi NCR 2 Rangkap (2 Ply)',
                'harga'             => 190000,
                'satuan'            => 'rim',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 190000,
                'deskripsi'         => 'Cetak buku nota NCR carbonless tembus otomatis (lembar 1 putih, lembar 2 merah), lengkap dengan jilid porporasi sobek rapi dan nomorator urut.',
            ],
            [
                'nama_produk'       => 'Surat Jalan / Invoice NCR 3 Rangkap (3 Ply)',
                'harga'             => 260000,
                'satuan'            => 'rim',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 260000,
                'deskripsi'         => 'Nota 3 rangkap (Putih, Merah, Kuning) jilid rapi kuat untuk arsip keuangan, faktur tagihan resmi, surat jalan ekspedisi logistik di kawasan industri Batam.',
            ],
            [
                'nama_produk'       => 'ID Card PVC Karyawan / Kartu Member Tebal',
                'harga'             => 30000,
                'satuan'            => 'pcs',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 30000,
                'deskripsi'         => 'Kartu identitas bahan PVC tebal standar kartu ATM anti-luntur dan anti-air, dicetak foto resolusi tinggi, siap pakai dengan pilihan lubang atau pouch.',
            ],
            [
                'nama_produk'       => 'Tali Lanyard Printing 2 cm (Stopper + Hook)',
                'harga'             => 25000,
                'satuan'            => 'pcs',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 25000,
                'deskripsi'         => 'Tali gantungan ID card bahan tisu lembut tidak gatal di leher, cetak sublimasi 2 sisi full color dengan aksesoris stopper putar dan kait nikel kuat.',
            ],
            [
                'nama_produk'       => 'Kartu Nama Eksekutif Art Carton 260gr (1 Box)',
                'harga'             => 45000,
                'satuan'            => 'box',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 45000,
                'deskripsi'         => 'Cetak kartu nama profesional isi 100 lembar per box berbahan Art Carton 260gr tebal, sudah termasuk box mika pelindung bening.',
            ],
            [
                'nama_produk'       => 'Cetak Sertifikat / Piagam Penghargaan A4',
                'harga'             => 15000,
                'satuan'            => 'lembar',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 15000,
                'deskripsi'         => 'Cetak sertifikat pada kertas mewah berserat seperti Linen Jepang, Concorde, atau Art Carton 260gr dengan tinta anti pudar untuk pelatihan dan seminar.',
            ],
            [
                'nama_produk'       => 'Kop Surat Perusahaan HVS 80gr (1 Rim)',
                'harga'             => 250000,
                'satuan'            => 'rim',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 250000,
                'deskripsi'         => 'Kop surat resmi kantor isi 500 lembar ukuran A4/F4, cetak warna logo presisi tinggi dan aman saat diprint ulang menggunakan printer laserjet.',
            ],
            [
                'nama_produk'       => 'Amplop Surat Kop Perusahaan Berperekat (1 Box)',
                'harga'             => 220000,
                'satuan'            => 'box',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 220000,
                'deskripsi'         => 'Cetak amplop surat ukuran standar atau kabinet lengkap dengan lem perekat seal otomatis, isi 100 lembar per box.',
            ],
            [
                'nama_produk'       => 'Plakat Akrilik Custom Grafir / Print UV',
                'harga'             => 175000,
                'satuan'            => 'pcs',
                'kategori_hitungan' => 'pcs',
                'harga_dasar'       => 175000,
                'deskripsi'         => 'Cinderamata plakat akrilik bening tebal 10-15 mm dipotong laser rapi, visual cetak UV langsung tahan gores, sangat pas untuk kenang-kenangan dan wisuda.',
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['nama_produk' => $item['nama_produk']],
                $item
            );
        }

        // =====================================================================
        // 4. SEEDER COMPANY PROFILE (LEGACY COMPATIBILITY)
        // =====================================================================
        if (class_exists(CompanyProfile::class)) {
            CompanyProfile::updateOrCreate(
                ['id' => 1],
                [
                    'no_wa_kontak'       => '08115452022',
                    'instagram'          => '@mediaperkasaprinting',
                    'jadwal_operasional' => 'Senin - Sabtu: 09.00 - 19.00 WIB',
                    'status_toko'        => 'buka',
                ]
            );
        }
    }
}
