<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel berita kampus (news).
     */
    public function up(): void
    {
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('slug', 220)->unique();
            $table->string('kategori', 100)->default('Berita Kampus')->index();
            $table->text('ringkasan');
            $table->longText('isi');
            $table->string('gambar_sampul', 255)->nullable();
            $table->enum('status', ['draft', 'published'])->default('draft')->index();
            $table->date('tanggal_terbit')->nullable()->index();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel news.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
