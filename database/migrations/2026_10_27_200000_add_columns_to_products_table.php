<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'harga')) {
                    $table->integer('harga')->default(0)->after('nama_produk');
                }
                if (!Schema::hasColumn('products', 'satuan')) {
                    $table->string('satuan')->default('pcs')->after('harga');
                }
                if (!Schema::hasColumn('products', 'gambar')) {
                    $table->string('gambar')->nullable()->after('satuan');
                }
                if (!Schema::hasColumn('products', 'deskripsi')) {
                    $table->text('deskripsi')->nullable()->after('gambar');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                $columns = [];
                if (Schema::hasColumn('products', 'harga')) $columns[] = 'harga';
                if (Schema::hasColumn('products', 'satuan')) $columns[] = 'satuan';
                if (Schema::hasColumn('products', 'gambar')) $columns[] = 'gambar';
                if (Schema::hasColumn('products', 'deskripsi')) $columns[] = 'deskripsi';
                if (!empty($columns)) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
