<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pengaturan identitas situs (site_settings).
     */
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_institusi', 150);
            $table->string('singkatan', 50)->nullable();
            $table->string('tagline', 180)->nullable();
            $table->string('logo', 255)->nullable();
            $table->text('alamat')->nullable();
            $table->string('telepon', 50)->nullable();
            $table->string('email', 120)->nullable();
            $table->string('jam_layanan', 120)->nullable();
            $table->string('facebook', 255)->nullable();
            $table->string('instagram', 255)->nullable();
            $table->string('youtube', 255)->nullable();
            $table->string('teks_footer', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel site_settings.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
