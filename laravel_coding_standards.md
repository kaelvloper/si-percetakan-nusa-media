# STANDAR PENULISAN KODE LARAVEL

Patuhi standar penulisan kode ini untuk menjaga kebersihan dan keamanan *backend*.

## 1. PENAMAAN (NAMING CONVENTIONS)
- **Database:** Gunakan *snake_case* dan jamak (plural) untuk nama tabel (contoh: `company_profiles`, `orders`). Kolom juga menggunakan *snake_case* (contoh: `bukti_transfer`).
- **Model:** Gunakan *PascalCase* dan tunggal (singular) (contoh: `CompanyProfile`, `Order`).
- **Controller/Method:** *PascalCase* untuk Controller (`OrderController`). *camelCase* untuk method/fungsi (`storeOrder`, `updateStatus`).

## 2. KEAMANAN & VALIDASI
- **Form Request:** WAJIB memvalidasi semua input dari user sebelum menyimpannya ke database. Gunakan fitur `$request->validate([...])` di Controller.
- **Mass Assignment:** Pastikan properti `$fillable` pada Model selalu didefinisikan untuk mencegah mass-assignment vulnerabilities.
- Hindari penggunaan query mentah (Raw SQL). Selalu gunakan Eloquent ORM atau Query Builder.

## 3. PENGELOLAAN FILE (UPLOADS)
- Semua unggahan file (Desain, Bukti Transfer, Draf Desain Admin) **WAJIB** disimpan menggunakan disk `public` Laravel (tersimpan di `storage/app/public/`).
- Return *path* file yang sudah di-generate ke database.
- Selalu gunakan `php artisan storage:link` untuk memastikan file bisa diakses publik.

## 4. ROLE-BASED ACCESS CONTROL (RBAC)
- Pisahkan autentikasi (atau Middleware) antara role: `pelanggan`, `admin`, dan `pemilik`.
- Pastikan route backend (`/admin/...`) dilindungi dan tidak bisa diakses oleh pelanggan biasa.