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
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('id')
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('opsi_pengiriman', ['ambil_toko', 'kurir_lokal'])
                ->default('ambil_toko')
                ->after('alamat_pengiriman');

            $table->enum('opsi_desain', ['upload_sendiri', 'bantuan_desain'])
                ->default('upload_sendiri')
                ->after('file_desain');

            $table->text('deskripsi_desain')
                ->nullable()
                ->after('opsi_desain');

            $table->string('bukti_transfer')
                ->nullable()
                ->after('deskripsi_desain');

            $table->string('draf_desain')
                ->nullable()
                ->after('bukti_transfer');

            $table->string('status')
                ->default('menunggu')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');

            $table->dropColumn([
                'opsi_pengiriman',
                'opsi_desain',
                'deskripsi_desain',
                'bukti_transfer',
                'draf_desain',
            ]);

            $table->enum('status', ['menunggu', 'verifikasi', 'proses_cetak', 'selesai', 'dibatalkan'])
                ->default('menunggu')
                ->change();
        });
    }
};
