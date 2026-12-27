<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel modul khusus agenda kajian dan jadwal kegiatan (agendas).
     */
    public function up(): void
    {
        Schema::create('agendas', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('slug', 220)->unique();
            $table->enum('jenis', ['Agenda Kajian', 'Jadwal Kegiatan'])->default('Agenda Kajian')->index();
            $table->string('kategori', 100)->index();
            $table->string('pemateri', 150);
            $table->string('lokasi', 150);
            $table->date('tanggal_mulai')->index();
            $table->date('tanggal_selesai')->nullable();
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedInteger('kuota')->default(0);
            $table->string('link', 255)->nullable();
            $table->string('gambar', 255)->nullable();
            $table->enum('status_acara', ['Akan Datang', 'Berlangsung', 'Selesai'])->default('Akan Datang')->index();
            $table->enum('publikasi', ['Draft', 'Published'])->default('Draft')->index();
            $table->boolean('is_active')->default(true)->index();
            $table->text('deskripsi');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel agendas.
     */
    public function down(): void
    {
        Schema::dropIfExists('agendas');
    }
};
