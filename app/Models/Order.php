<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nomor_resi',
        'nama_pelanggan',
        'no_wa',
        'alamat_pengiriman',
        'opsi_pengiriman',
        'product_id',
        'panjang',
        'lebar',
        'jumlah',
        'total_harga',
        'opsi_desain',
        'deskripsi_desain',
        'file_desain',
        'bukti_transfer',
        'draf_desain',
        'status',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'panjang' => 'decimal:2',
            'lebar' => 'decimal:2',
            'jumlah' => 'integer',
            'total_harga' => 'integer',
        ];
    }

    /**
     * Relasi ke User (Nullable jika pesanan dibuat oleh Tamu / Guest).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Product (Satu pesanan merujuk ke satu produk).
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
