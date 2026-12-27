<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel testimoni sivitas dan mitra (testimonials).
     */
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('asal_status', 150);
            $table->text('isi_testimoni');
            $table->string('foto', 255)->nullable();
            $table->unsignedInteger('urutan')->default(1)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel testimonials.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
