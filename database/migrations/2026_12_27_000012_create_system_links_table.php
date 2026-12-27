<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel tautan sistem informasi (system_links).
     */
    public function up(): void
    {
        Schema::create('system_links', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 120);
            $table->string('url', 255);
            $table->unsignedInteger('urutan')->default(1)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel system_links.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_links');
    }
};
