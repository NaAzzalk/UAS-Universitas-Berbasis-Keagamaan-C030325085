<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel slide utama beranda (hero_slides).
     */
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 120)->nullable();
            $table->string('judul', 200);
            $table->text('subjudul')->nullable();
            $table->string('gambar', 255)->nullable();
            $table->string('teks_tombol', 80)->nullable();
            $table->string('tautan_tombol', 255)->nullable();
            $table->string('teks_tombol_sekunder', 80)->nullable();
            $table->string('tautan_tombol_sekunder', 255)->nullable();
            $table->unsignedInteger('urutan')->default(1)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel hero_slides.
     */
    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
