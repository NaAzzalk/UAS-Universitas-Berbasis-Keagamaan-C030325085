<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel program studi (study_programs).
     */
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 150);
            $table->string('slug', 180)->unique();
            $table->string('jenjang', 30)->index();
            $table->string('fakultas', 150)->nullable();
            $table->text('deskripsi');
            $table->string('akreditasi', 50)->nullable()->index();
            $table->string('nama_ketua_prodi', 150)->nullable();
            $table->string('gambar', 255)->nullable();
            $table->unsignedInteger('urutan')->default(1)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel study_programs.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
