<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_produk',
        'harga',
        'satuan',
        'gambar',
        'deskripsi',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga' => 'integer',
        ];
    }

    /**
     * Accessor kompatibilitas untuk harga_dasar.
     */
    public function getHargaDasarAttribute(): int
    {
        return (int) ($this->attributes['harga'] ?? 0);
    }

    /**
     * Accessor kompatibilitas untuk kategori_hitungan.
     */
    public function getKategoriHitunganAttribute(): string
    {
        $satuan = strtolower($this->attributes['satuan'] ?? 'pcs');
        return in_array($satuan, ['m2', 'meter']) ? 'meter' : 'pcs';
    }

    /**
     * Relasi ke ProductImage (Satu produk bisa memiliki banyak gambar).
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id');
    }

    /**
     * Mendapatkan daftar semua path gambar produk (termasuk fallback gambar utama legacy).
     *
     * @return array<int, string>
     */
    public function getAllImagesAttribute(): array
    {
        $imageList = [];

        $images = $this->relationLoaded('images') ? $this->images : $this->images()->get();
        foreach ($images as $img) {
            if (!empty($img->image_path)) {
                $imageList[] = $img->image_path;
            }
        }

        if (empty($imageList) && !empty($this->gambar)) {
            $imageList[] = $this->gambar;
        }

        return $imageList;
    }

    /**
     * Relasi ke Order (Satu produk bisa memiliki banyak pesanan).
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
