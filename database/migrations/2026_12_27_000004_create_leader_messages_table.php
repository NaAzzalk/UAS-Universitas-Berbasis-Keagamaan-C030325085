<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel sambutan pimpinan universitas (leader_messages).
     */
    public function up(): void
    {
        Schema::create('leader_messages', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pimpinan', 150);
            $table->string('jabatan', 150);
            $table->string('judul', 200)->nullable();
            $table->text('kutipan')->nullable();
            $table->string('foto', 255)->nullable();
            $table->text('isi_sambutan');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel leader_messages.
     */
    public function down(): void
    {
        Schema::dropIfExists('leader_messages');
    }
};
