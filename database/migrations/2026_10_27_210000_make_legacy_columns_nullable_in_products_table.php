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
                if (Schema::hasColumn('products', 'harga_dasar')) {
                    $table->integer('harga_dasar')->nullable()->default(0)->change();
                }
                if (Schema::hasColumn('products', 'kategori_hitungan')) {
                    $table->string('kategori_hitungan')->nullable()->change();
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
                if (Schema::hasColumn('products', 'harga_dasar')) {
                    $table->integer('harga_dasar')->nullable(false)->change();
                }
                if (Schema::hasColumn('products', 'kategori_hitungan')) {
                    $table->string('kategori_hitungan')->nullable(false)->change();
                }
            });
        }
    }
};
