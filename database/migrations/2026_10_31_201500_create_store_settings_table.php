<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('store_settings')) {
            Schema::create('store_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        // Isi data awal (seeder) untuk key pengaturan toko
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
            DB::table('store_settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value'      => $val,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
