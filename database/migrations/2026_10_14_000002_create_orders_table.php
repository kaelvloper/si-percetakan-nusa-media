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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_resi')->unique();
            $table->string('nama_pelanggan');
            $table->string('no_wa');
            $table->text('alamat_pengiriman');
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->decimal('panjang', 8, 2)->nullable();
            $table->decimal('lebar', 8, 2)->nullable();
            $table->integer('jumlah');
            $table->integer('total_harga');
            $table->string('file_desain')->nullable();
            $table->enum('status', ['menunggu', 'verifikasi', 'proses_cetak', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
