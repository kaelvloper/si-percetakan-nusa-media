<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class StoreSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Mengambil nilai pengaturan toko berdasarkan key dengan fallback nilai default.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        try {
            $settings = Cache::rememberForever('store_settings_all', function () {
                return static::pluck('value', 'key')->all();
            });

            return $settings[$key] ?? $default;
        } catch (\Throwable $e) {
            return $default;
        }
    }

    /**
     * Menyimpan atau memperbarui nilai pengaturan toko berdasarkan key.
     */
    public static function set(string $key, ?string $value): void
    {
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget('store_settings_all');
    }

    /**
     * Mengambil seluruh data pengaturan sebagai associative array [key => value].
     */
    public static function getAll(): array
    {
        try {
            return Cache::rememberForever('store_settings_all', function () {
                return static::pluck('value', 'key')->all();
            });
        } catch (\Throwable $e) {
            return [];
        }
    }
}
