<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Menyelaraskan struktur kolom lama agar tidak menimbulkan error truncated data / default value.
     */
    private function fixLegacySchema(): void
    {
        try {
            if (Schema::hasColumn('products', 'kategori_hitungan')) {
                DB::statement("ALTER TABLE `products` MODIFY COLUMN `kategori_hitungan` VARCHAR(100) NULL DEFAULT 'pcs'");
            }
        } catch (\Throwable $e) {}

        try {
            if (Schema::hasColumn('products', 'harga_dasar')) {
                DB::statement("ALTER TABLE `products` MODIFY COLUMN `harga_dasar` INT NULL DEFAULT 0");
            }
        } catch (\Throwable $e) {}
    }

    /**
     * Menyelaraskan urutan ID produk dan mereset AUTO_INCREMENT agar selalu urut mulai dari 1.
     */
    public function syncProductSequence(): void
    {
        try {
            $products = DB::table('products')->orderBy('id', 'asc')->get();

            // Jika tidak ada produk sama sekali, kembalikan auto-increment ke 1
            if ($products->isEmpty()) {
                DB::statement("ALTER TABLE `products` AUTO_INCREMENT = 1");
                return;
            }

            // Nonaktifkan pemeriksaan foreign key sementara untuk menyusun ulang ID
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            $newId = 1;
            foreach ($products as $p) {
                if ($p->id != $newId) {
                    // Update foreign key di tabel orders yang mereferensikan produk ini
                    if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'product_id')) {
                        DB::table('orders')->where('product_id', $p->id)->update(['product_id' => $newId]);
                    }

                    // Update id di tabel products
                    DB::table('products')->where('id', $p->id)->update(['id' => $newId]);
                }
                $newId++;
            }

            // Set nilai AUTO_INCREMENT selanjutnya agar urutan berlanjut tepat setelah ID terakhir
            DB::statement("ALTER TABLE `products` AUTO_INCREMENT = {$newId}");
        } catch (\Throwable $e) {
            // Penanganan kegagalan aman agar alur admin tetap berjalan
        } finally {
            try {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            } catch (\Throwable $e) {}
        }
    }

    /**
     * Menampilkan daftar semua produk dengan pencarian, filter satuan, dan pagination (10 per halaman).
     */
    public function index(Request $request)
    {
        $this->fixLegacySchema();
        $this->syncProductSequence();

        $query = Product::with('images');

        // Filter pencarian nama produk
        if ($request->filled('search')) {
            $query->where('nama_produk', 'like', '%' . trim($request->query('search')) . '%');
        }

        // Filter kategori satuan
        if ($request->filled('satuan') && $request->query('satuan') !== 'semua') {
            $query->where('satuan', $request->query('satuan'));
        }

        $products = $query->orderBy('id', 'asc')->paginate(10)->withQueryString();

        return view('admin.produk.index', compact('products'));
    }

    /**
     * Menampilkan form untuk membuat produk baru.
     */
    public function create()
    {
        return view('admin.produk.create');
    }

    /**
     * Menyimpan produk baru ke penyimpanan.
     */
    public function store(Request $request)
    {
        $this->fixLegacySchema();
        $this->syncProductSequence();

        // Normalisasi format harga ribuan jika dikirim dengan pemisah titik
        if ($request->has('harga')) {
            $cleanedHarga = (int) preg_replace('/[^0-9]/', '', (string) $request->input('harga'));
            $request->merge(['harga' => $cleanedHarga]);
        }

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'satuan'      => 'required|string|max:50',
            'deskripsi'   => 'nullable|string',
            'images'      => 'nullable|array|max:5',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ], [
            'images.max'   => 'Maksimal 5 foto produk yang dapat diunggah.',
            'images.*.max' => 'Ukuran setiap foto produk maksimal 4MB.',
        ]);

        $product = Product::create([
            'nama_produk' => $validated['nama_produk'],
            'harga'       => $validated['harga'],
            'satuan'      => $validated['satuan'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
        ]);

        // Simpan multiple images jika diunggah
        if ($request->hasFile('images')) {
            $isFirst = true;
            foreach ($request->file('images') as $file) {
                $path = Storage::disk('public')->put('products', $file);
                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $isFirst,
                ]);
                if ($isFirst) {
                    $product->update(['gambar' => $path]);
                    $isFirst = false;
                }
            }
        } elseif ($request->hasFile('gambar')) {
            $path = Storage::disk('public')->put('products', $request->file('gambar'));
            $product->update(['gambar' => $path]);
            $product->images()->create([
                'image_path' => $path,
                'is_primary' => true,
            ]);
        }

        $this->syncProductSequence();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail produk spesifik.
     */
    public function show($id)
    {
        return redirect()->route('produk.edit', $id);
    }

    /**
     * Menampilkan form untuk mengedit produk.
     */
    public function edit($id)
    {
        $product = Product::with('images')->findOrFail($id);

        // Jika produk memiliki foto legacy di kolom 'gambar' tetapi belum tersinkron di 'product_images', daftarkan secara otomatis
        if ($product->images->isEmpty() && !empty($product->gambar)) {
            $product->images()->create([
                'image_path' => $product->gambar,
                'is_primary' => true,
            ]);
            $product->load('images');
        }

        $targetProduct = $product;
        return view('admin.produk.edit', compact('product', 'targetProduct'));
    }

    /**
     * Memperbarui data produk di database.
     */
    public function update(Request $request, $id)
    {
        $this->fixLegacySchema();

        $product = Product::with('images')->findOrFail($id);

        // Sinkronkan foto legacy jika ada
        if ($product->images->isEmpty() && !empty($product->gambar)) {
            $product->images()->create([
                'image_path' => $product->gambar,
                'is_primary' => true,
            ]);
            $product->load('images');
        }

        // Normalisasi format harga ribuan jika dikirim dengan pemisah titik
        if ($request->has('harga')) {
            $cleanedHarga = (int) preg_replace('/[^0-9]/', '', (string) $request->input('harga'));
            $request->merge(['harga' => $cleanedHarga]);
        }

        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'satuan'      => 'required|string|max:50',
            'deskripsi'   => 'nullable|string',
            'images'      => 'nullable|array|max:5',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:4096',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ], [
            'images.max'   => 'Maksimal 5 foto produk yang dapat diunggah.',
            'images.*.max' => 'Ukuran setiap foto produk maksimal 4MB.',
        ]);

        $currentCount = $product->images()->count();
        if ($request->hasFile('images')) {
            $uploadedCount = count($request->file('images'));
            if ($currentCount + $uploadedCount > 5) {
                return back()
                    ->withInput()
                    ->withErrors(['images' => "Total foto melebihi batas 5. Saat ini terdapat {$currentCount} foto tersimpan, Anda hanya dapat menambah maksimal " . (5 - $currentCount) . " foto lagi."]);
            }
        }

        $product->update([
            'nama_produk' => $validated['nama_produk'],
            'harga'       => $validated['harga'],
            'satuan'      => $validated['satuan'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
        ]);

        if ($request->hasFile('images')) {
            $slotsLeft = max(0, 5 - $currentCount);
            $files = array_slice($request->file('images'), 0, $slotsLeft);

            foreach ($files as $file) {
                $path = Storage::disk('public')->put('products', $file);
                $isPrimary = ($product->images()->count() === 0);
                $product->images()->create([
                    'image_path' => $path,
                    'is_primary' => $isPrimary,
                ]);
                if ($isPrimary || empty($product->gambar)) {
                    $product->update(['gambar' => $path]);
                }
            }
        } elseif ($request->hasFile('gambar')) {
            $path = Storage::disk('public')->put('products', $request->file('gambar'));
            $product->update(['gambar' => $path]);
            $product->images()->create([
                'image_path' => $path,
                'is_primary' => ($product->images()->count() === 0),
            ]);
        }

        $this->syncProductSequence();

        return redirect()->route('produk.index')
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    /**
     * Menghapus salah satu foto dari galeri produk.
     */
    public function destroyImage($id)
    {
        $image = \App\Models\ProductImage::findOrFail($id);
        $productId = $image->product_id;

        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }

        $image->delete();

        // Sinkronisasi gambar utama di tabel products jika gambar yang dihapus adalah gambar utama
        $product = Product::find($productId);
        if ($product) {
            $nextImage = $product->images()->first();
            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
                $product->update(['gambar' => $nextImage->image_path]);
            } else {
                $product->update(['gambar' => null]);
            }
        }

        return back()->with('success', 'Foto produk berhasil dihapus.');
    }

    /**
     * Menghapus produk dari penyimpanan.
     */
    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);

        foreach ($product->images as $img) {
            if ($img->image_path && Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }

        if ($product->gambar && Storage::disk('public')->exists($product->gambar)) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->delete();
        $this->syncProductSequence();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
