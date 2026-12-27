<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pengumuman resmi (announcements).
     */
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('slug', 220)->unique();
            $table->longText('isi');
            $table->string('lampiran', 255)->nullable();
            $table->date('tanggal_terbit')->index();
            $table->date('tanggal_berakhir')->nullable()->index();
            $table->enum('status', ['draft', 'published'])->default('draft')->index();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel announcements.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
