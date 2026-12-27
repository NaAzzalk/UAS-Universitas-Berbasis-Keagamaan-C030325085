<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel visi, misi, dan tujuan universitas (vision_missions).
     */
    public function up(): void
    {
        Schema::create('vision_missions', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis', ['visi', 'misi', 'tujuan'])->index();
            $table->text('isi');
            $table->unsignedInteger('urutan')->default(1)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel vision_missions.
     */
    public function down(): void
    {
        Schema::dropIfExists('vision_missions');
    }
};
